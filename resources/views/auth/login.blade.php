<x-guest-layout>
    <april:card>
        <slot:title>Staff Login</slot:title>
        <slot:description>Sign in to manage the customer queue.</slot:description>

        <slot:content class="space-y-5">
            @if (session('status'))
                <april:alert>
                    <slot:description>{{ session('status') }}</slot:description>
                </april:alert>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

                <div class="space-y-2">
                    <april:label for="email">{{ __('Email') }}</april:label>
                    <april:input id="email" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
                    @error('email')
                        <p class="text-sm text-destructive">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-2">
                    <april:label for="password">{{ __('Password') }}</april:label>
                    <april:input id="password" type="password" name="password" required autocomplete="current-password" />
                    @error('password')
                        <p class="text-sm text-destructive">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center justify-between gap-4">
                    <label for="remember_me" class="inline-flex items-center gap-2 text-sm text-muted-foreground">
                        <april:checkbox id="remember_me" name="remember" />
                        <span>{{ __('Remember me') }}</span>
                    </label>

                    @if (Route::has('password.request'))
                        <april:button-link href="{{ route('password.request') }}" variant="link" class="h-auto p-0 text-sm">
                            {{ __('Forgot your password?') }}
                        </april:button-link>
                    @endif
                </div>

                <april:button type="submit" class="w-full">
                    {{ __('Log in') }}
                </april:button>
            </form>

            <april:separator />

            <div class="text-center text-sm text-muted-foreground">
                <april:button-link href="{{ route('customer.index') }}" variant="link" class="h-auto p-0 text-sm">
                    Back to customer queue
                </april:button-link>
            </div>
        </slot:content>
    </april:card>
</x-guest-layout>
