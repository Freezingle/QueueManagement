<?php
namespace App\Services;

use App\Models\Ticket;
use App\Models\User;
use App\Models\QueueLock;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class QueueService
{
    /**
     * Generate a new customer ticket.
     */
    public function createTicket(string $customerName): Ticket
    {
        return Ticket::create([
            'customer_name' => $customerName,
            'status' => Ticket::STATUS_WAITING,
        ]);
    }

    /**
     * Acquire the global queue lock.
     */
    private function acquireQueueLock(): void
    {
        QueueLock::where('lock_key', 'queue')
            ->lockForUpdate()
            ->firstOrFail();
    }

    /**
     * Call the next customer in the queue.
     */
    public function callNext(User $staff): Ticket
    {
        return DB::transaction(function () use ($staff) {

            $this->acquireQueueLock();

            $current = Ticket::where(
                'status',
                Ticket::STATUS_SERVING
            )->lockForUpdate()->first();

            if ($current) {
                throw ValidationException::withMessages([
                    'queue' => 'A customer is already being served.',
                ]);
            }

            $ticket = Ticket::where(
                'status',
                Ticket::STATUS_WAITING
            )
                ->orderBy('id')
                ->lockForUpdate()
                ->first();

            if (!$ticket) {
                throw ValidationException::withMessages([
                    'queue' => 'No customers are waiting.',
                ]);
            }

            $ticket->update([
                'status' => Ticket::STATUS_SERVING,
                'served_by' => $staff->id,
            ]);

            return $ticket;
        });
    }

    /**
     * Complete the currently serving customer.
     */
    public function completeCurrent(User $staff): Ticket
    {
        return DB::transaction(function () {

            $this->acquireQueueLock();

            $ticket = Ticket::where(
                'status',
                Ticket::STATUS_SERVING
            )->lockForUpdate()->first();

            if (!$ticket) {
                throw ValidationException::withMessages([
                    'queue' => 'There is no customer currently being served.',
                ]);
            }

            $ticket->update([
                'status' => Ticket::STATUS_COMPLETED,
            ]);

            return $ticket;
        });
    }

    /**
     * Skip the currently serving customer.
     */
    public function skipCurrent(User $staff): Ticket
    {
        return DB::transaction(function () {

            $this->acquireQueueLock();

            $ticket = Ticket::where(
                'status',
                Ticket::STATUS_SERVING
            )->lockForUpdate()->first();

            if (!$ticket) {
                throw ValidationException::withMessages([
                    'queue' => 'There is no customer currently being served.',
                ]);
            }

            $ticket->update([
                'status' => Ticket::STATUS_SKIPPED,
            ]);

            return $ticket;
        });
    }

    /**
     * Skip a specific waiting customer.
     */
    public function skipTicket(User $staff, int $ticketId): Ticket
    {
        return DB::transaction(function () use ($ticketId) {

            $this->acquireQueueLock();

            $ticket = Ticket::whereKey($ticketId)
                ->lockForUpdate()
                ->firstOrFail();

            if ($ticket->status !== Ticket::STATUS_WAITING) {
                throw ValidationException::withMessages([
                    'ticket' => 'Only waiting tickets can be skipped.',
                ]);
            }

            $ticket->update([
                'status' => Ticket::STATUS_SKIPPED,
            ]);

            return $ticket;
        });
    }

    /**
     * Count waiting customers ahead of a given ticket.
     */
    public function getCustomersAhead(Ticket $ticket): int
    {
        if ($ticket->status !== Ticket::STATUS_WAITING) {
            return 0;
        }

        return Ticket::where('status', Ticket::STATUS_WAITING)
            ->where('id', '<', $ticket->id)
            ->count();
    }

    /**
     * Retrieve a ticket and its queue position.
     */
    public function getTicketDetails(int $ticketId): array
    {
        $ticket = Ticket::findOrFail($ticketId);

        return [
            'ticket' => $ticket,
            'customers_ahead' => $this->getCustomersAhead($ticket),
        ];
    }

    /**
     * Retrieve tickets grouped by their status.
     */
    public function getDashboardTickets(): array
    {
        return [
            'waiting' => Ticket::where('status', Ticket::STATUS_WAITING)
                ->orderBy('id')
                ->get(),

            'serving' => Ticket::where('status', Ticket::STATUS_SERVING)
                ->orderBy('id')
                ->get(),

            'completed' => Ticket::where('status', Ticket::STATUS_COMPLETED)
                ->orderByDesc('id')
                ->get(),

            'skipped' => Ticket::where('status', Ticket::STATUS_SKIPPED)
                ->orderByDesc('id')
                ->get(),
        ];
    }
}
