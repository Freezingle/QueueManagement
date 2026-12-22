<?php

namespace Tests\Feature;

use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class QueueManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_can_create_a_ticket(): void
    {
        $response = $this->post('/tickets', [
            'customer_name' => 'Anmol',
        ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('tickets', [
            'customer_name' => 'Anmol',
            'status' => 'waiting',
        ]);
    }

    public function test_customer_name_is_required(): void
    {
        $response = $this->post('/tickets', [
            'customer_name' => '',
        ]);

        $response->assertSessionHasErrors('customer_name');
    }

    public function test_tickets_are_created_in_sequential_order(): void
    {
        $first = Ticket::create([
            'customer_name' => 'Customer One',
            'status' => 'waiting',
        ]);

        $second = Ticket::create([
            'customer_name' => 'Customer Two',
            'status' => 'waiting',
        ]);

        $this->assertTrue($second->id > $first->id);
    }
    public function test_staff_can_call_the_next_waiting_customer(): void
{
    $staff = User::factory()->create();

    $first = Ticket::create([
        'customer_name' => 'Customer One',
        'status' => 'waiting',
    ]);

    Ticket::create([
        'customer_name' => 'Customer Two',
        'status' => 'waiting',
    ]);

    $this->actingAs($staff)
        ->post(route('staff.call-next'))
        ->assertRedirect(route('staff.dashboard'));

    $this->assertDatabaseHas('tickets', [
        'id' => $first->id,
        'status' => 'serving',
        'served_by' => $staff->id,
    ]);
}

public function test_staff_cannot_call_next_when_another_ticket_is_serving(): void
{
    $staff = User::factory()->create();

    Ticket::create([
        'customer_name' => 'Customer One',
        'status' => 'serving',
        'served_by' => $staff->id,
    ]);

    Ticket::create([
        'customer_name' => 'Customer Two',
        'status' => 'waiting',
    ]);

    $this->actingAs($staff)
        ->post(route('staff.call-next'));

    $this->assertDatabaseCount('tickets', 2);

    $this->assertDatabaseHas('tickets', [
        'customer_name' => 'Customer Two',
        'status' => 'waiting',
    ]);
}


public function test_staff_can_complete_the_current_ticket(): void
{
    $staff = User::factory()->create();

    $ticket = Ticket::create([
        'customer_name' => 'Customer One',
        'status' => 'serving',
        'served_by' => $staff->id,
    ]);

    $this->actingAs($staff)
        ->post(route('staff.complete'))
        ->assertRedirect(route('staff.dashboard'));

    $this->assertDatabaseHas('tickets', [
        'id' => $ticket->id,
        'status' => 'completed',
    ]);
}

public function test_staff_can_skip_the_current_ticket(): void
{
    $staff = User::factory()->create();

    $ticket = Ticket::create([
        'customer_name' => 'Customer One',
        'status' => 'serving',
        'served_by' => $staff->id,
    ]);

    $this->actingAs($staff)
        ->post(route('staff.skip'))
        ->assertRedirect(route('staff.dashboard'));

    $this->assertDatabaseHas('tickets', [
        'id' => $ticket->id,
        'status' => 'skipped',
    ]);
}

public function test_staff_cannot_complete_when_no_ticket_is_serving(): void
{
    $staff = User::factory()->create();

    $this->actingAs($staff)
        ->post(route('staff.complete'));

    $this->assertDatabaseCount('tickets', 0);
}


public function test_staff_can_skip_a_specific_waiting_ticket(): void
{
    $staff = User::factory()->create();

    $ticket = Ticket::create([
        'customer_name' => 'Customer One',
        'status' => 'waiting',
    ]);

    $this->actingAs($staff)
        ->post(route('staff.tickets.skip', $ticket->id))
        ->assertRedirect(route('staff.dashboard'));

    $this->assertDatabaseHas('tickets', [
        'id' => $ticket->id,
        'status' => 'skipped',
    ]);
}

public function test_staff_cannot_skip_a_completed_ticket(): void
{
    $staff = User::factory()->create();

    $ticket = Ticket::create([
        'customer_name' => 'Customer One',
        'status' => 'completed',
    ]);

    $this->actingAs($staff)
        ->post(route('staff.tickets.skip', $ticket->id));

    $this->assertDatabaseHas('tickets', [
        'id' => $ticket->id,
        'status' => 'completed',
    ]);
}


public function test_customer_can_view_number_of_customers_ahead(): void
{
    Ticket::create([
        'customer_name' => 'Customer One',
        'status' => 'waiting',
    ]);

    Ticket::create([
        'customer_name' => 'Customer Two',
        'status' => 'waiting',
    ]);

    $third = Ticket::create([
        'customer_name' => 'Customer Three',
        'status' => 'waiting',
    ]);

    $response = $this->get(route('customer.ticket', $third->id));

    $response->assertOk();
    $response->assertSee('2');
}

public function test_customer_status_endpoint_returns_current_status(): void
{
    $ticket = Ticket::create([
        'customer_name' => 'Customer One',
        'status' => 'waiting',
    ]);

    $response = $this->getJson(
        route('customer.ticket.status', $ticket->id)
    );

    $response->assertOk()
        ->assertJson([
            'id' => $ticket->id,
            'status' => 'waiting',
            'customers_ahead' => 0,
        ]);
}


public function test_guest_cannot_access_staff_dashboard(): void
{
    $this->get(route('dashboard'))
        ->assertRedirect(route('login'));
}

public function test_guest_cannot_call_next_customer(): void
{
    $this->post(route('staff.call-next'))
        ->assertRedirect(route('login'));
}


public function test_call_next_ignores_skipped_tickets_and_calls_oldest_waiting(): void
{
    $staff = User::factory()->create();

    $skipped = Ticket::create([
        'customer_name' => 'Skipped Customer',
        'status' => 'skipped',
    ]);

    $firstWaiting = Ticket::create([
        'customer_name' => 'First Waiting',
        'status' => 'waiting',
    ]);

    $secondWaiting = Ticket::create([
        'customer_name' => 'Second Waiting',
        'status' => 'waiting',
    ]);

    $this->actingAs($staff)
        ->post(route('staff.call-next'));

    $this->assertDatabaseHas('tickets', [
        'id' => $skipped->id,
        'status' => 'skipped',
    ]);

    $this->assertDatabaseHas('tickets', [
        'id' => $firstWaiting->id,
        'status' => 'serving',
    ]);

    $this->assertDatabaseHas('tickets', [
        'id' => $secondWaiting->id,
        'status' => 'waiting',
    ]);
}

public function test_completed_and_skipped_tickets_are_not_counted_as_customers_ahead(): void
{
    Ticket::create([
        'customer_name' => 'Completed Customer',
        'status' => 'completed',
    ]);

    Ticket::create([
        'customer_name' => 'Skipped Customer',
        'status' => 'skipped',
    ]);

    Ticket::create([
        'customer_name' => 'Waiting Customer',
        'status' => 'waiting',
    ]);

    $last = Ticket::create([
        'customer_name' => 'Last Customer',
        'status' => 'waiting',
    ]);

    $response = $this->getJson(
        route('customer.ticket.status', $last->id)
    );

    $response->assertOk()
        ->assertJson([
            'customers_ahead' => 1,
        ]);
}

public function test_staff_cannot_skip_a_ticket_that_is_already_serving(): void
{
    $staff = User::factory()->create();

    $ticket = Ticket::create([
        'customer_name' => 'Serving Customer',
        'status' => 'serving',
        'served_by' => $staff->id,
    ]);

    $this->actingAs($staff)
        ->post(route('staff.tickets.skip', $ticket->id));

    $this->assertDatabaseHas('tickets', [
        'id' => $ticket->id,
        'status' => 'serving',
    ]);
}

public function test_customer_cannot_view_a_nonexistent_ticket(): void
{
    $this->get(route('customer.ticket', 99999))
        ->assertNotFound();
}

public function test_guest_cannot_access_staff_dashboard_status_endpoint(): void
{
    $this->getJson(route('staff.dashboard.status'))
        ->assertUnauthorized();
}

}
