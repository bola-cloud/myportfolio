@extends('layouts.app')

@section('seo')
    @include('partials.seo', [
        'seoTitle' => 'Engineering Blog — Laravel, MySQL, DevOps & GCC FinTech | Bola Ishak Naguib',
        'seoDescription' => 'Technical articles on Laravel performance optimization, MySQL indexing, Thawani & OM Pay webhook idempotency, and scalable SaaS architecture.',
        'seoCanonical' => 'https://bolaeshaq.infinitsmart.com/blog',
        'seoType' => 'website',
    ])
@endsection

@section('content')
<main class="main">
    <div class="page-title dark-background">
        <div class="container position-relative">
            <span class="badge bg-primary px-3 py-2 text-uppercase fw-semibold mb-3" style="letter-spacing: 0.8px; font-size: 0.78rem;">
                Technical Writing &amp; Field Notes
            </span>
            <h1 class="display-6 fw-bold text-white mb-2">Engineering Blog</h1>
            <p class="text-white-50 fs-5 mb-3">Production notes on Laravel performance, MySQL tuning, GCC payment gateways, and distributed systems.</p>
            <nav class="breadcrumbs">
                <ol>
                    <li><a href="{{ url('/') }}">Home</a></li>
                    <li class="current">Blog</li>
                </ol>
            </nav>
        </div>
    </div>

    <section class="section py-5">
        <div class="container">
            <div class="row g-4">
                @foreach($posts as $slug => $post)
                <div class="col-md-6">
                    <article class="card h-100 border shadow-sm rounded-4 p-4 bg-white">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill fw-semibold">{{ $post['category'] }}</span>
                            <span class="text-muted small">{{ $post['published_at'] }} · {{ $post['reading_time'] }}</span>
                        </div>
                        <h2 class="h4 fw-bold text-dark mb-3">
                            <a href="{{ route('blog.show', $slug) }}" class="text-dark text-decoration-none">{{ $post['title'] }}</a>
                        </h2>
                        <p class="text-secondary flex-grow-1 mb-4">{{ $post['excerpt'] }}</p>
                        <div class="pt-3 border-top d-flex justify-content-between align-items-center">
                            <a href="{{ route('blog.show', $slug) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-semibold">
                                Read Article <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                            @if(!empty($post['related_service']))
                            <a href="{{ route('services.show', $post['related_service']) }}" class="small text-muted text-decoration-none">
                                Related Service <i class="bi bi-box-arrow-up-right ms-1"></i>
                            </a>
                            @endif
                        </div>
                    </article>
                </div>
                @endforeach
            </div>
        </div>
    </section>
</main>
@endsection
