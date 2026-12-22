@extends('layouts.admin')
@section('title', $title.' · ValiStore')

@section('content')
<h1 class="section-title mb-4">{{ $title }}</h1>
<div class="row g-4">
    <div class="col-lg-6">
        <form class="content-panel" method="post" @if ($resource === 'banners') enctype="multipart/form-data" @endif
            action="{{ $item ? route('admin.'.$resource.'.update', $item->id) : route('admin.'.$resource.'.store') }}">
            @csrf
            @if ($item)
                @method('PUT')
            @endif
            <h2 class="h5 mb-3">{{ $item ? 'Chỉnh sửa nội dung' : 'Thêm nội dung' }}</h2>

            @if ($resource === 'banners')
                @include('partials.field', [
                    'name' => 'title',
                    'label' => 'Tiêu đề',
                    'type' => 'textarea',
                    'rows' => 2,
                    'value' => $item?->title,
                    'required' => true,
                    'max' => 255,
                ])
                @include('partials.field', ['name' => 'eyebrow', 'label' => 'Dòng dẫn', 'value' => $item?->eyebrow, 'max' => 150])
                @include('partials.field', ['name' => 'body', 'label' => 'Nội dung', 'type' => 'textarea', 'value' => $item?->body, 'max' => 5000])
                @include('partials.field', ['name' => 'button_text', 'label' => 'Tên nút', 'value' => $item?->button_text, 'max' => 100])
                @include('partials.field', ['name' => 'button_url', 'label' => 'Liên kết nút', 'value' => $item?->button_url, 'max' => 500])
                @if ($item?->image)
                    <p><img class="admin-preview" src="{{ \App\Support\StoreDisplay::image($item->image) }}" alt="Ảnh banner hiện tại"></p>
                @endif
                @include('partials.field', [
                    'name' => 'image',
                    'label' => 'Ảnh JPG, PNG hoặc WebP (tối đa 5 MB)',
                    'type' => 'file',
                    'accept' => 'image/jpeg,image/png,image/webp',
                ])
            @elseif ($resource === 'pages')
                @include('partials.field', ['name' => 'title', 'label' => 'Tiêu đề', 'value' => $item?->title, 'required' => true, 'max' => 200])
                @include('partials.field', [
                    'name' => 'slug',
                    'label' => 'Đường dẫn (ví dụ chinh-sach)',
                    'value' => $item?->slug,
                    'required' => true,
                    'max' => 100,
                ])
                @include('partials.field', [
                    'name' => 'body',
                    'label' => 'Nội dung',
                    'type' => 'textarea',
                    'rows' => 8,
                    'value' => $item?->body,
                    'required' => true,
                    'max' => 20000,
                ])
            @else
                @include('partials.field', ['name' => 'question', 'label' => 'Câu hỏi', 'value' => $item?->question, 'required' => true, 'max' => 255])
                @include('partials.field', [
                    'name' => 'answer',
                    'label' => 'Câu trả lời',
                    'type' => 'textarea',
                    'value' => $item?->answer,
                    'required' => true,
                    'max' => 5000,
                ])
            @endif

            @include('partials.field', [
                'name' => 'sort_order',
                'label' => 'Thứ tự',
                'type' => 'number',
                'min' => -1000000,
                'max' => 1000000,
                'value' => $item?->sort_order ?? 0,
            ])
            <div class="form-check mb-3">
                @if ($resource === 'pages')
                    <input type="hidden" name="is_published" value="0">
                    <input class="form-check-input" type="checkbox" id="visibility" name="is_published" value="1"
                           @checked(old('is_published', $item?->is_published ?? true))>
                @else
                    <input type="hidden" name="is_active" value="0">
                    <input class="form-check-input" type="checkbox" id="visibility" name="is_active" value="1"
                           @checked(old('is_active', $item?->is_active ?? true))>
                @endif
                <label class="form-check-label" for="visibility">Hiển thị trong cửa hàng</label>
            </div>
            <button class="btn btn-primary">Lưu nội dung</button>
            @if ($item)<a class="ms-2" href="{{ route('admin.content', $resource) }}">Quay lại thêm mới</a>@endif
        </form>
    </div>
    <div class="col-lg-6">
        <section class="content-panel">
            <h2 class="h5 mb-3">Nội dung hiện có</h2>
            <ul class="list-group list-group-flush">
                @forelse ($items as $entry)
                    <li class="list-group-item px-0 d-flex flex-wrap align-items-center justify-content-between gap-2">
                        @if ($resource === 'faqs')
                            <span>{{ $entry->question }}</span>
                        @else
                            <span>{{ $entry->title }}</span>
                        @endif
                        <div class="d-flex align-items-center gap-2">
                            <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.content', [$resource, $entry->id]) }}">Sửa</a>
                            <form method="post" action="{{ route('admin.'.$resource.'.delete', $entry->id) }}" data-confirm="Xóa nội dung này?">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Xóa</button>
                            </form>
                        </div>
                    </li>
                @empty
                    <li class="list-group-item px-0">Chưa có nội dung.</li>
                @endforelse
            </ul>
        </section>
    </div>
</div>
@endsection
