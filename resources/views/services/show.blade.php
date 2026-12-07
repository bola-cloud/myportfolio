@extends('layouts.app')

@section('seo')
    @include('partials.seo', [
        'seoTitle' => $service['meta_title'],
        'seoDescription' => $service['meta_description'],
        'seoKeywords' => $service['keywords'],
        'seoCanonical' => 'https://bolaeshaq.infinitsmart.com/services/' . $service['slug'],
        'seoType' => 'website',
    ])
@endsection

@push('schema')
@php
    $serviceSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'Service',
        'name' => $service['h1'],
        'serviceType' => $service['service_type'],
        'description' => $service['meta_description'],
        'url' => 'https://bolaeshaq.infinitsmart.com/services/' . $service['slug'],
        'provider' => [
            '@type' => 'Person',
            'name' => 'Bola Ishak Naguib',
            'url' => 'https://bolaeshaq.infinitsmart.com',
        ],
        'areaServed' => ['Egypt', 'United Arab Emirates', 'Oman', 'GCC', 'Europe', 'Worldwide'],
    ];

    $faqSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => array_map(function ($faq) {
            return [
                '@type' => 'Question',
                'name' => $faq['question'],
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => $faq['answer'],
                ],
            ];
        }, $service['faqs']),
    ];
@endphp
<script type="application/ld+json">{!! json_encode([$serviceSchema, $faqSchema], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@section('content')
<main class="main">
    <!-- Page Title -->
    <div class="page-title dark-background">
        <div class="container position-relative">
            <span class="badge bg-primary px-3 py-2 text-uppercase fw-semibold mb-3" style="letter-spacing: 0.8px; font-size: 0.78rem;">
                {{ $service['badge'] }}
            </span>
            <h1 class="display-6 fw-bold text-white mb-2">{{ $service['h1'] }}</h1>
            <p class="text-white-50 fs-5 mb-3" style="max-width: 820px;">{{ $service['subtitle'] }}</p>
            <nav class="breadcrumbs">
                <ol>
                    <li><a href="{{ url('/') }}">Home</a></li>
                    <li><a href="{{ url('/#services') }}">Services</a></li>
                    <li class="current">{{ $service['service_type'] }}</li>
                </ol>
            </nav>
        </div>
    </div>

    <!-- Business Problem & Engineering Solution -->
    <section class="section">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-6">
                    <div class="p-4 p-md-5 bg-white rounded-4 shadow-sm border border-danger border-opacity-25 h-100">
                        <span class="badge bg-danger bg-opacity-10 text-danger px-3 py-2 rounded-pill fw-semibold mb-3">
                            <i class="bi bi-exclamation-triangle me-1"></i> Business Problem
                        </span>
                        <h2 class="h4 fw-bold text-dark mb-3">{{ $service['problem_title'] }}</h2>
                        <p class="text-secondary mb-4">{{ $service['problem_summary'] }}</p>
                        <ul class="list-unstyled mb-0">
                            @foreach($service['pain_points'] as $point)
                            <li class="d-flex align-items-start mb-2">
                                <i class="bi bi-x-circle-fill text-danger me-2 mt-1 flex-shrink-0"></i>
                                <span class="text-dark small">{{ $point }}</span>
                            </li>
                            @endforeach
                        </ul>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="p-4 p-md-5 bg-white rounded-4 shadow-sm border border-success border-opacity-25 h-100">
                        <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 rounded-pill fw-semibold mb-3">
                            <i class="bi bi-cpu me-1"></i> Engineering Solution
                        </span>
                        <h2 class="h4 fw-bold text-dark mb-3">{{ $service['solution_title'] }}</h2>
                        <p class="text-secondary mb-4">{{ $service['solution_summary'] }}</p>
                        <ul class="list-unstyled mb-0">
                            @foreach($service['deliverables'] as $deliverable)
                            <li class="d-flex align-items-start mb-2">
                                <i class="bi bi-check-circle-fill text-success me-2 mt-1 flex-shrink-0"></i>
                                <span class="text-dark small fw-medium">{{ $deliverable }}</span>
                            </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Arabic SEO & Regional Overview -->
    <section class="section light-background py-5">
        <div class="container">
            <div class="p-4 p-md-5 bg-white rounded-4 shadow-sm border" dir="rtl" lang="ar">
                <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill fw-semibold mb-3">
                    نظرة عامة باللغة العربية
                </span>
                <h2 class="h4 fw-bold text-dark mb-3">{{ $service['arabic_title'] }}</h2>
                <p class="text-secondary fs-6 mb-0" style="line-height: 1.9;">{{ $service['arabic_summary'] }}</p>
            </div>
        </div>
    </section>

    <!-- Relevant Proof / Case Studies -->
    @if(!empty($relatedProjects))
    <section class="section py-5">
        <div class="container">
            <div class="section-title mb-4">
                <h2>Production Proof &amp; Case Studies</h2>
                <p>Verified commercial architectures demonstrating this capability in live production environments.</p>
            </div>
            <div class="row g-4">
                @foreach($relatedProjects as $projSlug => $proj)
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 border shadow-sm rounded-4 overflow-hidden">
                        @if(!empty($proj['images'][0]))
                        <div style="height: 190px; background: #0c1017; overflow: hidden;">
                            <img src="{{ asset($proj['images'][0]) }}" alt="{{ $proj['title'] }}" loading="lazy" class="w-100 h-100 object-fit-cover">
                        </div>
                        @endif
                        <div class="card-body d-flex flex-column p-4">
                            <span class="badge bg-light text-primary border align-self-start mb-2">{{ $proj['category'] }}</span>
                            <h3 class="h6 fw-bold text-dark mb-2">{{ $proj['title'] }}</h3>
                            <p class="small text-secondary flex-grow-1 mb-3">{{ \Illuminate\Support\Str::limit($proj['short_summary'] ?? $proj['description'], 120) }}</p>
                            <a href="{{ route('portfolio.detail', $projSlug) }}" class="btn btn-sm btn-outline-primary rounded-pill align-self-start px-3 fw-semibold">
                                Read Case Study <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- FAQs (EN + AR) -->
    <section class="section light-background py-5">
        <div class="container">
            <div class="section-title mb-4">
                <h2>Frequently Asked Questions (EN &amp; AR)</h2>
                <p>Technical scope, timelines, and delivery guarantees.</p>
            </div>
            <div class="accordion" id="serviceFaqAccordion">
                @foreach($service['faqs'] as $idx => $faq)
                @php
                    $isArabic = preg_match('/\p{Arabic}/u', $faq['question']);
                @endphp
                <div class="accordion-item border rounded-3 mb-3 overflow-hidden shadow-sm">
                    <h3 class="accordion-header" id="faqHeading{{ $idx }}">
                        <button class="accordion-button {{ $idx > 0 ? 'collapsed' : '' }} fw-bold text-dark" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapse{{ $idx }}" aria-expanded="{{ $idx === 0 ? 'true' : 'false' }}" aria-controls="faqCollapse{{ $idx }}" @if($isArabic) dir="rtl" @endif>
                            {{ $faq['question'] }}
                        </button>
                    </h3>
                    <div id="faqCollapse{{ $idx }}" class="accordion-collapse collapse {{ $idx === 0 ? 'show' : '' }}" aria-labelledby="faqHeading{{ $idx }}" data-bs-parent="#serviceFaqAccordion">
                        <div class="accordion-body text-secondary" @if($isArabic) dir="rtl" lang="ar" @endif>
                            {{ $faq['answer'] }}
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Direct CTA -->
    <section class="section py-5">
        <div class="container">
            <div class="p-4 p-md-5 rounded-4 bg-dark text-white shadow-lg">
                <div class="row align-items-center g-4">
                    <div class="col-lg-8">
                        <h2 class="h3 fw-bold text-white mb-2">Ready to Solve This in Production?</h2>
                        <p class="text-white-50 mb-0">Reach out directly via WhatsApp (UAE or Egypt) or send your technical scope to schedule an architecture review.</p>
                    </div>
                    <div class="col-lg-4 d-flex flex-wrap gap-2 justify-content-lg-end">
                        <a href="https://wa.me/971555873368" target="_blank" rel="noopener" class="btn btn-success rounded-pill px-4 fw-semibold">
                            <i class="bi bi-whatsapp me-1"></i> WhatsApp (UAE)
                        </a>
                        <a href="https://wa.me/201555622169" target="_blank" rel="noopener" class="btn btn-outline-light rounded-pill px-4 fw-semibold">
                            <i class="bi bi-whatsapp me-1"></i> WhatsApp (EG)
                        </a>
                        <a href="{{ url('/#contact') }}" class="btn btn-primary rounded-pill px-4 fw-semibold">
                            <i class="bi bi-envelope me-1"></i> Contact Form
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
@endsection
