<div>
    <p>
        Order {{ $o->number }} for {{ $o->customer->name }} ({{ $o->customer->phone }}) is ~5 minutes to delivery at
        {{ $o->delivery_area }}, {{ $o->delivery_address }}.
    </p>
    <p>
        Order details:
    </p>
    <ul>
        @foreach ($o->items as $item)
            <li>{{ $item->product->name }} (x{{ $item->quantity }})</li>
        @endforeach
    </ul>
</div>
