

<div class="marquee-container hidden mt-2  md:flex items-center justify-center w-full mx-auto overflow-hidden relative bg-gray-50 border-b border-gray-200 py-2 shadow-sm rounded">
    <div class="marquee-text flex whitespace-nowrap animate-marquee space-x-10 px-4">
        @foreach ($messages as $message)
            <span class="text-md md:text-md lg:text-lg font-medium {{ $message->color }}">
                {{ $message->text }}
            </span>
        @endforeach
    </div>
</div>

