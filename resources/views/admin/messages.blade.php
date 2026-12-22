@extends('layouts.admin')
@section('title', 'Lời nhắn và email · ValiStore')

@section('content')
<h1 class="section-title mb-4">Lời nhắn và email</h1>
<section class="mb-4">
    <h2 class="h5 mb-3">Lời nhắn từ khách</h2>
    @forelse ($messages['items'] as $message)
        <article class="content-panel mb-3">
            <div class="d-flex flex-wrap justify-content-between align-items-start gap-2">
                <h3 class="h6 mb-0">{{ $message->subject }}</h3>
                <span class="badge {{ $message->is_read ? 'text-bg-light' : 'text-bg-primary' }}">{{ $message->is_read ? 'Đã đọc' : 'Chưa đọc' }}</span>
            </div>
            <p class="small text-body-secondary mt-1">{{ $message->fullname }} · {{ $message->email }} · {{ $message->created_at }}</p>
            <p class="preserve-lines">{{ $message->message }}</p>
            <div class="d-flex flex-wrap gap-2">
                @if (!$message->is_read)
                    <form method="post" action="{{ route('admin.messages.update', $message->id) }}">
                        @csrf @method('PATCH')
                        <button class="btn btn-sm btn-outline-primary">Đánh dấu đã đọc</button>
                    </form>
                @endif
                <form method="post" action="{{ route('admin.messages.update', $message->id) }}" data-confirm="Xóa lời nhắn này?">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger">Xóa lời nhắn</button>
                </form>
            </div>
        </article>
    @empty
        <div class="empty-state">Chưa có lời nhắn.</div>
    @endforelse
    @include('partials.pagination', ['result' => $messages])
</section>
<section>
    <h2 class="h5 mb-3">Email nhận tin</h2>
    <div class="content-panel table-responsive">
        <table class="table admin-table align-middle mb-0">
            <thead><tr><th scope="col">Email</th><th scope="col">Ngày đăng ký</th><th scope="col">Thao tác</th></tr></thead>
            <tbody>
                @forelse ($subscribers['items'] as $subscriber)
                    <tr>
                        <td>{{ $subscriber->email }}</td><td>{{ $subscriber->created_at }}</td>
                        <td><form method="post" action="{{ route('admin.subscribers.delete', $subscriber->id) }}" data-confirm="Xóa email nhận tin này?">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Xóa email</button>
                        </form></td>
                    </tr>
                @empty
                    <tr><td colspan="3">Chưa có email đăng ký.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @include('partials.pagination', ['result' => $subscribers, 'pageKey' => 'subscriber_page'])
</section>
@endsection
