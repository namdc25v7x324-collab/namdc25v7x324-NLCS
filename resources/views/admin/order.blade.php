@extends('layouts.admin')
@section('title', 'Chi tiết đơn hàng · ValiStore')

@section('content')
<a href="{{ route('admin.orders') }}">‹ Danh sách đơn hàng</a>
<h1 class="section-title my-3">Đơn #{{ $order->id }}</h1>

<div class="row gy-3">
    <div class="col-lg-6">
        <section class="content-panel">
            <h2 class="h5">Giao hàng</h2>
            <dl class="row mb-0">
                <dt class="col-sm-5">Người nhận</dt><dd class="col-sm-7">{{ $order->fullname }}</dd>
                <dt class="col-sm-5">Tài khoản</dt><dd class="col-sm-7">{{ $order->username ?? 'Khách vãng lai' }}</dd>
                <dt class="col-sm-5">Điện thoại</dt><dd class="col-sm-7">{{ $order->phone }}</dd>
                <dt class="col-sm-5">Địa chỉ</dt><dd class="col-sm-7">{{ $order->address }}</dd>
                <dt class="col-sm-5">Ngày đặt</dt><dd class="col-sm-7">{{ $order->created_at }}</dd>
                <dt class="col-sm-5">Thanh toán</dt>
                <dd class="col-sm-7">
                    @if ($order->payment_status === 'success')
                        Thành công
                    @elseif ($order->payment_status === 'failed')
                        Thất bại
                    @else
                        Chưa ghi nhận
                    @endif
                </dd>
                @if ($order->note)
                    <dt class="col-sm-5">Ghi chú</dt>
                    <dd class="col-sm-7 preserve-lines">{{ $order->note }}</dd>
                @endif
            </dl>
        </section>
    </div>
    <div class="col-lg-6">
        <section class="content-panel">
            <h2 class="h5">Sản phẩm trong đơn</h2>
            @include('partials.order-lines', ['lines' => $order->lines])
            <p class="product-price mt-3">Tổng {{ \App\Support\StoreDisplay::money($order->total) }}</p>
            @if (count($statuses) > 1)
                <form method="post" action="{{ route('admin.orders.show', $order->id) }}">
                    @csrf
                    @method('PATCH')
                    <label class="form-label" for="status">Trạng thái đơn</label>
                    <div class="d-flex gap-2">
                        <select class="form-select" id="status" name="status">
                            @foreach ($statuses as $status)
                                <option value="{{ $status }}" @selected($order->status === $status)>{{ \App\Support\StoreDisplay::ORDER_STATUS[$status] }}</option>
                            @endforeach
                        </select>
                        <button class="btn btn-primary text-nowrap">Cập nhật</button>
                    </div>
                </form>
            @else
                <p class="mb-0">Trạng thái <strong>{{ \App\Support\StoreDisplay::ORDER_STATUS[$order->status] ?? $order->status }}</strong></p>
            @endif
        </section>
    </div>
</div>
@endsection
