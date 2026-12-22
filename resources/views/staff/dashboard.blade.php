<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Staff Dashboard</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-background font-sans text-foreground antialiased">

    <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">

        <!-- Header -->
        <header class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-center gap-3">
                <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-primary text-base font-bold text-primary-foreground">
                    Q
                </span>
                <div>
                    <h1 class="text-2xl font-bold tracking-tight sm:text-3xl">Queue Dashboard</h1>
                    <p class="text-sm text-muted-foreground">
                        Manage and monitor the live customer queue.
                    </p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <div class="flex items-center gap-2 rounded-lg border bg-card px-3 py-2">
                    <april:avatar size="sm">
                        <slot:fallback class="p-0 text-xs font-semibold">
                            {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                        </slot:fallback>
                    </april:avatar>
                    <div class="leading-tight">
                        <p class="text-sm font-medium">{{ Auth::user()->name }}</p>
                        <p class="text-xs text-muted-foreground">
                            {{ Auth::user()->isAdmin() ? 'Admin Staff' : 'Staff' }}
                        </p>
                    </div>
                </div>

                @if (Auth::user()->isAdmin())
                    <april:button-link href="{{ route('staff.register') }}">
                        Register Other Staff
                    </april:button-link>
                @endif

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <april:button type="submit" variant="outline">
                        Logout
                    </april:button>
                </form>
            </div>
        </header>

        <!-- Messages -->
        @if (session('success'))
            <april:alert class="mb-6">
                <slot:title>Success</slot:title>
                <slot:description>{{ session('success') }}</slot:description>
            </april:alert>
        @endif

        @if ($errors->any())
            <april:alert variant="destructive" class="mb-6">
                <slot:title>Something went wrong</slot:title>
                <slot:description>{{ $errors->first() }}</slot:description>
            </april:alert>
        @endif

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">

            <!-- Currently Serving -->
            <april:card>
                <slot:title>Currently Serving</slot:title>
                <slot:description>Handle the customer at the counter.</slot:description>

                <slot:content class="space-y-4">
                    <div id="serving-list" class="space-y-4">
                        @forelse ($serving as $ticket)
                            <div class="rounded-lg border bg-muted/30 p-4">
                                <p class="text-2xl font-bold">
                                    Ticket #{{ $ticket->id }}
                                </p>
                                <p class="mb-4 text-muted-foreground">
                                    {{ $ticket->customer_name }}
                                </p>

                                <div class="flex gap-3">
                                    <form method="POST" action="{{ route('staff.complete') }}">
                                        @csrf
                                        <april:button type="submit">
                                            Complete
                                        </april:button>
                                    </form>

                                    <form method="POST" action="{{ route('staff.skip') }}">
                                        @csrf
                                        <april:button type="submit" variant="destructive">
                                            Skip
                                        </april:button>
                                    </form>
                                </div>
                            </div>
                        @empty
                            <p class="text-muted-foreground">No customer is currently being served.</p>
                        @endforelse
                    </div>

                    <form method="POST" action="{{ route('staff.call-next') }}" class="pt-2">
                        @csrf
                        <april:button type="submit" size="lg" class="w-full">
                            Call Next Customer
                        </april:button>
                    </form>
                </slot:content>
            </april:card>

            <!-- Waiting Queue -->
            <april:card>
                <slot:title>
                    Waiting Queue (<span id="waiting-count">{{ $waiting->count() }}</span>)
                </slot:title>
                <slot:description>Customers waiting in arrival order.</slot:description>

                <slot:content>
                    <div id="waiting-list">
                        @forelse ($waiting as $ticket)
                            <div class="flex items-center justify-between gap-3 border-b py-3 last:border-b-0">
                                <div>
                                    <p class="font-semibold">
                                        #{{ $ticket->id }} — {{ $ticket->customer_name }}
                                    </p>
                                    <april:badge variant="secondary" class="mt-1">
                                        Waiting
                                    </april:badge>
                                </div>

                                <form method="POST"
                                    action="{{ route('staff.tickets.skip', $ticket->id) }}">
                                    @csrf
                                    <april:button type="submit" variant="destructive" size="sm">
                                        Skip
                                    </april:button>
                                </form>
                            </div>
                        @empty
                            <p class="text-muted-foreground">No customers waiting.</p>
                        @endforelse
                    </div>
                </slot:content>
            </april:card>

            <!-- Completed -->
            <april:card>
                <slot:title>Completed</slot:title>
                <slot:description>Customers served successfully.</slot:description>

                <slot:content>
                    <div id="completed-list">
                        @forelse ($completed as $ticket)
                            <div class="border-b py-3 last:border-b-0">
                                <p>#{{ $ticket->id }} — {{ $ticket->customer_name }}</p>
                            </div>
                        @empty
                            <p class="text-muted-foreground">No completed tickets.</p>
                        @endforelse
                    </div>
                </slot:content>
            </april:card>

            <!-- Skipped -->
            <april:card>
                <slot:title>Skipped</slot:title>
                <slot:description>Customers skipped by staff.</slot:description>

                <slot:content>
                    <div id="skipped-list">
                        @forelse ($skipped as $ticket)
                            <div class="border-b py-3 last:border-b-0">
                                <p>#{{ $ticket->id }} — {{ $ticket->customer_name }}</p>
                            </div>
                        @empty
                            <p class="text-muted-foreground">No skipped tickets.</p>
                        @endforelse
                    </div>
                </slot:content>
            </april:card>

        </div>
    </div>

    <!-- Automatic Dashboard Polling -->
    <script>
        const statusUrl = @json(route('staff.dashboard.status'));
        const skipUrlTemplate = @json(route('staff.tickets.skip', ['id' => '__ID__']));
        const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

        const servingList = document.getElementById('serving-list');
        const waitingList = document.getElementById('waiting-list');
        const completedList = document.getElementById('completed-list');
        const skippedList = document.getElementById('skipped-list');
        const waitingCount = document.getElementById('waiting-count');

        function createElement(tag, className, text) {
            const element = document.createElement(tag);
            element.className = className;
            element.textContent = text;
            return element;
        }

        function createForm(action, label, colorClass) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = action;

            const csrf = document.createElement('input');
            csrf.type = 'hidden';
            csrf.name = '_token';
            csrf.value = csrfToken;
            form.appendChild(csrf);

            const button = createElement(
                'button',
                'inline-flex h-9 items-center justify-center whitespace-nowrap rounded-md px-3 text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 ' + colorClass,
                label
            );
            button.type = 'submit';

            form.appendChild(button);
            return form;
        }

        function renderEmpty(container, message) {
            container.replaceChildren(
                createElement('p', 'text-muted-foreground', message)
            );
        }

        function renderServing(tickets) {
            servingList.replaceChildren();

            if (!tickets.length) {
                renderEmpty(servingList, 'No customer is currently being served.');
                return;
            }

            tickets.forEach(ticket => {
                const card = createElement('div', 'rounded-lg border bg-muted/30 p-4');
                card.appendChild(createElement(
                    'p', 'text-2xl font-bold', `Ticket #${ticket.id}`
                ));
                card.appendChild(createElement(
                    'p', 'mb-4 text-muted-foreground', ticket.customer_name
                ));

                const actions = createElement('div', 'flex gap-3');

                actions.appendChild(createForm(
                    @json(route('staff.complete')),
                    'Complete',
                    'bg-primary text-primary-foreground hover:bg-primary/90'
                ));

                actions.appendChild(createForm(
                    @json(route('staff.skip')),
                    'Skip',
                    'bg-destructive text-destructive-foreground hover:bg-destructive/90'
                ));

                card.appendChild(actions);
                servingList.appendChild(card);
            });
        }

        function renderWaiting(tickets) {
            waitingList.replaceChildren();
            waitingCount.textContent = tickets.length;

            if (!tickets.length) {
                renderEmpty(waitingList, 'No customers waiting.');
                return;
            }

            tickets.forEach(ticket => {
                const row = createElement(
                    'div',
                    'flex items-center justify-between gap-3 border-b py-3 last:border-b-0'
                );

                const details = createElement('div', '');
                details.appendChild(createElement(
                    'p',
                    'font-semibold',
                    `#${ticket.id} — ${ticket.customer_name}`
                ));
                details.appendChild(createElement(
                    'p',
                    'mt-1 text-xs font-semibold text-muted-foreground',
                    'Waiting'
                ));

                const form = createForm(
                    skipUrlTemplate.replace('__ID__', ticket.id),
                    'Skip',
                    'bg-destructive text-destructive-foreground hover:bg-destructive/90'
                );

                row.appendChild(details);
                row.appendChild(form);
                waitingList.appendChild(row);
            });
        }

        function renderHistory(container, tickets, emptyMessage) {
            container.replaceChildren();

            if (!tickets.length) {
                renderEmpty(container, emptyMessage);
                return;
            }

            tickets.forEach(ticket => {
                const row = createElement('div', 'border-b py-3 last:border-b-0');
                row.appendChild(createElement(
                    'p',
                    '',
                    `#${ticket.id} — ${ticket.customer_name}`
                ));
                container.appendChild(row);
            });
        }

        async function refreshDashboard() {
            try {
                const response = await fetch(statusUrl, {
                    headers: {
                        'Accept': 'application/json'
                    }
                });

                if (!response.ok) {
                    throw new Error('Failed to fetch dashboard data.');
                }

                const data = await response.json();

                renderServing(data.serving);
                renderWaiting(data.waiting);
                renderHistory(
                    completedList,
                    data.completed,
                    'No completed tickets.'
                );
                renderHistory(
                    skippedList,
                    data.skipped,
                    'No skipped tickets.'
                );

            } catch (error) {
                console.error('Dashboard polling error:', error);
            }
        }

        refreshDashboard();

        const pollingInterval = setInterval(refreshDashboard, 4000);

        window.addEventListener('beforeunload', () => {
            clearInterval(pollingInterval);
        });
    </script>

</body>
</html>
