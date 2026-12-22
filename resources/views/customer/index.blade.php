<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Get Your Queue Ticket</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-background font-sans text-foreground antialiased">

    <div class="mx-auto flex min-h-screen max-w-6xl flex-col px-4 py-6 sm:px-6 lg:px-8">

        <header class="flex items-center justify-between gap-4">
            <div class="flex items-center gap-2">
                <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-primary text-sm font-bold text-primary-foreground">
                    Q
                </span>
                <span class="font-semibold tracking-tight">Queue Management</span>
            </div>

            <april:button-link href="{{ route('login') }}" variant="outline" size="sm">
                Staff Login
            </april:button-link>
        </header>

        <main class="flex flex-1 items-center justify-center py-10">
            <div class="w-full max-w-md">

                <div class="mb-6 text-center">
                    <p class="text-sm font-medium uppercase tracking-widest text-muted-foreground">
                        Customer Queue
                    </p>
                    <h1 class="mt-2 text-3xl font-bold tracking-tight sm:text-4xl">
                        Get your queue ticket
                    </h1>
                    <p class="mt-3 text-muted-foreground">
                        Enter your name to get your queue ticket.
                    </p>
                </div>

                <april:card>
                    <slot:content class="pt-6">
                        <form action="{{ route('customer.store') }}" method="POST" class="space-y-5">
                            @csrf

                            <div class="space-y-2">
                                <april:label for="customer_name">
                                    Your Name
                                </april:label>

                                <april:input
                                    id="customer_name"
                                    type="text"
                                    name="customer_name"
                                    value="{{ old('customer_name') }}"
                                    placeholder="Enter your name"
                                    required
                                    maxlength="100"
                                />

                                @error('customer_name')
                                    <p class="text-sm text-destructive">
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <april:button type="submit" class="w-full" size="lg">
                                Get My Ticket
                            </april:button>

                            <p class="text-center text-xs text-muted-foreground">
                                Keep your ticket page open to see live status updates.
                            </p>
                        </form>
                    </slot:content>
                </april:card>

            </div>
        </main>

    </div>

</body>
</html>
