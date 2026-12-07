<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public static function allServices(): array
    {
        return [
            'laravel-optimization' => [
                'slug' => 'laravel-optimization',
                'badge' => 'Performance & Database Engineering',
                'service_type' => 'Laravel Performance Optimization & MySQL Tuning',
                'meta_title' => 'Laravel Performance Optimization, MySQL Tuning & Bug Fixing | Bola Ishak Naguib',
                'meta_description' => 'Cut Laravel & MySQL query latency by 30–55% in production. Senior Laravel performance optimization, N+1 elimination, Redis caching, and emergency bug fixing for GCC & global teams.',
                'keywords' => 'Laravel performance optimization, MySQL tuning, N+1 query fix, Redis caching Laravel, تسريع مواقع لارافيل, حل مشاكل بطء قواعد البيانات, صيانة وتعديل مواقع لارافيل',
                'h1' => 'Laravel Performance Optimization, MySQL Tuning & Production Bug Fixing',
                'subtitle' => 'Eliminate slow endpoints, N+1 query bottlenecks, database deadlocks, and memory leaks—without downtime or risky rewrites.',
                'problem_title' => 'The Business Problem: Slow Queries & Peak-Traffic Crashes',
                'problem_summary' => 'Growing Laravel applications often hit a performance wall once tables cross 100k+ rows or concurrent users spike. Unindexed joins, N+1 Eloquent loops, blocking queue jobs, and uncached blade views cause 504 timeouts, lost checkouts, and escalating AWS RDS bills.',
                'pain_points' => [
                    'Slow dashboard & checkout pages taking 2–8+ seconds under concurrent load.',
                    'CPU spikes and MySQL lock wait timeouts during flash sales or ERP syncs.',
                    'Recurring production 500 errors, memory exhaustion on exports, and fragile legacy code.',
                    'High cloud hosting costs compensating for unoptimized queries and missing Redis layers.',
                ],
                'solution_title' => 'The Engineering Solution: Surgical Profiling & Measurable Latency Cuts',
                'solution_summary' => 'I audit your production telemetry, slow query logs, and Laravel Telescope/Horizon traces to ship targeted, backwards-compatible optimizations with verifiable before/after benchmarks.',
                'deliverables' => [
                    'Composite MySQL/MariaDB indexing, EXPLAIN plan tuning, and N+1 query elimination.',
                    'Sub-150ms TTFB via Redis object caching, route/view caching, and atomic locks.',
                    'Memory-safe streaming exports, chunked batch processing, and Horizon queue tuning.',
                    'Root-cause debugging and automated regression tests for critical checkout & API flows.',
                ],
                'arabic_title' => 'خدمات تسريع مواقع لارافيل وحل مشاكل بطء قواعد البيانات (AR)',
                'arabic_summary' => 'هل يعاني موقعك أو متجرك المبني على لارافيل (Laravel) من بطء التحميل أو توقف السيرفر عند زيادة الزوار؟ أقدم خدمة متخصصة في تسريع مواقع لارافيل، حل مشاكل بطء قواعد البيانات MySQL، إزالة استعلامات N+1، وتفعيل الكاش عبر Redis مع صيانة وتعديل مواقع لارافيل وحل الأعطال البرمجية دون التأثير على بيئة الإنتاج.',
                'case_studies' => ['masqat', 'edu-lens', 'men-too'],
                'faqs' => [
                    [
                        'question' => 'How much latency reduction can we realistically expect?',
                        'answer' => 'In production engagements like Masqat App and Edu-Lens, targeted indexing, N+1 elimination, and Redis caching reduced database latency by 30% and overall page load times by up to 55% without upgrading server hardware.',
                    ],
                    [
                        'question' => 'Can you optimize a live production Laravel app without downtime?',
                        'answer' => 'Yes. Schema index additions, Redis caching layers, and query refactors are deployed using backwards-compatible migrations and zero-downtime release pipelines.',
                    ],
                    [
                        'question' => 'كم تستغرق عملية تسريع موقع لارافيل وحل مشاكل بطء قواعد البيانات؟',
                        'answer' => 'تبدأ العملية بفحص شامل لأداء السيرفر والاستعلامات خلال 24–48 ساعة، ويتم تنفيذ التحسينات الأساسية (الفهارس، Redis، ومعالجة N+1) خلال 3 إلى 7 أيام عمل حسب حجم المشروع.',
                    ],
                    [
                        'question' => 'هل تشمل الخدمة صيانة وتعديل مواقع لارافيل وإصلاح الأخطاء الطارئة؟',
                        'answer' => 'نعم، تشمل الخدمة صيانة وتعديل مواقع لارافيل، إصلاح أخطاء 500 وMemory Leaks، وتأمين نقاط النهاية (APIs) مع كتابة اختبارات لضمان عدم تكرار المشكلة.',
                    ],
                ],
            ],
            'gcc-payment-integration' => [
                'slug' => 'gcc-payment-integration',
                'badge' => 'FinTech & Payment Rails',
                'service_type' => 'GCC & MENA Payment Gateway Integration',
                'meta_title' => 'GCC & MENA Payment Gateway Integration: Thawani, OM Pay, InstaPay, Stripe | Bola Ishak Naguib',
                'meta_description' => 'Idempotent Laravel payment gateway integration for Oman (Thawani, OM Pay), Egypt (InstaPay), and global Stripe/escrow flows with webhook verification.',
                'keywords' => 'Thawani Laravel integration, OM Pay integration, InstaPay Laravel, Stripe Connect escrow, ربط بوابة دفع ثواني لارافيل, ربط إنستاباي, ربط OM Pay',
                'h1' => 'GCC & MENA Payment Gateway Integration: Thawani, OM Pay, InstaPay & Stripe',
                'subtitle' => 'Idempotent checkout sessions, cryptographically verified webhooks, multi-vendor escrow splitting, and zero-dispute ledger reconciliation.',
                'problem_title' => 'The Business Problem: Webhook Race Conditions & Reconciliation Gaps',
                'problem_summary' => 'Payment integrations fail silently when callbacks arrive twice, users close the browser mid-redirect, or webhook signatures are left unverified—leading to double-charged customers, unpaid fulfilled orders, and broken accounting ledgers.',
                'pain_points' => [
                    'Orders marked unpaid even though the customer was debited on Thawani or OM Pay.',
                    'Duplicate order creation or stock deduction from retried payment webhooks.',
                    'Manual reconciliation headaches across InstaPay transfers, COD, and card settlements.',
                    'Complex multi-vendor commission splits and escrow payout tracking.',
                ],
                'solution_title' => 'The Engineering Solution: Idempotent, Auditable Payment Pipelines',
                'solution_summary' => 'I build rock-solid payment adapters in Laravel using database transactions, Redis atomic locks, signed webhook verification, and automated reconciliation logs.',
                'deliverables' => [
                    'Oman Thawani & OM Pay checkout tokenization, status polling, and webhook verification.',
                    'Egypt InstaPay reference validation workflows alongside card and COD channels.',
                    'Idempotency keys & ACID ledger entries preventing duplicate charges or stock drift.',
                    'Automated multi-vendor commission splitting and settlement reporting.',
                ],
                'arabic_title' => 'ربط بوابات الدفع في الخليج ومصر: ثواني، OM Pay، وإنستاباي (AR)',
                'arabic_summary' => 'أقدم خدمة احترافية في ربط بوابة دفع ثواني لارافيل (Thawani)، ربط OM Pay في سلطنة عُمان، وربط إنستاباي (InstaPay) في مصر مع متاجر ومنصات Laravel، مع تأمين الـ Webhooks، منع تكرار العمليات (Idempotency)، وتسوية المدفوعات آلياً بدون أخطاء مالية.',
                'case_studies' => ['khairat-alanaam', 'hispeed', 'men-too', 'alsa7a'],
                'faqs' => [
                    [
                        'question' => 'How do you prevent duplicate order processing from payment webhooks?',
                        'answer' => 'Every webhook handler enforces signature verification, Redis atomic locking on the transaction reference, and idempotent state transitions inside a database transaction.',
                    ],
                    [
                        'question' => 'Do you support multi-vendor commission splitting and escrow payouts?',
                        'answer' => 'Yes. Both MEN TOO and Alsa7a run automated commission-splitting and escrow reconciliation engines built in Laravel.',
                    ],
                    [
                        'question' => 'هل يمكنك ربط بوابة دفع ثواني لارافيل أو ربط OM Pay لمتجر قائم؟',
                        'answer' => 'نعم، يتم ربط بوابة دفع ثواني لارافيل أو ربط OM Pay مع معالجة كاملة للـ Webhooks، التحقق من حالة الدفع، وتسجيل الفواتير آلياً داخل لوحة التحكم.',
                    ],
                    [
                        'question' => 'كيف يتم ربط إنستاباي (InstaPay) في المتاجر المصرية؟',
                        'answer' => 'يتم بناء مسار تحقق من المرجع المالي (Reference Validation) مع تتبع حالة التحويل وربطه بدورة حياة الطلب في Laravel لتقليل وقت التأكيد اليدوي.',
                    ],
                ],
            ],
            'erp-ecommerce-sync' => [
                'slug' => 'erp-ecommerce-sync',
                'badge' => 'Omnichannel & ERP Automation',
                'service_type' => 'ERP & E-Commerce Bi-Directional Sync',
                'meta_title' => 'ERP & E-Commerce Bi-Directional Sync & Automation | Bola Ishak Naguib',
                'meta_description' => 'Real-time bi-directional Smart ERP & e-commerce synchronization in Laravel. Eliminate stock discrepancies across 10,000+ SKUs without race conditions.',
                'keywords' => 'Smart ERP sync Laravel, ecommerce ERP integration, inventory synchronization, ربط متجر إلكتروني مع Smart ERP, مزامنة المخزون والأسعار',
                'h1' => 'ERP & E-Commerce Bi-Directional Sync & Inventory Automation',
                'subtitle' => 'Keep 10,000+ SKUs, tiered pricing, multi-warehouse stock, and sales invoices synchronized in real time between Laravel and Smart ERP.',
                'problem_title' => 'The Business Problem: Overselling, Stale Prices & Manual Data Entry',
                'problem_summary' => 'When your storefront and ERP operate in silos, staff waste hours updating spreadsheets while customers order out-of-stock items or outdated prices—causing cancellations and accounting mismatches.',
                'pain_points' => [
                    'Stock discrepancies between physical branches, POS terminals, and online stores.',
                    'Race conditions when ERP batch syncs overwrite live checkout stock deductions.',
                    'Manual invoice re-entry from e-commerce orders into Smart ERP.',
                    'Slow sync scripts timing out on catalogs exceeding 10,000 SKUs.',
                ],
                'solution_title' => 'The Engineering Solution: Queue-Driven, Race-Free Sync Pipelines',
                'solution_summary' => 'Proven in high-volume Oman quick-commerce (HiSpeed / Masqat App), I engineer resilient REST API & webhook sync engines backed by Redis queues, retry policies, and delta updates.',
                'deliverables' => [
                    'Bi-directional SKU, variant, barcode, and tiered price matrix synchronization.',
                    'Atomic stock reservation during checkout with instant ERP invoice push.',
                    'Delta-based background workers with dead-letter alerting and audit trails.',
                    'Real-time WebSocket triggers for in-store thermal receipt printing and dispatch.',
                ],
                'arabic_title' => 'ربط المتجر الإلكتروني مع Smart ERP ومزامنة المخزون والأسعار (AR)',
                'arabic_summary' => 'تخلص من تحديث الأسعار والكميات يدوياً. أقدم حلول ربط متجر إلكتروني مع Smart ERP وأنظمة المحاسبة عبر مزامنة المخزون والأسعار ثنائية الاتجاه في الوقت الفعلي، مما يقلل أخطاء الجرد بنسبة تصل إلى 95% عبر آلاف الأصناف.',
                'case_studies' => ['hispeed', 'masqat', 'modular-erp'],
                'faqs' => [
                    [
                        'question' => 'How do you avoid race conditions during concurrent online and in-store sales?',
                        'answer' => 'We combine Redis atomic locks with delta-based sync queues and ACID transaction boundaries so an ERP pull never overwrites an in-flight online checkout.',
                    ],
                    [
                        'question' => 'How many SKUs can the sync pipeline handle?',
                        'answer' => 'The Smart ERP integration built for HiSpeed/Masqat App reliably synchronizes 10,000+ SKUs and thousands of daily orders with 95% fewer stock discrepancies.',
                    ],
                    [
                        'question' => 'هل يدعم ربط متجر إلكتروني مع Smart ERP الفروع والمخازن المتعددة؟',
                        'answer' => 'نعم، يتم تصميم المزامنة لدعم تعدد المخازن والفروع، مع خصم الكميات وإصدار الفواتير آلياً بمجرد إتمام الطلب.',
                    ],
                    [
                        'question' => 'ماذا يحدث إذا توقف اتصال الـ API الخاص بالـ ERP مؤقتاً؟',
                        'answer' => 'تعمل المزامنة عبر طوابير خلفية (Redis Queues) مع إعادة المحاولة التلقائية وتسجيل أي تعارضات لمراجعتها دون ضياع أي فاتورة.',
                    ],
                ],
            ],
            'whatsapp-otp-automation' => [
                'slug' => 'whatsapp-otp-automation',
                'badge' => 'Messaging & Auth Microservices',
                'service_type' => 'Server-Side WhatsApp OTP & Business Automation',
                'meta_title' => 'Server-Side WhatsApp OTP & Business Automation | Bola Ishak Naguib',
                'meta_description' => 'Cut SMS verification costs by 85% with a dedicated server-side WhatsApp OTP microservice, order alerts, and automated WhatsApp Commerce catalog sync.',
                'keywords' => 'WhatsApp OTP Laravel, server-side WhatsApp API, WhatsApp catalog sync, تفعيل رسائل واتساب OTP بدون تكلفة, ربط واتساب لارافيل',
                'h1' => 'Server-Side WhatsApp OTP & Business Automation',
                'subtitle' => 'Replace expensive per-SMS OTP gateways with low-latency server-side WhatsApp authentication, live order notifications, and catalog mirroring.',
                'problem_title' => 'The Business Problem: Rising SMS Costs & Low Delivery Rates',
                'problem_summary' => 'International SMS OTP providers charge steep per-message fees and frequently suffer carrier filtering delays in MENA/GCC—hurting login conversion and inflating monthly burn.',
                'pain_points' => [
                    'High recurring SMS gateway bills for customer registration and 2FA.',
                    'Delayed or undelivered OTP codes causing abandoned signups and checkouts.',
                    'Manual customer support overhead for order status and delivery updates.',
                    'Out-of-sync product availability in WhatsApp Business catalogs.',
                ],
                'solution_title' => 'The Engineering Solution: Dedicated WhatsApp Microservice & Queues',
                'solution_summary' => 'I deploy a standalone, queue-backed WhatsApp messaging microservice integrated cleanly with Laravel via REST APIs—delivering sub-second OTPs, order tracking alerts, and automated catalog mirroring.',
                'deliverables' => [
                    'Standalone server-side WhatsApp OTP microservice with rate-limiting & expiry.',
                    'Event-driven Laravel notifications for order confirmation, dispatch, and invoices.',
                    'Automated WhatsApp Business catalog mirroring synced with live inventory.',
                    'Supervisor/PM2 process management with health checks and fallback hooks.',
                ],
                'arabic_title' => 'تفعيل رسائل واتساب OTP وربط واتساب لارافيل للأعمال (AR)',
                'arabic_summary' => 'وفر حتى 85% من تكاليف رسائل الـ SMS عبر تفعيل رسائل واتساب OTP بدون تكلفة لكل رسالة، وربط واتساب لارافيل لإرسال تنبيهات الطلبات والفواتير آلياً ومزامنة كتالوج المنتجات مع المخزون.',
                'case_studies' => ['wasl-x', 'hispeed', 'clinova'],
                'faqs' => [
                    [
                        'question' => 'How much can server-side WhatsApp OTP save compared to SMS?',
                        'answer' => 'On Wasl-X, moving to a standalone server-side WhatsApp OTP microservice cut authentication latency and third-party SMS costs by 85%.',
                    ],
                    [
                        'question' => 'Is the WhatsApp service decoupled from our main Laravel monolith?',
                        'answer' => 'Yes. It runs as an isolated microservice managed by PM2/Supervisor and communicates with Laravel over authenticated REST endpoints and Redis queues.',
                    ],
                    [
                        'question' => 'كيف يساعد ربط واتساب لارافيل في تفعيل رسائل واتساب OTP بدون تكلفة لكل رسالة؟',
                        'answer' => 'يتم تشغيل خدمة مستقلة على السيرفر لإرسال رموز التحقق (OTP) وتنبيهات الطلبات مباشرة عبر طوابير Laravel دون الحاجة لدفع تكلفة لكل رسالة SMS.',
                    ],
                    [
                        'question' => 'هل يمكن إرسال تنبيهات المواعيد والطلبات آلياً؟',
                        'answer' => 'نعم، كما في منصتي Clinova وHiSpeed، يتم ربط الأحداث داخل Laravel لإرسال تذكيرات المواعيد، حالات التوصيل، وتحديثات الكتالوج تلقائياً.',
                    ],
                ],
            ],
            'saas-mvp-development' => [
                'slug' => 'saas-mvp-development',
                'badge' => 'Enterprise SaaS & MVP Architecture',
                'service_type' => 'Custom B2B SaaS, Multi-Tenant POS & Enterprise MVP Development',
                'meta_title' => 'Custom B2B SaaS, Multi-Tenant POS & Enterprise MVP Development | Bola Ishak Naguib',
                'meta_description' => 'Architect and launch scalable multi-tenant B2B SaaS, Cloud POS, and real-time Laravel Reverb platforms with strict RBAC, Docker, and AWS DevOps.',
                'keywords' => 'B2B SaaS development, multi-tenant Laravel, Cloud POS, Laravel Reverb, مطور لارافيل سينيور, بناء نظام SaaS و ERP, برمجة مواقع شركات',
                'h1' => 'Custom B2B SaaS, Multi-Tenant POS & Enterprise MVP Development',
                'subtitle' => 'From architectural blueprint to containerized production—multi-tenant isolation, RBAC governance, real-time WebSockets, and cloud CI/CD.',
                'problem_title' => 'The Business Problem: Fragile MVPs That Collapse at Scale',
                'problem_summary' => 'Many agencies ship rushed prototypes with leaked tenant data, hardcoded roles, and unindexed tables—forcing startups and enterprises into costly ground-up rewrites right when traction begins.',
                'pain_points' => [
                    'Cross-tenant data leaks or rigid single-company schemas that block B2B onboarding.',
                    'Lack of real-time synchronization across customer, staff, and kitchen/POS apps.',
                    'Manual server deployments with zero automated testing or rollback safety.',
                    'Poorly structured codebases that slow down new feature delivery.',
                ],
                'solution_title' => 'The Engineering Solution: Production-Grade SaaS Architecture',
                'solution_summary' => 'With 5+ years delivering multi-tenant platforms (Cloud POS, Clinova EHR, MEN TOO, Restaurant Reverb Ecosystem), I architect clean, modular Laravel + Vue/React systems ready for 10,000+ active users.',
                'deliverables' => [
                    'Multi-tenant database architecture with strict RBAC & audit logging.',
                    'Real-time multi-app workflows powered by Laravel Reverb / WebSockets / MQTT.',
                    'Dockerized AWS (EC2/RDS/S3) deployment with GitHub Actions CI/CD & automated tests.',
                    'Clean, documented codebase your internal engineering team can scale effortlessly.',
                ],
                'arabic_title' => 'مطور لارافيل سينيور لبناء أنظمة SaaS و ERP وبرمجة مواقع الشركات (AR)',
                'arabic_summary' => 'هل تبحث عن مطور لارافيل سينيور لتأسيس مشروعك التقني من الصفر أو بناء نظام SaaS و ERP متعدد المستأجرين؟ أقدم خدمات برمجة مواقع شركات ومنصات B2B متكاملة، أنظمة نقاط بيع سحابية (POS)، وتطبيقات فورية باستخدام Laravel Reverb مع بنية تحتية سحابية جاهزة للتوسع.',
                'case_studies' => ['restaurant-ecosystem', 'pos-inventory', 'clinova', 'modular-erp'],
                'faqs' => [
                    [
                        'question' => 'How do you handle multi-tenancy and data isolation in Laravel?',
                        'answer' => 'Depending on compliance and scale requirements, we implement strict tenant-scoped global query isolation with composite keys or isolated tenant schemas, paired with policy-enforced RBAC.',
                    ],
                    [
                        'question' => 'Do you handle both backend architecture and cloud DevOps?',
                        'answer' => 'Yes. Every SaaS engagement includes Docker containerization, AWS/Linux hardening, Redis/Horizon setup, and GitHub Actions CI/CD pipelines.',
                    ],
                    [
                        'question' => 'كيف أضمن قابلية توسع النظام عند التعاقد مع مطور لارافيل سينيور؟',
                        'answer' => 'يتم بناء النظام وفق معمارية نظيفة (Modular Architecture)، مع فهارس قواعد بيانات مدروسة، اختبارات آلية (Unit & Feature Tests)، وتشغيل عبر Docker لضمان ثبات الأداء مع نمو المستخدمين.',
                    ],
                    [
                        'question' => 'هل يشمل بناء نظام SaaS و ERP لوحات تحكم متعددة الأدوار؟',
                        'answer' => 'نعم، يتم تصميم صلاحيات دقيقة (RBAC) تفصل بين الإدارة العليا، الفروع، الكاشير، والموردين مع سجلات تدقيق كاملة.',
                    ],
                ],
            ],
        ];
    }

    public function show(string $slug)
    {
        $services = self::allServices();
        if (!isset($services[$slug])) {
            abort(404);
        }

        $service = $services[$slug];
        $allProjects = PortfolioController::allProjects();
        $relatedProjects = [];

        foreach ($service['case_studies'] as $projectSlug) {
            if (isset($allProjects[$projectSlug])) {
                $relatedProjects[$projectSlug] = $allProjects[$projectSlug];
            }
        }

        return view('services.show', [
            'service' => $service,
            'services' => $services,
            'relatedProjects' => $relatedProjects,
        ]);
    }
}
