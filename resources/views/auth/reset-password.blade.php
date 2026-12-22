<x-guest-layout>
    <april:card>
        <slot:title>Reset Password</slot:title>
        <slot:description>Choose a new password for your staff account.</slot:description>

        <slot:content>
            <form method="POST" action="{{ route('password.store') }}" class="space-y-5">
                @csrf

                <input type="hidden" name="token" value="{{ $request->route('token') }}">

                <div class="space-y-2">
                    <april:label for="email">{{ __('Email') }}</april:label>
                    <april:input id="email" type="email" name="email" :value="old('email', $request->email)" required autofocus autocomplete="username" />
                    @error('email')
                        <p class="text-sm text-destructive">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-2">
                    <april:label for="password">{{ __('Password') }}</april:label>
                    <april:input id="password" type="password" name="password" required autocomplete="new-password" />
                    @error('password')
                        <p class="text-sm text-destructive">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-2">
                    <april:label for="password_confirmation">{{ __('Confirm Password') }}</april:label>
                    <april:input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" />
                    @error('password_confirmation')
                        <p class="text-sm text-destructive">{{ $message }}</p>
                    @enderror
                </div>

                <april:button type="submit" class="w-full">
                    {{ __('Reset Password') }}
                </april:button>
            </form>
        </slot:content>
    </april:card>
</x-guest-layout>
