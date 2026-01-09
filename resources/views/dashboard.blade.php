<x-app-layout>
    <x-slot name="header">
        <h2 class="h-6 text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            <div class="overflow-hidden bg-white shadow-sm dark:bg-gray-800 sm:rounded-lg">
                <div class="p-6 text-center text-gray-900 dark:text-gray-100">
                    {{ __('Welcome to Larapark, the best free parking management system!') }}
                </div>
            </div>
        </div>

        <div class="mx-auto mt-5 max-w-7xl sm:px-6 lg:px-8">
            <div class="flex flex-col justify-center gap-5 text-center text-gray-900 sm:flex-row dark:text-gray-100">
                <div class="flex flex-col w-full gap-2 p-6 bg-white shadow-sm sm:w-1/3 dark:bg-gray-800 sm:rounded-lg">
                    <span>TOTAL NUMBER OF VEHICLES</span>
                    <b class="text-5xl">{{ $vehicles_count }}</b>
                </div>
                <div class="flex flex-col w-full gap-2 p-6 bg-white shadow-sm sm:w-1/3 dark:bg-gray-800 sm:rounded-lg">
                    <span>ACTIVE VEHICLES</span>
                    <b class="text-5xl">{{ $active_count }}</b>
                </div>
                <div class="flex flex-col w-full gap-2 p-6 bg-white shadow-sm sm:w-1/3 dark:bg-gray-800 sm:rounded-lg">
                    <span>TOTAL COLLECTED</span>
                    <b class="text-5xl">₱ {{ $money_count }}</b>
                </div>
                <div class="flex flex-col w-full gap-2 p-6 bg-white shadow-sm sm:w-1/3 dark:bg-gray-800 sm:rounded-lg">
                    <span>SLOTS AVAILABLE</span>
                    <b class="text-5xl">{{ $slots_available }} / {{ $total_slots }}</b>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
