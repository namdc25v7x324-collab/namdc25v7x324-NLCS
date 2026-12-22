@extends('layouts.store')
@section('title', 'Tài khoản · '.$site['site_name'])

@section('content')
<div class="container py-4 py-md-5">
    <h1 class="display-title mb-4">Tài khoản</h1>
    <form class="content-panel reading-width" method="post" action="{{ route('account') }}">
        @csrf @method('PATCH')
        <p>Tên đăng nhập <strong>{{ auth()->user()->username }}</strong></p>
        @include('partials.field', ['name' => 'fullname', 'label' => 'Họ tên', 'value' => auth()->user()->fullname, 'required' => true, 'max' => 100])
        @include('partials.field', ['name' => 'email', 'label' => 'Email', 'type' => 'email', 'value' => auth()->user()->email, 'max' => 100])
        @include('partials.field', ['name' => 'phone', 'label' => 'Điện thoại', 'type' => 'tel', 'value' => auth()->user()->phone, 'max' => 20])
        @include('partials.field', ['name' => 'address', 'label' => 'Địa chỉ', 'type' => 'textarea', 'value' => auth()->user()->address, 'max' => 1000])
        <details class="mb-3">
            <summary class="fw-semibold mb-3">Đổi mật khẩu</summary>
            @include('partials.field', ['name' => 'current_password', 'label' => 'Mật khẩu hiện tại', 'type' => 'password', 'autocomplete' => 'current-password'])
            @include('partials.field', ['name' => 'new_password', 'label' => 'Mật khẩu mới', 'type' => 'password', 'autocomplete' => 'new-password'])
            @include('partials.field', ['name' => 'confirm_password', 'label' => 'Xác nhận mật khẩu mới', 'type' => 'password', 'autocomplete' => 'new-password'])
        </details>
        <button class="btn btn-primary">Lưu thông tin</button>
        <a class="ms-2" href="{{ route('orders') }}">Lịch sử đơn hàng</a>
    </form>
</div>
@endsection
