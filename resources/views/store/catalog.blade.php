@extends('layouts.store')
@section('title', 'Bộ sưu tập · '.$site['site_name'])

@section('content')
<header class="page-intro py-4 py-md-5">
    <div class="container">
        <h1 class="display-title">Bộ sưu tập</h1>
        <p class="mb-0">{{ $site['catalog_intro'] }}</p>
    </div>
</header>
<div class="container py-4">
    <form class="filter-box row g-3 align-items-end" action="{{ route('catalog') }}" method="get">
        <div class="col-md-6 col-lg-3">
            <label for="search" class="form-label">Tìm sản phẩm</label>
            <input id="search" class="form-control" name="search" value="{{ request('search') }}" maxlength="100" placeholder="Tên sản phẩm">
        </div>
        <div class="col-6 col-md-3 col-lg-2">
            <label for="category" class="form-label">Danh mục</label>
            <select id="category" name="category" class="form-select">
                <option value="">Tất cả</option>
                @foreach ($result['categories'] as $category)
                    <option value="{{ $category }}" @selected(request('category') === $category)>{{ $category }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-6 col-md-3 col-lg-2">
            <label for="sort" class="form-label">Sắp xếp</label>
            <select id="sort" name="sort" class="form-select">
                <option value="newest" @selected(request('sort', 'newest') === 'newest')>Mới nhất</option>
                <option value="price_asc" @selected(request('sort') === 'price_asc')>Giá thấp đến cao</option>
                <option value="price_desc" @selected(request('sort') === 'price_desc')>Giá cao đến thấp</option>
                <option value="name" @selected(request('sort') === 'name')>Tên A–Z</option>
            </select>
        </div>
        <div class="col-6 col-md-6 col-lg-2">
            <label class="form-label" for="min_price">Giá từ (₫)</label>
            <input type="number" name="min_price" id="min_price" class="form-control" min="0" max="999999999999"
                   placeholder="0" value="{{ old('min_price', request('min_price')) }}">
        </div>
        <div class="col-6 col-md-6 col-lg-3">
            <label class="form-label" for="max_price">Giá đến (₫)</label>
            <input type="number" name="max_price" id="max_price" class="form-control" min="0" max="999999999999"
                   placeholder="Không giới hạn" value="{{ old('max_price', request('max_price')) }}">
        </div>
        <div class="col-12 d-flex align-items-center gap-3 flex-wrap">
            <div class="form-check">
                <input id="filter-stock" class="form-check-input" type="checkbox"
                       name="stock" value="1" @checked(request('stock') === '1')>
                <label for="filter-stock" class="form-check-label">Còn hàng</label>
            </div>
            <div class="form-check">
                <input id="filter-new" class="form-check-input" type="checkbox"
                       name="new" value="1" @checked(request('new') === '1')>
                <label for="filter-new" class="form-check-label">Hàng mới</label>
            </div>
            <div class="form-check">
                <input id="filter-featured" class="form-check-input" type="checkbox"
                       name="featured" value="1" @checked(request('featured') === '1')>
                <label for="filter-featured" class="form-check-label">Nổi bật</label>
            </div>
            <button class="btn btn-primary ms-md-auto">Áp dụng</button>
            <a href="{{ route('catalog') }}">Đặt lại</a>
        </div>
    </form>

    <p class="text-body-secondary mt-4">{{ $result['total'] }} sản phẩm</p>
    @if ($result['items']->isEmpty())
        <div class="empty-state">Chưa tìm thấy sản phẩm phù hợp.</div>
    @else
        <div class="row row-cols-2 row-cols-lg-3 g-3 g-md-4">
            @foreach ($result['items'] as $product)
                <div class="col">
                    @include('partials.product-card', ['product' => $product])
                </div>
            @endforeach
        </div>
    @endif
    @include('partials.pagination')
</div>
@endsection
