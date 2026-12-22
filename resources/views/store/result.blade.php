@extends('layouts.store')
@section('title', 'Kết quả đặt hàng · '.$site['site_name'])

@section('content')
<div class="container py-5">
    <section class="content-panel reading-width mx-auto">
        @if ($order->payment_status === 'failed')
            <h1 class="section-title">Thanh toán giả lập thất bại</h1>
            <p>Đơn #{{ $order->id }} đã hủy. Bạn có thể đặt lại từ giỏ hàng.</p>
            <a class="btn btn-primary" href="{{ route('cart') }}">Quay lại giỏ</a>
        @else
            <h1 class="section-title">Đã nhận đơn hàng</h1>
            <p>Mã đơn <strong>#{{ $order->id }}</strong>. Cửa hàng sẽ liên hệ để xác nhận giao hàng.</p>
            <p class="product-price fs-5">{{ \App\Support\StoreDisplay::money($order->total) }}</p>
            <a class="btn btn-primary" href="{{ route('catalog') }}">Tiếp tục xem sản phẩm</a>
            @auth<a class="btn btn-outline-primary" href="{{ route('orders') }}">Lịch sử đơn hàng</a>@endauth
        @endif
    </section>
</div>
@endsection
