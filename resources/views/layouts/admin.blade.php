@extends('layouts.base')

@section('body')
<header class="admin-header">
    <div class="container-xl py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <a class="footer-brand h5 mb-0" href="{{ route('admin.dashboard') }}">ValiStore quản trị</a>
        <div class="d-flex flex-wrap align-items-center gap-3">
            <a class="link-light" href="{{ route('home') }}">Xem cửa hàng</a>
            <form method="post" action="{{ route('logout') }}">
                @csrf
                <button class="btn btn-outline-light btn-sm">Đăng xuất</button>
            </form>
        </div>
    </div>
</header>
<div class="container-xl py-4">
    <div class="row gy-4">
        <aside class="col-lg-3 col-xl-2">
            <nav class="list-group admin-nav" aria-label="Menu quản trị">
                @php
                    $mainMenu = [
                        'admin.dashboard' => 'Tổng quan',
                        'admin.categories' => 'Danh mục',
                        'admin.products' => 'Sản phẩm',
                        'admin.orders' => 'Đơn hàng',
                        'admin.customers' => 'Khách hàng',
                        'admin.messages' => 'Lời nhắn và email',
                        'admin.settings' => 'Thiết lập',
                    ];
                    $contentMenu = [
                        'banners' => 'Banner',
                        'pages' => 'Trang thông tin',
                        'faqs' => 'Câu hỏi thường gặp',
                    ];
                @endphp

                @foreach ($mainMenu as $routeName => $label)
                    <a href="{{ route($routeName) }}"
                       @class([
                           'list-group-item list-group-item-action',
                           'active' => request()->routeIs($routeName, $routeName.'.*'),
                       ])>
                        {{ $label }}
                    </a>
                @endforeach

                @foreach ($contentMenu as $resourceName => $label)
                    <a href="{{ route('admin.content', $resourceName) }}"
                       @class([
                           'list-group-item list-group-item-action',
                           'active' => request()->route('resource') === $resourceName,
                       ])>
                        {{ $label }}
                    </a>
                @endforeach
            </nav>
        </aside>
        <main id="main" class="col-lg-9 col-xl-10">
            @include('partials.feedback')
            @yield('content')
        </main>
    </div>
</div>
@endsection
