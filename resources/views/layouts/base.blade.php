<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'ValiStore')</title>
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/store.css') }}">
    <script src="{{ asset('vendor/bootstrap/bootstrap.bundle.min.js') }}" defer></script>
    <script src="{{ asset('js/store.js') }}" defer></script>
</head>
<body>
    <a class="visually-hidden-focusable position-absolute top-0 start-0 z-3 bg-white p-3" href="#main">Đến nội dung chính</a>
    @yield('body')
</body>
</html>
