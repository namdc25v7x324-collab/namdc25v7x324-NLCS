@extends('layouts.store')
@section('title', 'Đăng nhập · '.$site['site_name'])

@section('content')
<div class="container py-5">
    <div class="content-panel auth-panel">
        <h1 class="section-title mb-4">Đăng nhập</h1>
        @if (request()->has('product'))
            <p class="text-body-secondary">Đăng nhập để tiếp tục mua sản phẩm vừa chọn.</p>
        @endif
        <form method="post" action="{{ route('login') }}">
            @csrf
            @include('partials.field', ['name' => 'username', 'label' => 'Tên đăng nhập', 'autocomplete' => 'username', 'required' => true, 'max' => 50])
            @include('partials.field', ['name' => 'password', 'label' => 'Mật khẩu', 'type' => 'password', 'autocomplete' => 'current-password', 'required' => true])
            <button class="btn btn-primary w-100">Đăng nhập</button>
        </form>
        <p class="mt-3 mb-0">Chưa có tài khoản? <a href="{{ route('register') }}">Đăng ký</a></p>
    </div>
</div>
@endsection
