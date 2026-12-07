<?php

namespace App\Http\Controllers;

use Illuminate\Support\Str;

class BlogController extends Controller
{
    public static function allPosts(): array
    {
        return [
            'laravel-mysql-query-latency-optimization' => [
                'slug' => 'laravel-mysql-query-latency-optimization',
                'title' => 'How to Cut Laravel & MySQL Query Latency by 30% in Production',
                'meta_title' => 'How to Cut Laravel & MySQL Query Latency by 30% in Production | Bola Ishak Naguib',
                'meta_description' => 'Practical production techniques to eliminate N+1 queries, design composite MySQL indexes, and deploy Redis caching in high-traffic Laravel apps.',
                'category' => 'Performance & Databases',
                'published_at' => '2026-11-15',
                'reading_time' => '6 min read',
                'excerpt' => 'A field-tested playbook from scaling Masqat App and Edu-Lens: how EXPLAIN plans, composite indexes, and Redis atomic caching cut query latency by 30–55%.',
                'related_service' => 'laravel-optimization',
                'markdown' => <<<'MD'
## Why Production Laravel Apps Slow Down Under Load

In local development with 50 rows, an unindexed `WHERE` clause or an N+1 Eloquent relationship finishes in 4ms. In production—once your `orders` or `ledger_entries` table crosses 500,000 rows under concurrent traffic—those same queries trigger full table scans, InnoDB row lock contention, and 504 gateway timeouts.

During production optimization on **Masqat App** (high-volume Oman e-commerce & financial ledgers) and **Edu-Lens** (10,000+ concurrent students), we cut database retrieval latency by **30%** and overall page load times by **55%** without upgrading RDS hardware.

### 1. Audit Slow Queries & Eliminate N+1 Loops

Start by enabling MySQL's slow query log or inspecting Laravel Telescope/Pulse in staging. Look for repeated identical queries inside Blade `@foreach` loops or API resource transformers.

```php
// Before: triggers 1 + N queries for every order item
$orders = Order::where('status', 'paid')->latest()->limit(50)->get();

// After: eager-load only required columns
$orders = Order::with(['customer:id,name,phone', 'items:id,order_id,sku,qty'])
    ->select(['id', 'customer_id', 'total', 'status', 'created_at'])
    ->where('status', 'paid')
    ->latest()
    ->limit(50)
    ->get();
```

### 2. Design Composite Indexes Around Cardinality & Sort Order

Single-column indexes rarely save queries that filter on two columns and sort on a third. Match your composite index column order to equality predicates first, range/sort columns last:

```sql
-- Supports: WHERE tenant_id = ? AND status = ? ORDER BY created_at DESC
CREATE INDEX idx_orders_tenant_status_created
ON orders (tenant_id, status, created_at);
```

Always verify with `EXPLAIN` that `type` is `ref` or `range` and `Extra` does not show `Using filesort` on hot paths.

### 3. Layer Redis Caching with Short TTLs & Atomic Locks

For read-heavy catalog trees, permissions, and dashboard aggregates, cache serialized DTOs in Redis rather than caching raw Eloquent models. When refreshing high-contention keys during traffic spikes, wrap recomputation in `Cache::lock()` to prevent cache stampedes.

### Need a Production Laravel Performance Audit?

If your Laravel or MySQL backend is slowing down under growth, explore our [Laravel Performance Optimization & MySQL Tuning](/services/laravel-optimization) service or reach out directly.
MD,
            ],
            'thawani-ompay-webhooks-laravel-idempotency' => [
                'slug' => 'thawani-ompay-webhooks-laravel-idempotency',
                'title' => "Integrating Oman's Thawani & OM Pay Webhooks Safely in Laravel (Idempotency Guide)",
                'meta_title' => "Integrating Oman's Thawani & OM Pay Webhooks Safely in Laravel | Bola Ishak Naguib",
                'meta_description' => 'Step-by-step architecture for integrating Thawani and OM Pay webhooks in Laravel with signature verification, Redis atomic locks, and idempotent order fulfillment.',
                'category' => 'FinTech & GCC Payments',
                'published_at' => '2026-11-28',
                'reading_time' => '7 min read',
                'excerpt' => 'How to prevent double-fulfillment, race conditions, and silent reconciliation gaps when integrating Thawani and OM Pay webhooks in Laravel.',
                'related_service' => 'gcc-payment-integration',
                'markdown' => <<<'MD'
## The Hidden Trap in Payment Redirects

Relying solely on the browser `success_url` redirect after a customer pays on **Thawani** or **OM Pay** is a classic production bug. Mobile users frequently close the webview or lose connectivity right after bank 3DS approval—leaving your database with an `unpaid` order while the customer's card was debited.

Conversely, trusting unverified webhook callbacks without idempotency guards can cause duplicate order fulfillment or double stock deduction when the gateway retries a timeout.

### 1. Verify the Webhook Signature Before Touching the Database

Always validate the incoming HMAC signature or fetch the authoritative session status directly from the gateway's server-to-server API before mutating any order state.

### 2. Guard Concurrent Callbacks with Redis Atomic Locks

A redirect callback and a background webhook can hit your Laravel app within the same millisecond. Acquire a short-lived Redis lock keyed by the payment session/reference:

```php
$lock = Cache::lock("payment:webhook:{$sessionId}", 15);

if (! $lock->get()) {
    return response()->json(['status' => 'processing'], 202);
}

try {
    DB::transaction(function () use ($sessionId) {
        $payment = Payment::where('gateway_reference', $sessionId)
            ->lockForUpdate()
            ->firstOrFail();

        if ($payment->status === 'paid') {
            return; // Idempotent exit
        }

        $payment->update(['status' => 'paid', 'paid_at' => now()]);
        $payment->order->markAsPaidAndDispatch();
    });
} finally {
    $lock->release();
}
```

### 3. Log Raw Payloads for Financial Auditing

Persist an immutable `payment_webhook_logs` record with headers, raw payload, and reconciliation outcome so finance teams can audit any settlement discrepancy in seconds.

### Building a GCC FinTech or E-Commerce Platform?

Check out our [GCC & MENA Payment Gateway Integration](/services/gcc-payment-integration) service for production-tested Thawani, OM Pay, InstaPay, and Stripe integrations.
MD,
            ],
        ];
    }

    public function index()
    {
        $posts = self::allPosts();

        return view('blog.index', [
            'posts' => $posts,
        ]);
    }

    public function show(string $slug)
    {
        $posts = self::allPosts();
        if (!isset($posts[$slug])) {
            abort(404);
        }

        $post = $posts[$slug];
        $post['html'] = Str::markdown($post['markdown']);

        return view('blog.show', [
            'post' => $post,
            'posts' => $posts,
        ]);
    }
}
