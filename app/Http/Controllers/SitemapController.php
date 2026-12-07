<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function index(): Response
    {
        $baseUrl = 'https://bolaeshaq.infinitsmart.com';
        $today = now()->toDateString();

        $urls = [
            [
                'loc' => $baseUrl . '/',
                'lastmod' => $today,
                'priority' => '1.0',
            ],
            [
                'loc' => $baseUrl . '/blog',
                'lastmod' => $today,
                'priority' => '0.8',
            ],
        ];

        foreach (ServiceController::allServices() as $slug => $service) {
            $urls[] = [
                'loc' => $baseUrl . '/services/' . $slug,
                'lastmod' => $today,
                'priority' => '0.9',
            ];
        }

        foreach (PortfolioController::allProjects() as $slug => $project) {
            $urls[] = [
                'loc' => $baseUrl . '/portfolio/' . $slug,
                'lastmod' => $today,
                'priority' => '0.8',
            ];
        }

        foreach (BlogController::allPosts() as $slug => $post) {
            $urls[] = [
                'loc' => $baseUrl . '/blog/' . $slug,
                'lastmod' => $post['published_at'] ?? $today,
                'priority' => '0.7',
            ];
        }

        $xml = view('sitemap', compact('urls'))->render();

        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
        ]);
    }
}
