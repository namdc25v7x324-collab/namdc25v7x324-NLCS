@extends('layouts.admin')
@section('title', 'Thiết lập · ValiStore')

@section('content')
@php
    $groups = [
        'Cửa hàng và liên hệ' => [
            'site_name' => 'Tên cửa hàng', 'announcement' => 'Thông báo đầu trang', 'tagline' => 'Dòng giới thiệu',
            'phone' => 'Điện thoại', 'email' => 'Email', 'address' => 'Địa chỉ', 'hours' => 'Giờ làm việc',
            'footer_description' => 'Mô tả cuối trang',
        ],
        'Trang chủ và bộ sưu tập' => [
            'collections_title' => 'Tiêu đề danh mục', 'new_title' => 'Tiêu đề hàng mới', 'new_subtitle' => 'Mô tả hàng mới',
            'featured_title' => 'Tiêu đề hàng nổi bật', 'catalog_intro' => 'Giới thiệu bộ sưu tập', 'per_page' => 'Số sản phẩm mỗi trang',
            'service_stock' => 'Thông tin tồn kho', 'service_shipping' => 'Thông tin giao hàng', 'service_support' => 'Thông tin hỗ trợ',
            'cta_eyebrow' => 'Dòng dẫn cuối trang chủ', 'cta_title' => 'Tiêu đề cuối trang chủ', 'cta_body' => 'Nội dung cuối trang chủ',
            'cta_button' => 'Tên nút cuối trang chủ', 'cta_url' => 'Liên kết nút cuối trang chủ',
        ],
        'FAQ và nhận tin' => [
            'faq_title' => 'Tiêu đề FAQ', 'faq_intro' => 'Mô tả FAQ',
            'contact_title' => 'Tiêu đề trang liên hệ', 'contact_intro' => 'Mô tả trang liên hệ',
            'newsletter_title' => 'Tiêu đề nhận tin', 'newsletter_body' => 'Mô tả nhận tin',
        ],
        'Trang giới thiệu' => [
            'about_eyebrow' => 'Dòng dẫn đầu trang', 'about_headline' => 'Tiêu đề đầu trang', 'about_intro' => 'Phần mở đầu',
            'about_story_label' => 'Dòng dẫn câu chuyện', 'about_story_title' => 'Tiêu đề câu chuyện',
            'about_values_title' => 'Tiêu đề phần giá trị',
            'about_value_1_title' => 'Tiêu đề giá trị 1', 'about_value_1_body' => 'Nội dung giá trị 1',
            'about_value_2_title' => 'Tiêu đề giá trị 2', 'about_value_2_body' => 'Nội dung giá trị 2',
            'about_value_3_title' => 'Tiêu đề giá trị 3', 'about_value_3_body' => 'Nội dung giá trị 3',
            'about_cta_title' => 'Tiêu đề phần cuối', 'about_cta_body' => 'Nội dung phần cuối',
            'about_cta_button' => 'Tên nút bộ sưu tập', 'about_contact_button' => 'Tên nút liên hệ',
        ],
    ];

    $longTextFields = [
        'footer_description', 'catalog_intro', 'newsletter_body',
        'about_intro', 'about_headline', 'about_story_title',
        'about_cta_title', 'about_cta_body', 'about_value_1_body',
        'about_value_2_body', 'about_value_3_body', 'cta_title', 'cta_body',
    ];
@endphp

<h1 class="section-title mb-4">Thiết lập cửa hàng</h1>
<form method="post" action="{{ route('admin.settings') }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    @foreach ($groups as $title => $fields)
        <fieldset class="content-panel mb-3">
            <legend class="h5 float-none w-auto px-2">{{ $title }}</legend>
            <div class="row">
                @foreach ($fields as $name => $label)
                    @php
                        $fieldType = 'text';
                        $fieldMin = null;
                        $fieldMax = 4000;
                        $isRequired = $name === 'site_name';

                        if ($name === 'per_page') {
                            $fieldType = 'number';
                            $fieldMin = 2;
                            $fieldMax = 48;
                            $isRequired = true;
                        } elseif ($name === 'email') {
                            $fieldType = 'email';
                            $fieldMax = 150;
                        } elseif (in_array($name, $longTextFields, true)) {
                            $fieldType = 'textarea';
                        }
                    @endphp

                    @include('partials.field', [
                        'name' => $name,
                        'label' => $label,
                        'type' => $fieldType,
                        'class' => 'col-md-6 mb-3',
                        'value' => $settings[$name],
                        'required' => $isRequired,
                        'min' => $fieldMin,
                        'max' => $fieldMax,
                    ])
                @endforeach
            </div>
            @if ($title === 'Trang giới thiệu')
                @if ($settings['about_image'])
                    <p><img class="admin-preview" src="{{ \App\Support\StoreDisplay::image($settings['about_image']) }}" alt="Ảnh giới thiệu hiện tại"></p>
                @endif
                @include('partials.field', [
                    'name' => 'image',
                    'label' => 'Ảnh giới thiệu',
                    'type' => 'file',
                    'accept' => 'image/jpeg,image/png,image/webp',
                ])
            @endif
        </fieldset>
    @endforeach
    <button class="btn btn-primary">Lưu thiết lập</button>
</form>
@endsection
