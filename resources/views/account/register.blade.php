@extends('layouts.store')
@section('title', 'Đăng ký · '.$site['site_name'])

@section('content')
<div class="container py-5">
    <div class="content-panel auth-panel">
        <h1 class="section-title mb-4">Tạo tài khoản</h1>
        <form method="post" action="{{ route('register') }}">
            @csrf
            @include('partials.field', ['name' => 'fullname', 'label' => 'Họ tên', 'autocomplete' => 'name', 'required' => true, 'max' => 100])
            @include('partials.field', ['name' => 'username', 'label' => 'Tên đăng nhập', 'autocomplete' => 'username', 'required' => true, 'max' => 50])
            @include('partials.field', ['name' => 'email', 'label' => 'Email', 'type' => 'email', 'autocomplete' => 'email', 'max' => 100])
            @include('partials.field', ['name' => 'phone', 'label' => 'Điện thoại', 'type' => 'tel', 'autocomplete' => 'tel', 'max' => 20])
            @include('partials.field', ['name' => 'address', 'label' => 'Địa chỉ', 'type' => 'textarea', 'rows' => 2, 'max' => 1000])
            @include('partials.field', ['name' => 'password', 'label' => 'Mật khẩu (tối thiểu 8 ký tự)', 'type' => 'password', 'autocomplete' => 'new-password', 'required' => true])
            @include('partials.field', ['name' => 'confirm_password', 'label' => 'Nhập lại mật khẩu', 'type' => 'password', 'autocomplete' => 'new-password', 'required' => true])
            <button class="btn btn-primary w-100">Đăng ký</button>
        </form>
        <p class="mt-3 mb-0">Đã có tài khoản? <a href="{{ route('login') }}">Đăng nhập</a></p>
    </div>
</div>
@endsection
