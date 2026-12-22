@extends('layouts.store')
@section('title', $page->title.' · '.$site['site_name'])

@section('content')
@if ($page->slug === 'about')
    <header class="container pt-4">
        <div class="row g-0 hero rounded-4 overflow-hidden">
            <div class="col-lg-6 hero-copy">
                <p class="eyebrow">{{ $site['about_eyebrow'] }}</p>
                <h1 class="display-title preserve-lines">{{ $site['about_headline'] }}</h1>
                <p class="lead mb-0">{{ $site['about_intro'] }}</p>
            </div>
            <div class="col-lg-6">
                <img class="hero-photo" src="{{ \App\Support\StoreDisplay::image($site['about_image']) }}" alt="">
            </div>
        </div>
    </header>
@else
    <header class="page-intro py-4 py-md-5"><div class="container"><h1 class="display-title mb-0">{{ $page->title }}</h1></div></header>
@endif
<div class="container py-4">
    <article class="reading-width">
        @if ($page->slug === 'about')
            <p class="eyebrow mt-3">{{ $site['about_story_label'] }}</p>
            <h2 class="section-title">{{ $site['about_story_title'] }}</h2>
        @endif
        <div class="preserve-lines article-copy">{{ $page->body }}</div>
    </article>

    @if ($page->slug === 'about')
        <section class="section-block">
            <h2 class="section-title mb-3">{{ $site['about_values_title'] }}</h2>
            <div class="row g-3">
                @for ($index = 1; $index <= 3; $index++)
                    <div class="col-md-4">
                        <div class="content-panel h-100">
                            <h3 class="h5">{{ $site['about_value_'.$index.'_title'] }}</h3>
                            <p class="mb-0">{{ $site['about_value_'.$index.'_body'] }}</p>
                        </div>
                    </div>
                @endfor
            </div>
        </section>
        <section class="section-block page-intro rounded-4 p-4 p-md-5">
            <h2 class="section-title">{{ $site['about_cta_title'] }}</h2>
            <p>{{ $site['about_cta_body'] }}</p>
            <a href="{{ route('catalog') }}" class="btn btn-primary">{{ $site['about_cta_button'] }}</a>
            <a href="{{ route('contact') }}" class="btn btn-outline-primary">{{ $site['about_contact_button'] }}</a>
        </section>
    @endif
</div>
@endsection
