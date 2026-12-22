@extends('layouts.store')
@section('title', 'Liên hệ · '.$site['site_name'])

@section('content')
<header class="page-intro py-4 py-md-5">
    <div class="container">
        <h1 class="display-title">{{ $site['contact_title'] }}</h1>
        <p class="mb-0">{{ $site['contact_intro'] }}</p>
    </div>
</header>
<div class="container py-4">
    <div class="row gy-4">
        <div class="col-lg-7">
            <form class="content-panel" method="post" action="{{ route('contact') }}">
                @csrf
                <h2 class="h4 mb-3">Gửi lời nhắn</h2>
                @include('partials.field', ['name' => 'fullname', 'label' => 'Họ tên', 'value' => auth()->user()?->fullname, 'required' => true, 'max' => 100])
                @include('partials.field', ['name' => 'email', 'label' => 'Email', 'type' => 'email', 'value' => auth()->user()?->email, 'required' => true, 'max' => 150])
                @include('partials.field', ['name' => 'subject', 'label' => 'Tiêu đề', 'required' => true, 'max' => 200])
                @include('partials.field', ['name' => 'message', 'label' => 'Lời nhắn', 'type' => 'textarea', 'rows' => 5, 'required' => true, 'max' => 5000])
                <button class="btn btn-primary">Gửi lời nhắn</button>
            </form>
        </div>
        <div class="col-lg-5">
            <div class="page-intro rounded-3 p-4">
                <h2 class="h4 mb-3">Thông tin cửa hàng</h2>
                <dl class="mb-0">
                    @foreach (['phone' => 'Điện thoại', 'email' => 'Email', 'address' => 'Địa chỉ', 'hours' => 'Giờ làm việc'] as $key => $label)
                        @if ($site[$key])<dt>{{ $label }}</dt><dd>{{ $site[$key] }}</dd>@endif
                    @endforeach
                </dl>
            </div>
        </div>
    </div>
</div>
@endsection
