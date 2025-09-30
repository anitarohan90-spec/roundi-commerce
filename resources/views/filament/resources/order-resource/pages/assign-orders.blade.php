<x-filament::section>
    <x-slot name="heading">
        Pending Assignments by Collection Point 📍
    </x-slot>

    <div class="space-y-4">
        @forelse ($collectionPoints as $point)
            <div class="p-4 bg-white rounded-lg shadow dark:bg-gray-800 flex items-center justify-between">
                <div>
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">{{ $point->name }}</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400">
                        <span class="font-bold text-primary-600">{{ $point->orders_count }}</span> pending orders.
                    </p>
                </div>

                <div class="flex space-x-2">
                    {{-- Button to manually select a driver --}}
                    {{ $this->assignAction(['collectionPointId' => $point->id]) }}

                    {{-- Button for one-click assignment --}}
                    {{ $this->autoAssignAction(['collectionPointId' => $point->id]) }}
                </div>
            </div>
        @empty
            <div class="p-4 text-center text-gray-500 dark:text-gray-400">
                🎉 No collection points currently have pending orders.
            </div>
        @endforelse
    </div>
</x-filament::section>
