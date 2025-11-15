<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-2xl text-[#1A1A1A] leading-tight">
                {{ __('Dashboard') }}
            </h2>
        </div>
    </x-slot>

    <livewire:owner.dashboard-overview />
</x-app-layout>