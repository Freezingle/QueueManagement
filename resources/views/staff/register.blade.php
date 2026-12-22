<x-guest-layout>
    <april:card>
        <slot:title>Register Staff</slot:title>
        <slot:description>Create a new staff account for the queue dashboard.</slot:description>

        <slot:content>
            <form method="POST" action="{{ route('staff.register.store') }}" class="space-y-5">
                @csrf

                <div class="space-y-2">
                    <april:label for="name">Name</april:label>
                    <april:input id="name" type="text" name="name" value="{{ old('name') }}" required maxlength="255" />
                    @error('name')
                        <p class="text-sm text-destructive">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-2">
                    <april:label for="email">Email</april:label>
                    <april:input id="email" type="email" name="email" value="{{ old('email') }}" required maxlength="255" />
                    @error('email')
                        <p class="text-sm text-destructive">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-2">
                    <april:label for="password">Password</april:label>
                    <april:input id="password" type="password" name="password" required minlength="8" />
                    @error('password')
                        <p class="text-sm text-destructive">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-2">
                    <april:label for="password_confirmation">Confirm Password</april:label>
                    <april:input id="password_confirmation" type="password" name="password_confirmation" required minlength="8" />
                </div>

                <div class="flex flex-col gap-3 sm:flex-row">
                    <april:button type="submit" class="flex-1">
                        Register Staff
                    </april:button>

                    <april:button-link href="{{ route('staff.dashboard') }}" variant="outline" class="flex-1">
                        Back to Dashboard
                    </april:button-link>
                </div>
            </form>
        </slot:content>
    </april:card>
</x-guest-layout>
