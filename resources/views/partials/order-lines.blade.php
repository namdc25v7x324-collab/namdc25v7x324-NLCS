<ul class="list-group list-group-flush">
    @foreach ($lines as $line)
        <li class="list-group-item px-0 d-flex flex-wrap justify-content-between gap-2">
            <span>
                {{ $line->product_name }} × {{ $line->quantity }}
                @if ($line->product_category)
                    <span class="text-body-secondary">({{ $line->product_category }})</span>
                @endif
            </span>
            <span>{{ \App\Support\StoreDisplay::money($line->price * $line->quantity) }}</span>
        </li>
    @endforeach
</ul>
