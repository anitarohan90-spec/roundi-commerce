@php
    $value = $getState() ?? 0;
@endphp

<div class="flex items-center space-x-2">
    <span
        class="
            inline-flex items-center px-3 py-1 rounded-full text-xs font-medium
            @if ($value === 0) bg-gray-200 text-gray-700
            @elseif($value < 20) bg-yellow-300 text-yellow-700
            @elseif($value < 100) bg-blue-400 text-blue-700
            @else bg-green-500 text-green-700 @endif
        ">
        {{ $value }} sold
    </span>
</div>
