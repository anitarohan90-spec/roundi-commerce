@props(['term'])

<div class="text-center py-12">
    <svg class="w-10 h-10 sm:w-12 sm:h-14 lg:w-14 lg:h-14 text-gray-400 mx-auto mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1">
        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
    </svg>
    <h3 class="mt-2 text-sm sm:text-base md:text-lg font-medium text-gray-900">No items found</h3>

    @if($term)
    <p class="mt-1 text-xs sm:text-sm md:text-base text-gray-500">
        No items were found matching your search for "{{ $term }}".
    </p>
    @endif
</div>
