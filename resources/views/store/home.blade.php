@extends('layouts.store')

@section('title', $site['site_name'].' · '.$site['tagline'])

@section('content')
<div class="container pt-4">
    @if ($banners->isNotEmpty())
        <section id="travel-banner" class="carousel slide overflow-hidden rounded-4" aria-label="Bộ sưu tập ValiStore">
            <div class="carousel-inner">
                @foreach ($banners as $banner)
                    <div @class(['carousel-item', 'active' => $loop->first])>
                        <div class="row g-0 hero">
                            <div class="col-lg-6 hero-copy">
                                @if ($banner->eyebrow)
                                    <p class="eyebrow">{{ $banner->eyebrow }}</p>
                                @endif
                                @if ($loop->first)
                                    <h1 class="display-title preserve-lines">{{ $banner->title }}</h1>
                                @else
                                    <h2 class="display-title preserve-lines">{{ $banner->title }}</h2>
                                @endif
                                <p class="lead mb-4">{{ $banner->body }}</p>
                                @if ($banner->button_text)
                                    <a class="btn btn-light px-4 py-2" href="{{ \App\Support\StoreDisplay::link($banner->button_url) }}">{{ $banner->button_text }}</a>
                                @endif
                            </div>
                            <div class="col-lg-6">
                                <img class="hero-photo" src="{{ \App\Support\StoreDisplay::image($banner->image ?: 'assets/images/hero-travel.webp') }}" alt="">
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            @if ($banners->count() > 1)
                <div class="hero-controls d-flex gap-2">
                    <button class="btn btn-light btn-sm" type="button" data-bs-target="#travel-banner" data-bs-slide="prev">Trước</button>
                    <button class="btn btn-light btn-sm" type="button" data-bs-target="#travel-banner" data-bs-slide="next">Sau</button>
                </div>
            @endif
        </section>
    @else
        <section class="page-intro rounded-4 p-5">
            <h1 class="display-title">{{ $site['tagline'] }}</h1>
            <a class="btn btn-primary mt-3" href="{{ route('catalog') }}">Khám phá bộ sưu tập</a>
        </section>
    @endif

    <ul class="services list-unstyled row mx-0 gy-2 text-center py-3 mt-2 mb-4">
        @foreach (['service_stock', 'service_shipping', 'service_support'] as $service)
            @if ($site[$service])
                <li class="col-sm">{{ $site[$service] }}</li>
            @endif
        @endforeach
    </ul>

    @if ($categories->isNotEmpty())
        <section class="section-block">
            <h2 class="section-title">{{ $site['collections_title'] }}</h2>
            <div class="row g-3 mt-1">
                @foreach ($categories as $category)
                    <div class="col-6 col-md-3">
                        <a class="category-card" href="{{ route('catalog', ['category' => $category->category]) }}">
                            <img src="{{ \App\Support\StoreDisplay::image($category->image, $category->category) }}" alt="" loading="lazy">
                            <strong>{{ $category->category }}</strong>
                            <span>{{ $category->count }} sản phẩm</span>
                        </a>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    @if ($newProducts->isNotEmpty())
        <section class="section-block">
            <div class="d-flex flex-wrap align-items-end justify-content-between gap-2 mb-3">
                <div>
                    <h2 class="section-title mb-0">{{ $site['new_title'] }}</h2>
                    @if ($site['new_subtitle'])
                        <p class="text-body-secondary mt-2 mb-0">{{ $site['new_subtitle'] }}</p>
                    @endif
                </div>
                <a href="{{ route('catalog', ['new' => 1]) }}">Xem tất cả</a>
            </div>
            <div class="row row-cols-2 row-cols-lg-4 g-3">
                @foreach ($newProducts as $product)
                    <div class="col">
                        @include('partials.product-card', ['product' => $product])
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    @if ($featured->isNotEmpty())
        <section class="section-block">
            <div class="d-flex flex-wrap align-items-end justify-content-between gap-2 mb-3">
                <div>
                    <h2 class="section-title mb-0">{{ $site['featured_title'] }}</h2>
                </div>
                <a href="{{ route('catalog', ['featured' => 1]) }}">Xem tất cả</a>
            </div>
            <div class="row row-cols-2 row-cols-lg-4 g-3">
                @foreach ($featured as $product)
                    <div class="col">
                        @include('partials.product-card', ['product' => $product])
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    <section class="section-block page-intro rounded-4 p-4 p-md-5">
        <p class="eyebrow">{{ $site['cta_eyebrow'] }}</p>
        <h2 class="section-title preserve-lines">{{ str_replace('\n', "\n", $site['cta_title']) }}</h2>
        <p>{{ $site['cta_body'] }}</p>
        <a class="btn btn-primary" href="{{ \App\Support\StoreDisplay::link($site['cta_url']) }}">{{ $site['cta_button'] }}</a>
    </section>
</div>
@endsection
