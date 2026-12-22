@extends('layouts.store')
@section('title', 'Đặt hàng · '.$site['site_name'])

@section('content')
<div class="container py-4 py-md-5">
    <h1 class="display-title mb-4">Đặt hàng</h1>
    <div class="row g-4">
        <div class="col-lg-7">
            <form class="content-panel" method="post" action="{{ route('checkout') }}">
                @csrf
                <input type="hidden" name="quote" value="{{ $quote }}">
                <h2 class="h5">Thông tin giao hàng</h2>

                {{-- old() điền lại nội dung vừa nhập nếu có lỗi. Lần đầu mở trang thì lấy từ hồ sơ. --}}
                <div class="mb-3">
                    <label class="form-label" for="fullname">Họ tên</label>
                    <input id="fullname" name="fullname" type="text" class="form-control"
                           value="{{ old('fullname', auth()->user()?->fullname) }}"
                           autocomplete="name" maxlength="100" required>
                </div>

                <div class="mb-3">
                    <label class="form-label" for="phone">Điện thoại</label>
                    <input id="phone" name="phone" type="tel" class="form-control"
                           value="{{ old('phone', auth()->user()?->phone) }}"
                           autocomplete="tel" maxlength="20" required>
                </div>

                <div class="mb-3">
                    <label class="form-label" for="address">Địa chỉ</label>
                    <textarea id="address" name="address" class="form-control"
                              rows="3" maxlength="1000" required>{{ old('address', auth()->user()?->address) }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label" for="note">Ghi chú</label>
                    <textarea id="note" name="note" class="form-control"
                              rows="2" maxlength="1000">{{ old('note') }}</textarea>
                </div>

                <p class="small text-body-secondary">Thanh toán giả lập. Nhập <strong>thất bại</strong> vào ghi chú để thử giao dịch thất bại.</p>
                <div class="d-flex align-items-center flex-wrap gap-3">
                    <button class="btn btn-primary">Xác nhận đặt hàng</button>
                    <a href="{{ route('cart') }}">Quay lại giỏ hàng</a>
                </div>
            </form>
        </div>
        <aside class="col-lg-5">
            <div class="content-panel">
                <h2 class="h5">Đơn hàng của bạn</h2>
                <ul class="list-group list-group-flush">
                    @foreach ($cart['items'] as $item)
                        <li class="list-group-item px-0 d-flex flex-wrap justify-content-between gap-2">
                            <span>{{ $item['name'] }} × {{ $item['quantity'] }}</span>
                            <span>{{ \App\Support\StoreDisplay::money($item['price'] * $item['quantity']) }}</span>
                        </li>
                    @endforeach
                </ul>
                <p class="product-price fs-5 mt-3 mb-0">Tổng {{ \App\Support\StoreDisplay::money($cart['total']) }}</p>
            </div>
        </aside>
    </div>
</div>
@endsection
