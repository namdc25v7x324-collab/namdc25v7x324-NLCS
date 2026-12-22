@extends('layouts.admin')
@section('title', 'Tổng quan quản trị · ValiStore')

@section('content')
<h1 class="section-title mb-4">Tổng quan</h1>
<div class="row row-cols-2 row-cols-xl-4 g-3 mb-4">
    @foreach (['Sản phẩm' => $products, 'Đơn hàng' => $orders, 'Khách hàng' => $customers, 'Doanh thu đã giao' => \App\Support\StoreDisplay::money($revenue)] as $label => $value)
        <div class="col">
            <div class="content-panel h-100">
                <p class="text-body-secondary small mb-2">{{ $label }}</p>
                <strong class="fs-4">{{ $value }}</strong>
            </div>
        </div>
    @endforeach
</div>
@include('admin.category-sales')
<div class="content-panel">
    <h2 class="h5 mb-3">Đơn gần đây</h2>
    @include('admin.order-table', ['orders' => $recent])
</div>
@endsection
