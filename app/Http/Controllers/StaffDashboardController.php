<?php

namespace App\Http\Controllers;

use App\Services\QueueService;
use Illuminate\View\View;

class StaffDashboardController extends Controller
{
    protected QueueService $queueService;

    public function __construct(QueueService $queueService)
    {
        $this->queueService = $queueService;
    }

    public function index(): View
    {
        $tickets = $this->queueService->getDashboardTickets();

        return view('staff.dashboard', $tickets);
    }

    public function status()
    {
    $tickets = $this->queueService->getDashboardTickets();

    return response()->json([
        'waiting' => $tickets['waiting']->map(fn ($ticket) => [
            'id' => $ticket->id,
            'customer_name' => $ticket->customer_name,
        ])->values(),

        'serving' => $tickets['serving']->map(fn ($ticket) => [
            'id' => $ticket->id,
            'customer_name' => $ticket->customer_name,
        ])->values(),

        'completed' => $tickets['completed']->map(fn ($ticket) => [
            'id' => $ticket->id,
            'customer_name' => $ticket->customer_name,
        ])->values(),

        'skipped' => $tickets['skipped']->map(fn ($ticket) => [
            'id' => $ticket->id,
            'customer_name' => $ticket->customer_name,
        ])->values(),
    ]);
}

}