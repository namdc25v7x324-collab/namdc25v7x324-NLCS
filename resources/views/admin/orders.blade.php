@extends('layouts.admin')
@section('title', 'Đơn hàng · ValiStore')

@section('content')
<h1 class="section-title mb-4">Đơn hàng</h1>
<form class="row g-2 mb-3" method="get" action="{{ route('admin.orders') }}">
    <div class="col-sm-5">
        <label class="visually-hidden" for="search">Tên hoặc điện thoại</label>
        <input class="form-control" id="search" name="search" value="{{ request('search') }}" maxlength="100" placeholder="Tên hoặc điện thoại">
    </div>
    <div class="col-sm-4">
        <label class="visually-hidden" for="status">Trạng thái</label>
        <select class="form-select" id="status" name="status">
            <option value="">Tất cả trạng thái</option>
            @foreach (\App\Support\StoreDisplay::ORDER_STATUS as $code => $label)
                <option value="{{ $code }}" @selected(request('status') === $code)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-auto"><button class="btn btn-primary">Lọc đơn</button></div>
</form>
<div class="content-panel">@include('admin.order-table', ['orders' => $result['items']])</div>
@include('partials.pagination')
@endsection
