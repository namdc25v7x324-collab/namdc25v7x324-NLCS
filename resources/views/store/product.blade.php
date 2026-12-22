@extends('layouts.store')
@section('title', $product->name.' · '.$site['site_name'])

@section('content')
<div class="container py-4 py-md-5">
    <nav class="mb-4" aria-label="Đường dẫn">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('catalog') }}">Bộ sưu tập</a></li>
            @if ($product->category)
                <li class="breadcrumb-item">
                    <a href="{{ route('catalog', ['category' => $product->category]) }}">
                        {{ $product->category }}
                    </a>
                </li>
            @endif
            <li class="breadcrumb-item active" aria-current="page">{{ $product->name }}</li>
        </ol>
    </nav>
    <div class="row g-4 g-lg-5 align-items-center">
        <div class="col-md-6">
            <div class="product-detail-photo">
                <img src="{{ \App\Support\StoreDisplay::image($product->image, $product->category) }}" alt="{{ $product->name }}">
            </div>
        </div>
        <div class="col-md-6">
            <p class="eyebrow">{{ $product->category }}</p>
            <h1 class="display-title">{{ $product->name }}</h1>
            <p class="product-price fs-3">{{ \App\Support\StoreDisplay::money($product->price) }}</p>
            <p class="preserve-lines">{{ $product->description }}</p>
            <hr>
            @if ($product->stock > 0)
                <p class="text-body-secondary">Còn {{ $product->stock }} sản phẩm</p>
                @guest
                    <a class="btn btn-primary" href="{{ route('login', ['product' => $product->id]) }}">Đăng nhập để mua</a>
                @else
                <form class="d-flex align-items-end flex-wrap gap-3" method="post" action="{{ route('cart') }}">
                    @csrf
                    <input name="id" type="hidden" value="{{ $product->id }}">
                    <div>
                        <label class="form-label" for="quantity">Số lượng</label>
                        <input class="form-control quantity-input" id="quantity" name="quantity"
                               type="number" min="1" max="{{ $product->stock }}"
                               data-in-cart="{{ session('cart.'.$product->id.'.quantity', 0) }}"
                               value="{{ old('quantity', 1) }}" required>
                    </div>
                    <button class="btn btn-primary">Thêm vào giỏ</button>
                </form>
                @endguest
            @else
                <p class="text-body-secondary">Sản phẩm tạm hết hàng.</p>
            @endif
        </div>
    </div>
    @if ($related->isNotEmpty())
        <section class="section-block">
            <h2 class="section-title mb-3">Sản phẩm cùng danh mục</h2>
            <div class="row row-cols-2 row-cols-lg-4 g-3">
                @foreach ($related as $item)
                    <div class="col">
                        @include('partials.product-card', ['product' => $item])
                    </div>
                @endforeach
            </div>
        </section>
    @endif
</div>
@endsection
