<x-guest-layout>
    <april:card>
        <slot:title>Forgot Password</slot:title>
        <slot:description>
            {{ __('Forgot your password? No problem. Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.') }}
        </slot:description>

        <slot:content class="space-y-5">
            @if (session('status'))
                <april:alert>
                    <slot:description>{{ session('status') }}</slot:description>
                </april:alert>
            @endif

            <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
                @csrf

                <div class="space-y-2">
                    <april:label for="email">{{ __('Email') }}</april:label>
                    <april:input id="email" type="email" name="email" :value="old('email')" required autofocus />
                    @error('email')
                        <p class="text-sm text-destructive">{{ $message }}</p>
                    @enderror
                </div>

                <april:button type="submit" class="w-full">
                    {{ __('Email Password Reset Link') }}
                </april:button>
            </form>
        </slot:content>
    </april:card>
</x-guest-layout>
