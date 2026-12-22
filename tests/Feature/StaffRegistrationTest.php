<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StaffRegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_staff_can_register_another_staff_member(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $response = $this->actingAs($admin)->post(route('staff.register.store'), [
            'name' => 'New Staff',
            'email' => 'newstaff@queue.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect(route('staff.dashboard'));

        $this->assertDatabaseHas('users', [
            'name' => 'New Staff',
            'email' => 'newstaff@queue.com',
            'is_admin' => false,
        ]);
    }

    public function test_admin_sees_register_button_on_dashboard(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Register Other Staff');
    }

    public function test_non_admin_does_not_see_register_button(): void
    {
        $staff = User::factory()->create(['is_admin' => false]);

        $this->actingAs($staff)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertDontSee('Register Other Staff');
    }

    public function test_non_admin_cannot_register_staff(): void
    {
        $staff = User::factory()->create(['is_admin' => false]);

        $this->actingAs($staff)->get(route('staff.register'))->assertForbidden();

        $this->actingAs($staff)->post(route('staff.register.store'), [
            'name' => 'New Staff',
            'email' => 'newstaff@queue.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertForbidden();

        $this->assertDatabaseMissing('users', [
            'email' => 'newstaff@queue.com',
        ]);
    }
}
