@extends('layouts.admin')
@php
    if ($product) {
        $pageTitle = 'Sửa sản phẩm';
        $formAction = route('admin.products.save', $product->id);
    } else {
        $pageTitle = 'Thêm sản phẩm';
        $formAction = route('admin.products');
    }
@endphp

@section('title', $pageTitle.' · ValiStore')

@section('content')
<a href="{{ route('admin.products') }}">‹ Danh sách sản phẩm</a>
<h1 class="section-title my-3">{{ $pageTitle }}</h1>
<form id="product-editor" class="content-panel reading-width" method="post" enctype="multipart/form-data"
    action="{{ $formAction }}">
    @csrf
    @if ($product)
        @method('PUT')
        {{-- Lưu số lượng lúc mở trang để phát hiện thay đổi trong lúc sửa. --}}
        <input type="hidden" name="original_stock" value="{{ $product->stock }}">
    @endif
    @include('partials.field', [
        'name' => 'name',
        'label' => 'Tên sản phẩm',
        'value' => $product?->name,
        'required' => true,
        'max' => 200,
    ])
    <div class="mb-3">
        <div class="d-flex justify-content-between align-items-baseline mb-2">
            <label class="form-label mb-0" for="category">Danh mục</label>
            <button class="btn btn-link btn-sm p-0" type="button" data-bs-toggle="modal"
                    data-bs-target="#add-category">+ Thêm danh mục</button>
        </div>
        <select id="category" name="category" class="form-select" required>
            <option value="">Chọn danh mục</option>
            @foreach ($categories as $category)
                <option value="{{ $category }}" @selected(old('category', $product?->category) === $category)>
                    {{ $category }}
                </option>
            @endforeach
        </select>
    </div>
    @include('partials.field', [
        'name' => 'description',
        'label' => 'Mô tả',
        'type' => 'textarea',
        'value' => $product?->description,
        'max' => 10000,
    ])
    <div class="row">
        @include('partials.field', [
            'name' => 'price',
            'label' => 'Giá bán (₫)',
            'type' => 'number',
            'value' => $product?->price,
            'required' => true,
            'min' => 1,
            'max' => 999999999999,
            'class' => 'col-sm-6 mb-3',
        ])
        @include('partials.field', [
            'name' => 'stock',
            'label' => 'Tồn kho',
            'type' => 'number',
            'value' => $product?->stock ?? 0,
            'required' => true,
            'min' => 0,
            'max' => 1000000,
            'class' => 'col-sm-6 mb-3',
        ])
    </div>
    <div class="d-flex gap-3 align-items-center mb-3 p-3 rounded-3 product-upload">
        <img class="admin-preview" id="upload-preview"
             src="{{ \App\Support\StoreDisplay::image($product?->image, $product?->category) }}" alt="Ảnh xem trước">
        <div class="overflow-hidden">
            <strong id="upload-label" class="d-block text-break">{{ $product?->image ? 'Ảnh hiện tại' : 'Ảnh minh họa mặc định' }}</strong>
            <small class="text-body-secondary">Chọn ảnh bên dưới để xem trước khi lưu.</small>
            <button type="button" id="reset-upload" class="btn btn-sm btn-link px-0" hidden>Bỏ ảnh vừa chọn</button>
        </div>
    </div>
    @include('partials.field', [
        'name' => 'image',
        'label' => 'Ảnh JPG, PNG hoặc WebP (tối đa 5 MB)',
        'type' => 'file',
        'accept' => 'image/jpeg,image/png,image/webp',
    ])

    {{-- Khi bỏ chọn, trình duyệt chỉ gửi giá trị 0 của ô ẩn. --}}
    <div class="form-check mb-2">
        <input type="hidden" name="is_active" value="0">
        <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1"
               @checked(old('is_active', $product?->is_active ?? true))>
        <label class="form-check-label" for="is_active">Hiển thị trong cửa hàng</label>
    </div>
    <div class="form-check mb-2">
        <input type="hidden" name="is_new" value="0">
        <input class="form-check-input" type="checkbox" id="is_new" name="is_new" value="1"
               @checked(old('is_new', $product?->is_new ?? true))>
        <label class="form-check-label" for="is_new">Sản phẩm mới</label>
    </div>
    <div class="form-check mb-2">
        <input type="hidden" name="is_featured" value="0">
        <input class="form-check-input" type="checkbox" id="is_featured" name="is_featured" value="1"
               @checked(old('is_featured', $product?->is_featured ?? false))>
        <label class="form-check-label" for="is_featured">Sản phẩm nổi bật</label>
    </div>

    <div class="d-flex gap-2 mt-4">
        <button class="btn btn-primary">Lưu sản phẩm</button>
        <button type="button" class="btn btn-outline-primary" id="show-draft" data-bs-toggle="modal" data-bs-target="#draft-preview">Xem trước</button>
    </div>
</form>
<div class="modal fade" id="add-category" tabindex="-1" aria-labelledby="category-heading" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content" id="quick-category" action="{{ route('api.categories.store') }}" method="post">
            @csrf
            <div class="modal-header">
                <h2 class="modal-title h5" id="category-heading">Thêm danh mục</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button>
            </div>
            <div class="modal-body">
                <label class="form-label" for="category-name">Tên danh mục</label>
                <input class="form-control" name="name" id="category-name" maxlength="100" required>
                <div id="category-error" class="text-danger small mt-1" role="alert"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Hủy</button>
                <button type="submit" class="btn btn-primary">Thêm và chọn</button>
            </div>
        </form>
    </div>
</div>
<div class="modal fade" id="draft-preview" tabindex="-1" aria-labelledby="draft-name" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <span class="fw-bold">Xem trước sản phẩm · Chưa lưu</span>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row align-items-center g-4">
                    <div class="col-md-5"><img id="draft-image" class="w-100 draft-image" alt="Hình sản phẩm"></div>
                    <div class="col-md-7 text-break">
                        <p class="eyebrow" id="draft-category"></p>
                        <h2 class="h3" id="draft-name"></h2>
                        <strong class="product-price fs-4" id="draft-price"></strong>
                        <p class="preserve-lines mt-3" id="draft-description"></p>
                        <p class="small mb-0" id="draft-status"></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
