@extends('layouts.store')
@section('title', 'Câu hỏi thường gặp · '.$site['site_name'])

@section('content')
<header class="page-intro py-4 py-md-5">
    <div class="container">
        <h1 class="display-title">{{ $site['faq_title'] }}</h1>
        <p class="mb-0">{{ $site['faq_intro'] }}</p>
    </div>
</header>
<div class="container py-4">
    <div class="accordion reading-width" id="questions">
        @forelse ($faqs as $faq)
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#answer-{{ $faq->id }}" aria-controls="answer-{{ $faq->id }}" aria-expanded="false">{{ $faq->question }}</button>
                </h2>
                <div id="answer-{{ $faq->id }}" class="accordion-collapse collapse">
                    <div class="accordion-body preserve-lines">{{ $faq->answer }}</div>
                </div>
            </div>
        @empty
            <p>Chưa có câu hỏi thường gặp.</p>
        @endforelse
    </div>
</div>
@endsection
