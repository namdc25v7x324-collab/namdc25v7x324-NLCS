<article class="card product-card h-100">
    <a href="{{ route('products.show', $product->id) }}" class="product-photo">
        <img src="{{ \App\Support\StoreDisplay::image($product->image, $product->category) }}" alt="{{ $product->name }}" loading="lazy">
    </a>
    <div class="card-body d-flex flex-column">
        <p class="small text-body-secondary mb-1">{{ $product->category }}</p>
        <h3 class="h6">
            <a class="stretched-title" href="{{ route('products.show', $product->id) }}">
                {{ $product->name }}
            </a>
        </h3>
        <p class="product-price mb-3">{{ \App\Support\StoreDisplay::money($product->price) }}</p>
        @if ($product->stock > 0)
            @guest
                <a class="btn btn-outline-primary btn-sm mt-auto" href="{{ route('login', ['product' => $product->id]) }}">Đăng nhập để mua</a>
            @else
            {{-- POST /cart gọi CartController::add(). Nếu không gửi quantity, mỗi lần bấm thêm 1 chiếc. --}}
            <form method="post" action="{{ route('cart') }}" class="mt-auto">
                @csrf
                <input name="id" type="hidden" value="{{ $product->id }}">
                <button class="btn btn-outline-primary btn-sm" aria-label="Thêm {{ $product->name }} vào giỏ">
                    Thêm vào giỏ
                </button>
            </form>
            @endguest
        @else
            <p class="text-body-secondary small mb-0 mt-auto">Hết hàng</p>
        @endif
    </div>
</article>
