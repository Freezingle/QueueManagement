<?php

namespace App\Http\Controllers;

use App\Services\QueueService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class StaffQueueController extends Controller
{
    protected QueueService $queueService;

    public function __construct(QueueService $queueService)
    {
        $this->queueService = $queueService;
    }

    public function callNext(Request $request): RedirectResponse
    {
        $this->queueService->callNext($request->user());

        return redirect()->route('staff.dashboard')
            ->with('success', 'Next customer has been called.');
    }

    public function completeCurrent(Request $request): RedirectResponse
    {
        $this->queueService->completeCurrent($request->user());

        return redirect()->route('staff.dashboard')
            ->with('success', 'Current ticket has been completed.');
    }

    public function skipCurrent(Request $request): RedirectResponse
    {
        $this->queueService->skipCurrent($request->user());

        return redirect()->route('staff.dashboard')
            ->with('success', 'Current ticket has been skipped.');
    }

public function skipTicket(Request $request, int $id): RedirectResponse
{
    $this->queueService->skipTicket($request->user(), $id);

    return redirect()->route('staff.dashboard')
        ->with('success', "Ticket #{$id} has been skipped.");
}

}
