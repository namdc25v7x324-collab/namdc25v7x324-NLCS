@extends('layouts.store')
@section('title', 'Lịch sử đơn hàng · '.$site['site_name'])

@section('content')
<div class="container py-4 py-md-5">
    <h1 class="display-title mb-4">Lịch sử đơn hàng</h1>
    @forelse ($result['items'] as $order)
        <article class="content-panel mb-3 reading-width">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                <h2 class="h5 mb-0">Đơn #{{ $order->id }}</h2>
                <span class="badge text-bg-light">{{ \App\Support\StoreDisplay::ORDER_STATUS[$order->status] ?? $order->status }}</span>
            </div>
            <p class="mt-2 text-body-secondary">{{ $order->created_at }}
                @if ($order->payment_status === 'failed') · Thanh toán thất bại @endif
            </p>
            @include('partials.order-lines', ['lines' => $order->lines])
            <p class="product-price mt-3 mb-0">Tổng {{ \App\Support\StoreDisplay::money($order->total) }}</p>
        </article>
    @empty
        <div class="empty-state">Bạn chưa có đơn hàng. <a href="{{ route('catalog') }}">Xem bộ sưu tập</a></div>
    @endforelse
    @include('partials.pagination')
</div>
@endsection
