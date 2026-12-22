@extends('layouts.base')

@section('body')
@if ($site['announcement'])
    <p class="announcement text-center py-2 px-3 m-0 small">{{ $site['announcement'] }}</p>
@endif
<header class="site-header border-bottom">
    <nav class="navbar navbar-expand-lg container px-3" aria-label="Điều hướng chính">
        <a class="navbar-brand" href="{{ route('home') }}">{{ $site['site_name'] }}</a>
        <div class="ms-auto d-flex align-items-center gap-2 order-lg-3">
            <a class="btn btn-outline-primary btn-sm" href="{{ route('cart') }}">Giỏ hàng <span class="badge text-bg-primary">{{ $cartCount }}</span></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#store-nav" aria-controls="store-nav" aria-expanded="false" aria-label="Mở menu">
                <span class="navbar-toggler-icon"></span>
            </button>
        </div>
        <div class="collapse navbar-collapse order-lg-2" id="store-nav">
            <ul class="navbar-nav ms-lg-4 me-auto">
                <li class="nav-item"><a @class(['nav-link', 'active' => request()->routeIs('home')]) href="{{ route('home') }}">Trang chủ</a></li>
                <li class="nav-item"><a @class(['nav-link', 'active' => request()->routeIs('catalog', 'products.show')]) href="{{ route('catalog') }}">Bộ sưu tập</a></li>
                @if ($menuPages->contains('slug', 'about'))
                    <li class="nav-item"><a class="nav-link" href="{{ route('content.page', 'about') }}">Giới thiệu</a></li>
                @endif
                <li class="nav-item"><a class="nav-link" href="{{ route('faq') }}">FAQ</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('contact') }}">Liên hệ</a></li>
            </ul>
            <ul class="navbar-nav me-lg-3">
                @auth
                    <li class="nav-item dropdown">
                        <button class="nav-link dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">{{ auth()->user()->fullname }}</button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            @if (auth()->user()->role === 'admin')
                                <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}">Quản trị</a></li>
                            @endif
                            <li><a class="dropdown-item" href="{{ route('account') }}">Hồ sơ</a></li>
                            <li><a class="dropdown-item" href="{{ route('orders') }}">Lịch sử đơn hàng</a></li>
                            <li><form method="post" action="{{ route('logout') }}">@csrf<button class="dropdown-item">Đăng xuất</button></form></li>
                        </ul>
                    </li>
                @else
                    <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Đăng nhập</a></li>
                @endauth
            </ul>
        </div>
    </nav>
</header>

<main id="main">
    @if (session('notice') || $errors->any())
        <div class="container pt-3">@include('partials.feedback')</div>
    @endif
    @yield('content')
</main>

<footer class="site-footer mt-5">
    <div class="container py-5">
        <div class="row gy-4">
            <div class="col-md-4">
                <a class="footer-brand" href="{{ route('home') }}">{{ $site['site_name'] }}</a>
                <p class="mt-3">{{ $site['footer_description'] }}</p>
                @if ($site['phone'])<p class="mb-1">{{ $site['phone'] }}</p>@endif
                @if ($site['email'])<p class="mb-1">{{ $site['email'] }}</p>@endif
            </div>
            <div class="col-md-3">
                <h2 class="h6">Thông tin cửa hàng</h2>
                <ul class="list-unstyled mb-0">
                    @foreach ($menuPages as $menuPage)
                        <li class="mb-2"><a href="{{ route('content.page', $menuPage->slug) }}">{{ $menuPage->title }}</a></li>
                    @endforeach
                    <li class="mb-2"><a href="{{ route('contact') }}">Liên hệ</a></li>
                </ul>
            </div>
            <div class="col-md-5">
                <h2 class="h5">{{ $site['newsletter_title'] }}</h2>
                <p>{{ $site['newsletter_body'] }}</p>
                <form class="d-flex flex-wrap gap-2" method="post" action="{{ route('subscribe') }}">
                    @csrf
                    <label class="visually-hidden" for="newsletter-email">Email nhận tin</label>
                    <input class="form-control newsletter-input" id="newsletter-email" name="email" type="email" placeholder="Email của bạn" maxlength="150" required>
                    <button class="btn btn-light">Đăng ký nhận tin</button>
                </form>
            </div>
        </div>
    </div>
</footer>
@endsection
