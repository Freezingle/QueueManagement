<?php

namespace App\Http\Controllers;

use App\Services\QueueService;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class CustomerController extends Controller
{
    protected QueueService $queueService;

    public function __construct(QueueService $queueService)
    {
        $this->queueService = $queueService;
    }

    /**
     * Display the customer page.
     */
    public function index(): View
    {
        return view('customer.index');
    }

    /**
     * Generate a new customer ticket.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'min:2', 'max:100'],
        ]);

        $ticket = $this->queueService->createTicket(
            $validated['customer_name']
        );

        return redirect()->route('customer.ticket', $ticket->id);
    }

    /**
     * Display ticket details.
     */
    public function show(int $id): View
    {
        $details = $this->queueService->getTicketDetails($id);

        return view('customer.ticket', $details);
    }
    /**
 * Return the latest ticket status.
 */
public function status(int $id)
{
    $details = $this->queueService->getTicketDetails($id);

    return response()->json([
        'id' => $details['ticket']->id,
        'status' => $details['ticket']->status,
        'customers_ahead' => $details['customers_ahead'],
    ]);
}
}