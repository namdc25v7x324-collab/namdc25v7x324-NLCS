@extends('layouts.admin')
@section('title', 'Danh mục sản phẩm · ValiStore')

@section('content')
<div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4">
    <h1 class="section-title mb-0">Danh mục sản phẩm</h1>
    <a href="{{ route('admin.products.new') }}" class="btn btn-outline-primary">Thêm sản phẩm</a>
</div>
<div class="row g-4">
    <div class="col-xl-5">
        <form class="content-panel" method="post"
              action="{{ $editing ? route('admin.categories.update', $editing->id) : route('admin.categories.store') }}">
            @csrf
            @if ($editing)
                @method('PUT')
            @endif
            <h2 class="h5 mb-3">{{ $editing ? 'Sửa danh mục' : 'Thêm danh mục' }}</h2>
            @include('partials.field', [
                'name' => 'name',
                'label' => 'Tên danh mục',
                'value' => $editing?->name,
                'required' => true,
                'max' => 100,
            ])
            @if ($editing)
                <p class="small text-body-secondary">
                    Đổi tên sẽ cập nhật {{ $editing->product_count }} sản phẩm. Đơn hàng cũ vẫn giữ tên lúc bán.
                </p>
            @endif
            <div class="d-flex gap-2">
                <button class="btn btn-primary">{{ $editing ? 'Lưu thay đổi' : 'Thêm danh mục' }}</button>
                @if ($editing)
                    <a class="btn btn-outline-secondary" href="{{ route('admin.categories') }}">Hủy</a>
                @endif
            </div>
        </form>
    </div>
    <div class="col-xl-7">
        <div class="content-panel">
            <div class="table-responsive">
                <table class="table admin-table align-middle">
                    <thead>
                        <tr>
                            <th scope="col">Danh mục</th>
                            <th scope="col" class="text-center">Sản phẩm</th>
                            <th scope="col" class="text-end">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($categories as $category)
                            <tr @class(['table-active' => $editing?->id === $category->id])>
                                <th scope="row" class="text-wrap text-break">{{ $category->name }}</th>
                                <td class="text-center">
                                    @if ($category->product_count)
                                        <a href="{{ route('admin.products', ['category' => $category->name]) }}"
                                           aria-label="Xem sản phẩm thuộc {{ $category->name }}">{{ $category->product_count }}</a>
                                    @else
                                        0
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex justify-content-end gap-2">
                                        <a href="{{ route('admin.categories.edit', $category->id) }}"
                                           class="btn btn-sm btn-outline-primary">Sửa</a>
                                        <form method="post" action="{{ route('admin.categories.delete', $category->id) }}"
                                              data-confirm="Xóa danh mục “{{ $category->name }}”?">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-outline-danger"
                                                    @disabled($category->product_count > 0)>Xóa</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="text-body-secondary">Chưa có danh mục nào.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <p class="mb-0 small text-body-secondary">
                Chọn số sản phẩm để xem danh sách. Chỉ xóa được danh mục trống, kể cả khi sản phẩm đã ẩn.
            </p>
        </div>
    </div>
</div>
@endsection
