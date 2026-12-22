<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
        <april:card>
            <slot:title>Welcome back</slot:title>
            <slot:description>{{ __("You're logged in!") }}</slot:description>
            <slot:content class="pt-4">
                <april:button-link href="{{ route('staff.dashboard') }}">
                    Open Queue Dashboard
                </april:button-link>
            </slot:content>
        </april:card>
    </div>
</x-app-layout>
