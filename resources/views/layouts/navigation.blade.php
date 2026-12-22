<nav class="border-b bg-card text-card-foreground">
    <div class="mx-auto flex h-16 max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">
        <div class="flex items-center gap-6">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-2">
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-primary text-sm font-bold text-primary-foreground">
                    Q
                </span>
                <span class="font-semibold tracking-tight">Queue Management</span>
            </a>

            <april:button-link href="{{ route('staff.dashboard') }}" variant="ghost" size="sm">
                {{ __('Dashboard') }}
            </april:button-link>
        </div>

        <div class="flex items-center gap-3">
            <div class="hidden text-right sm:block">
                <p class="text-sm font-medium">{{ Auth::user()->name }}</p>
                <p class="text-xs text-muted-foreground">{{ Auth::user()->email }}</p>
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <april:button type="submit" variant="outline" size="sm">
                    {{ __('Log Out') }}
                </april:button>
            </form>
        </div>
    </div>
</nav>
