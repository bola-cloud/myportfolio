@extends('layouts.app')

@section('seo')
    @include('partials.seo', [
        'seoTitle' => $post['meta_title'],
        'seoDescription' => $post['meta_description'],
        'seoCanonical' => 'https://bolaeshaq.infinitsmart.com/blog/' . $post['slug'],
        'seoType' => 'article',
    ])
@endsection

@push('schema')
@php
    $articleSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'TechArticle',
        'headline' => $post['title'],
        'description' => $post['meta_description'],
        'datePublished' => $post['published_at'],
        'author' => [
            '@type' => 'Person',
            'name' => 'Bola Ishak Naguib',
            'url' => 'https://bolaeshaq.infinitsmart.com',
        ],
        'url' => 'https://bolaeshaq.infinitsmart.com/blog/' . $post['slug'],
    ];
@endphp
<script type="application/ld+json">{!! json_encode($articleSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@section('content')
<main class="main">
    <div class="page-title dark-background">
        <div class="container position-relative">
            <span class="badge bg-primary px-3 py-2 text-uppercase fw-semibold mb-3" style="letter-spacing: 0.8px; font-size: 0.78rem;">
                {{ $post['category'] }}
            </span>
            <h1 class="display-6 fw-bold text-white mb-2">{{ $post['title'] }}</h1>
            <p class="text-white-50 small mb-3">By Bola Ishak Naguib · {{ $post['published_at'] }} · {{ $post['reading_time'] }}</p>
            <nav class="breadcrumbs">
                <ol>
                    <li><a href="{{ url('/') }}">Home</a></li>
                    <li><a href="{{ route('blog.index') }}">Blog</a></li>
                    <li class="current">{{ $post['title'] }}</li>
                </ol>
            </nav>
        </div>
    </div>

    <section class="section py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-9">
                    <article class="bg-white p-4 p-md-5 rounded-4 shadow-sm border blog-article-content">
                        {!! $post['html'] !!}
                    </article>

                    <div class="mt-4 p-4 rounded-4 bg-light border d-flex flex-wrap justify-content-between align-items-center gap-3">
                        <div>
                            <h3 class="h5 fw-bold text-dark mb-1">Need help implementing this in production?</h3>
                            <p class="small text-muted mb-0">Available for Senior Full-Time Roles &amp; B2B Technical Consultancy.</p>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="https://wa.me/971555873368" target="_blank" rel="noopener" class="btn btn-success btn-sm rounded-pill px-3 fw-semibold">
                                <i class="bi bi-whatsapp me-1"></i> WhatsApp (UAE)
                            </a>
                            <a href="{{ url('/#contact') }}" class="btn btn-primary btn-sm rounded-pill px-3 fw-semibold">
                                Contact Me
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
@endsection

@push('styles')
<style>
.blog-article-content h2 {
    font-size: 1.5rem;
    font-weight: 700;
    color: #0f172a;
    margin-top: 1.75rem;
    margin-bottom: 0.85rem;
}
.blog-article-content h3 {
    font-size: 1.2rem;
    font-weight: 700;
    color: #1e293b;
    margin-top: 1.5rem;
    margin-bottom: 0.75rem;
}
.blog-article-content p {
    color: #334155;
    line-height: 1.8;
    margin-bottom: 1rem;
}
.blog-article-content pre {
    background: #0f172a;
    color: #e2e8f0;
    padding: 1rem 1.25rem;
    border-radius: 0.75rem;
    overflow-x: auto;
    font-size: 0.875rem;
    margin: 1.25rem 0;
}
.blog-article-content code {
    color: #0ea5e9;
    font-size: 0.9em;
}
.blog-article-content pre code {
    color: inherit;
}
</style>
@endpush
