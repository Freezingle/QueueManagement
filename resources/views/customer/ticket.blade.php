<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Your Queue Ticket</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-background font-sans text-foreground antialiased">

    @php
        $statusClasses = [
            'waiting' => 'border-yellow-300 bg-yellow-100 text-yellow-800',
            'serving' => 'border-blue-300 bg-blue-100 text-blue-800',
            'completed' => 'border-green-300 bg-green-100 text-green-800',
            'skipped' => 'border-red-300 bg-red-100 text-red-800',
        ];
    @endphp

    <div class="mx-auto flex min-h-screen max-w-6xl flex-col px-4 py-6 sm:px-6 lg:px-8">

        <header class="flex items-center justify-between gap-4">
            <a href="{{ route('customer.index') }}" class="flex items-center gap-2">
                <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-primary text-sm font-bold text-primary-foreground">
                    Q
                </span>
                <span class="font-semibold tracking-tight">Queue Management</span>
            </a>

            <april:button-link href="{{ route('customer.index') }}" variant="outline" size="sm">
                New Ticket
            </april:button-link>
        </header>

        <main class="flex flex-1 items-center justify-center py-10">
            <div class="w-full max-w-md">

                <april:card class="text-center">
                    <slot:title>Your Queue Ticket</slot:title>
                    <slot:description>
                        Hello, {{ $ticket->customer_name }}
                    </slot:description>

                    <slot:content class="space-y-6 pt-2">

                        <!-- Ticket Number -->
                        <div class="rounded-xl border bg-primary/10 p-6">
                            <p class="text-sm font-medium text-muted-foreground">
                                Your Ticket Number
                            </p>
                            <h2 class="mt-2 text-6xl font-bold tracking-tight text-primary-foreground">
                                #{{ $ticket->id }}
                            </h2>
                        </div>

                        <!-- Current Status -->
                        <div class="space-y-2">
                            <p class="text-sm text-muted-foreground">
                                Current Status
                            </p>

                            <april:badge
                                id="ticket-status"
                                variant="secondary"
                                class="px-4 py-1.5 text-sm {{ $statusClasses[$ticket->status] ?? '' }}"
                            >
                                {{ ucfirst($ticket->status) }}
                            </april:badge>
                        </div>

                        <!-- Customers Ahead -->
                        <div
                            id="customers-ahead-container"
                            class="rounded-xl border bg-muted/40 p-4"
                            style="{{ $ticket->status === 'waiting' ? '' : 'display: none;' }}"
                        >
                            <p class="text-sm text-muted-foreground">
                                Customers Ahead of You
                            </p>

                            <p id="customers-ahead" class="mt-2 text-3xl font-bold">
                                {{ $customers_ahead }}
                            </p>
                        </div>

                        <april:separator />

                        <p class="text-xs text-muted-foreground">
                            Keep this page open to monitor your ticket.
                        </p>

                    </slot:content>
                </april:card>

            </div>
        </main>

    </div>

    <!-- Automatic Ticket Status Refresh -->
    <script>

        const statusUrl = @json(
            route('customer.ticket.status', $ticket->id)
        );

        const statusElement = document.getElementById('ticket-status');
        const aheadElement = document.getElementById('customers-ahead');
        const aheadContainer = document.getElementById('customers-ahead-container');

        async function refreshTicket() {

            try {

                const response = await fetch(statusUrl, {
                    headers: {
                        'Accept': 'application/json'
                    }
                });

                if (!response.ok) {
                    throw new Error('Unable to retrieve ticket status.');
                }

                const data = await response.json();

                // Update ticket status
                const status = data.status;

                statusElement.textContent =
                    status.charAt(0).toUpperCase() + status.slice(1);

                // Status colors
                const statusClasses = {
                    waiting: 'border-yellow-300 bg-yellow-100 text-yellow-800',
                    serving: 'border-blue-300 bg-blue-100 text-blue-800',
                    completed: 'border-green-300 bg-green-100 text-green-800',
                    skipped: 'border-red-300 bg-red-100 text-red-800'
                };

                statusElement.className =
                    'inline-flex items-center rounded-full border px-4 py-1.5 text-sm font-semibold ' +
                    (statusClasses[status] || 'bg-secondary text-secondary-foreground');

                // Update customers ahead
                if (status === 'waiting') {

                    aheadContainer.style.display = 'block';

                    aheadElement.textContent =
                        data.customers_ahead ?? 0;

                } else {

                    aheadContainer.style.display = 'none';

                }

            } catch (error) {

                console.error('Polling error:', error);

            }

        }

        // Load latest ticket status immediately
        refreshTicket();

        // Refresh every 4 seconds
        const pollingInterval = setInterval(refreshTicket, 4000);

        // Stop polling when leaving the page
        window.addEventListener('beforeunload', () => {
            clearInterval(pollingInterval);
        });

    </script>

</body>
</html>
