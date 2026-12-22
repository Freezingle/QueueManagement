<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Queue Management') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen items-center justify-center bg-background p-6 font-sans text-foreground antialiased">
    <div class="w-full max-w-md text-center">
        <span class="mx-auto mb-4 flex h-12 w-12 items-center justify-center rounded-xl bg-primary text-lg font-bold text-primary-foreground">
            Q
        </span>
        <h1 class="text-3xl font-bold tracking-tight">Queue Management System</h1>
        <p class="mt-3 text-muted-foreground">
            A simple single-queue ticket system for customers and staff.
        </p>
        <div class="mt-6 flex flex-wrap justify-center gap-3">
            <april:button-link href="{{ route('customer.index') }}">
                Get a Ticket
            </april:button-link>
            @if (Route::has('login'))
                <april:button-link href="{{ route('login') }}" variant="outline">
                    Staff Login
                </april:button-link>
            @endif
        </div>
    </div>
</body>
</html>
