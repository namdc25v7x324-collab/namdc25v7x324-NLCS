@extends('layouts.store')
@section('title', 'Giỏ hàng · '.$site['site_name'])

@section('content')
<div class="container py-4 py-md-5">
    <h1 class="display-title mb-4">Giỏ hàng</h1>
    @if ($cart['changed'])
        <p class="alert alert-warning" role="status">Giá hoặc tồn kho vừa thay đổi. Vui lòng xem lại giỏ hàng.</p>
    @endif

    @if (!$cart['items'])
        <div class="empty-state">
            <p>Giỏ hàng đang trống.</p>
            <a class="btn btn-primary" href="{{ route('catalog') }}">Khám phá bộ sưu tập</a>
        </div>
    @else
        <div class="row g-4">
            <div class="col-lg-8">
                {{-- Mỗi ô số lượng bên dưới dùng form="cart-quantities" để cùng gửi một lần. --}}
                <form id="cart-quantities" method="post" action="{{ route('cart') }}">
                    @csrf
                    @method('PATCH')
                </form>
                <div class="content-panel">
                    @foreach ($cart['items'] as $item)
                        <article class="cart-item">
                            <a href="{{ route('products.show', $item['id']) }}" class="cart-photo">
                                <img src="{{ \App\Support\StoreDisplay::image($item['image'], $item['category']) }}" alt="">
                            </a>
                            <div class="flex-grow-1">
                                <h2 class="h6 mb-2"><a href="{{ route('products.show', $item['id']) }}">{{ $item['name'] }}</a></h2>
                                <p class="mb-2">{{ \App\Support\StoreDisplay::money($item['price']) }}</p>
                                <label class="visually-hidden" for="qty-{{ $item['id'] }}">Số lượng {{ $item['name'] }}</label>
                                <input form="cart-quantities"
                                       class="form-control quantity-input"
                                       id="qty-{{ $item['id'] }}"
                                       type="number"
                                       name="quantities[{{ $item['id'] }}]"
                                       min="0"
                                       max="{{ $item['stock'] }}"
                                       value="{{ $item['quantity'] }}"
                                       required>
                                <small class="d-block mt-1 text-body-secondary">Còn {{ $item['stock'] }} sản phẩm</small>
                            </div>
                            <form method="post" action="{{ route('cart.remove', $item['id']) }}">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger" aria-label="Xóa {{ $item['name'] }}">Xóa</button>
                            </form>
                        </article>
                    @endforeach
                    <div class="d-flex gap-2 mt-3 flex-wrap">
                        <button class="btn btn-outline-primary" form="cart-quantities">Lưu số lượng</button>
                        <form method="post" action="{{ route('cart') }}" data-confirm="Làm trống giỏ hàng?">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-outline-danger">Làm trống giỏ</button>
                        </form>
                    </div>
                </div>
            </div>
            <aside class="col-lg-4">
                <div class="content-panel">
                    <h2 class="h5">Tóm tắt giỏ hàng</h2>
                    <p>{{ $cart['count'] }} sản phẩm</p>
                    <p class="product-price fs-4">{{ \App\Support\StoreDisplay::money($cart['total']) }}</p>
                    <a class="btn btn-primary w-100" id="checkout-link" href="{{ route('checkout') }}">Tiến hành đặt hàng</a>
                    <a class="d-block text-center mt-3" href="{{ route('catalog') }}">Tiếp tục mua sắm</a>
                </div>
            </aside>
        </div>
    @endif
</div>
@endsection
