@extends('layouts.admin')
@section('title', 'Xem trước sản phẩm · ValiStore')

@section('content')
<a href="{{ route('admin.products') }}">‹ Danh sách sản phẩm</a>
<div class="d-flex flex-wrap justify-content-between gap-2 align-items-center my-3">
    <h1 class="section-title mb-0">Xem trước sản phẩm</h1>
    <span class="badge rounded-pill {{ $product->is_active ? 'text-bg-success' : 'text-bg-secondary' }}">
        {{ $product->is_active ? 'Đang hiển thị' : 'Đã ẩn khỏi cửa hàng' }}
    </span>
</div>
<div class="content-panel">
    <div class="row align-items-center g-4">
        <div class="col-md-6">
            <div class="product-detail-photo">
                <img src="{{ \App\Support\StoreDisplay::image($product->image, $product->category) }}" alt="{{ $product->name }}">
            </div>
        </div>
        <div class="col-md-6 text-break">
            <p class="eyebrow">{{ $product->category ?: 'Chưa phân loại' }} · #{{ $product->id }}</p>
            <h2 class="fw-bold">{{ $product->name }}</h2>
            <p class="product-price fs-3">{{ \App\Support\StoreDisplay::money($product->price) }}</p>
            <p class="preserve-lines">{{ $product->description ?: 'Chưa có mô tả' }}</p>
            <hr>
            <p class="fw-semibold">{{ $product->stock ? 'Còn '.$product->stock.' sản phẩm' : 'Hết hàng' }}</p>
            <div class="d-flex gap-2 flex-wrap">
                @if ($product->is_new)<span class="badge text-bg-light">Hàng mới</span>@endif
                @if ($product->is_featured)<span class="badge text-bg-light">Nổi bật</span>@endif
            </div>
            <div class="d-flex flex-wrap gap-2 mt-4">
                <a class="btn btn-primary" href="{{ route('admin.products.edit', $product->id) }}">Sửa sản phẩm</a>
                @if ($product->is_active)
                    <a class="btn btn-outline-primary" href="{{ route('products.show', $product->id) }}">Mở ở cửa hàng</a>
                @endif
                <form method="post" action="{{ route('admin.products.save', $product->id) }}" data-confirm="Xóa sản phẩm này?">
                    @csrf @method('DELETE')
                    <button class="btn btn-outline-danger">Xóa</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
