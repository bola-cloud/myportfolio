@php
    $canonicalBase = 'https://bolaeshaq.infinitsmart.com';
    $requestPath = '/' . ltrim(request()->path(), '/');
    $canonicalPath = $requestPath === '/' ? '' : $requestPath;
    $seoTitle = $seoTitle ?? 'Bola Naguib (Bola Ishak) — Senior Full-Stack & DevOps Engineer | Enterprise SaaS, FinTech & Cloud Architect';
    $seoDescription = $seoDescription ?? 'Portfolio of Bola Naguib (Bola Ishak) — Senior Full-Stack & DevOps Engineer & Technical Consultant with 5+ years of experience in Enterprise SaaS, FinTech, Microservices, Real-time IoT, Docker, and AWS Cloud Architecture.';
    $seoKeywords = $seoKeywords ?? 'Bola Naguib, Bola Ishak, Senior Full-Stack Engineer, DevOps Engineer, Technical Consultant, Laravel, Vue.js, Docker, AWS, MySQL Optimization, Redis, Microservices, FinTech, MEN TOO, Wasl-X, Clinova';
    $seoCanonical = $seoCanonical ?? ($canonicalBase . $canonicalPath);
    $seoImage = $seoImage ?? asset('projects/mentoo.jpg');
    $seoType = $seoType ?? 'website';
@endphp

<title>{{ $seoTitle }}</title>
<meta name="description" content="{{ $seoDescription }}">
<meta name="keywords" content="{{ $seoKeywords }}">
<link rel="canonical" href="{{ $seoCanonical }}">

<!-- Open Graph / Social Sharing -->
<meta property="og:title" content="{{ $seoTitle }}">
<meta property="og:description" content="{{ $seoDescription }}">
<meta property="og:url" content="{{ $seoCanonical }}">
<meta property="og:image" content="{{ $seoImage }}">
<meta property="og:type" content="{{ $seoType }}">
<meta property="og:site_name" content="Bola Naguib — Senior Full-Stack &amp; DevOps Engineer">

<!-- Twitter Cards -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $seoTitle }}">
<meta name="twitter:description" content="{{ $seoDescription }}">
<meta name="twitter:image" content="{{ $seoImage }}">
