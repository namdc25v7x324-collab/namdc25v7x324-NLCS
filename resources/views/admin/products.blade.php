@extends('layouts.admin')
@section('title', 'Sản phẩm · ValiStore')

@section('content')
<div class="d-flex justify-content-between align-items-center gap-3 flex-wrap mb-4">
    <h1 class="section-title mb-0">Sản phẩm</h1>
    <a class="btn btn-primary" href="{{ route('admin.products.new') }}">Thêm sản phẩm</a>
</div>
<form class="d-flex gap-2 flex-wrap mb-3" method="get" action="{{ route('admin.products') }}">
    <label for="search" class="visually-hidden">Tìm sản phẩm</label>
    <input class="form-control flex-fill w-auto" id="search" name="search" value="{{ request('search') }}" maxlength="100" placeholder="Tìm theo tên sản phẩm">
    <label for="category" class="visually-hidden">Lọc theo danh mục</label>
    <select id="category" name="category" class="form-select w-auto mw-100">
        <option value="">Tất cả danh mục</option>
        @foreach ($categories as $category)
            <option value="{{ $category }}" @selected(request('category') === $category)>{{ $category }}</option>
        @endforeach
    </select>
    <button class="btn btn-outline-primary text-nowrap">Tìm kiếm</button>
</form>
<div class="content-panel table-responsive">
    <table class="table admin-table align-middle mb-0">
        <thead><tr><th scope="col">Sản phẩm</th><th scope="col">Giá</th><th scope="col">Tồn</th><th scope="col">Hiển thị</th><th scope="col">Thao tác</th></tr></thead>
        <tbody>
            @forelse ($result['items'] as $product)
                <tr>
                    <td><div class="d-flex gap-2 align-items-center">
                        <img class="admin-thumb" src="{{ \App\Support\StoreDisplay::image($product->image, $product->category) }}" alt="" loading="lazy">
                        <div>{{ $product->name }}<small class="d-block text-body-secondary">{{ $product->category ?? 'Chưa phân loại' }}</small></div>
                    </div></td>
                    <td>{{ \App\Support\StoreDisplay::money($product->price) }}</td>
                    <td>{{ $product->stock }}</td>
                    <td>{{ $product->is_active ? 'Đang bán' : 'Đã ẩn' }}</td>
                    <td><div class="d-flex flex-wrap gap-2">
                        <a class="btn btn-sm btn-primary text-nowrap" href="{{ route('admin.products.preview', $product->id) }}">Xem trước</a>
                        <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.products.edit', $product->id) }}">Sửa</a>
                        <form method="post" action="{{ route('admin.products.save', $product->id) }}" data-confirm="Xóa sản phẩm này?">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger" aria-label="Xóa {{ $product->name }}">Xóa</button>
                        </form>
                    </div></td>
                </tr>
            @empty
                <tr><td colspan="5">Chưa tìm thấy sản phẩm.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@include('partials.pagination')
@endsection
