<x-guest-layout>
    <april:card>
        <slot:title>Verify Email</slot:title>
        <slot:description>
            {{ __('Thanks for signing up! Before getting started, could you verify your email address by clicking on the link we just emailed to you? If you didn\'t receive the email, we will gladly send you another.') }}
        </slot:description>

        <slot:content class="space-y-5">
            @if (session('status') == 'verification-link-sent')
                <april:alert>
                    <slot:description>
                        {{ __('A new verification link has been sent to the email address you provided during registration.') }}
                    </slot:description>
                </april:alert>
            @endif

            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <form method="POST" action="{{ route('verification.send') }}">
                    @csrf
                    <april:button type="submit">
                        {{ __('Resend Verification Email') }}
                    </april:button>
                </form>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <april:button type="submit" variant="outline">
                        {{ __('Log Out') }}
                    </april:button>
                </form>
            </div>
        </slot:content>
    </april:card>
</x-guest-layout>
