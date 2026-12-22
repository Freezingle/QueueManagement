<x-guest-layout>
    <april:card>
        <slot:title>Confirm Password</slot:title>
        <slot:description>
            {{ __('This is a secure area of the application. Please confirm your password before continuing.') }}
        </slot:description>

        <slot:content>
            <form method="POST" action="{{ route('password.confirm') }}" class="space-y-5">
                @csrf

                <div class="space-y-2">
                    <april:label for="password">{{ __('Password') }}</april:label>
                    <april:input id="password" type="password" name="password" required autocomplete="current-password" />
                    @error('password')
                        <p class="text-sm text-destructive">{{ $message }}</p>
                    @enderror
                </div>

                <april:button type="submit" class="w-full">
                    {{ __('Confirm') }}
                </april:button>
            </form>
        </slot:content>
    </april:card>
</x-guest-layout>
