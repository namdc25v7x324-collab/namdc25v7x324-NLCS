@extends('layouts.admin')
@section('title', 'Khách hàng · ValiStore')

@section('content')
<h1 class="section-title mb-4">Khách hàng</h1>
<form class="d-flex gap-2 mb-3" method="get" action="{{ route('admin.customers') }}">
    <label for="search" class="visually-hidden">Tìm khách hàng</label>
    <input class="form-control" id="search" name="search" value="{{ request('search') }}" maxlength="100" placeholder="Tìm theo họ tên hoặc tên đăng nhập">
    <button class="btn btn-outline-primary text-nowrap">Tìm kiếm</button>
</form>
<div class="content-panel table-responsive">
    <table class="table admin-table align-middle mb-0">
        <thead><tr><th scope="col">Tài khoản</th><th scope="col">Họ tên</th><th scope="col">Liên hệ</th><th scope="col">Địa chỉ</th><th scope="col">Số đơn</th></tr></thead>
        <tbody>
            @forelse ($result['items'] as $customer)
                <tr>
                    <td>{{ $customer->username }}</td>
                    <td>{{ $customer->fullname }}</td>
                    <td>{{ $customer->email ?: '—' }}<br>{{ $customer->phone ?: '—' }}</td>
                    <td>{{ $customer->address ?: '—' }}</td>
                    <td>{{ $customer->orders_count }}</td>
                </tr>
            @empty
                <tr><td colspan="5">Chưa có khách hàng phù hợp.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@include('partials.pagination')
@endsection
