<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class SitemapController extends Controller
{
    /**
     * Generate a dynamic XML sitemap for search engine crawlers.
     */
    public function index(): Response
    {
        $now = now()->toAtomString();
        $urls = [
            [
                'loc' => route('home'),
                'lastmod' => $now,
                'changefreq' => 'daily',
                'priority' => '1.0',
            ],
            [
                'loc' => route('shop.index'),
                'lastmod' => $now,
                'changefreq' => 'daily',
                'priority' => '0.9',
            ],
            [
                'loc' => route('orders.track'),
                'lastmod' => $now,
                'changefreq' => 'weekly',
                'priority' => '0.6',
            ],
            [
                'loc' => route('legal.privacy'),
                'lastmod' => $now,
                'changefreq' => 'monthly',
                'priority' => '0.4',
            ],
            [
                'loc' => route('legal.terms'),
                'lastmod' => $now,
                'changefreq' => 'monthly',
                'priority' => '0.4',
            ],
            [
                'loc' => route('legal.warranty'),
                'lastmod' => $now,
                'changefreq' => 'monthly',
                'priority' => '0.5',
            ],
        ];

        $seen = [
            route('home') => true,
            route('shop.index') => true,
            route('orders.track') => true,
            route('legal.privacy') => true,
            route('legal.terms') => true,
            route('legal.warranty') => true,
        ];

        $hasDbProducts = false;

        if (Schema::hasTable('products')) {
            $products = Product::query()
                ->where('is_active', true)
                ->orderByDesc('updated_at')
                ->get(['slug', 'updated_at']);

            foreach ($products as $product) {
                $slug = trim((string) $product->slug);
                if ($slug === '') {
                    continue;
                }

                $hasDbProducts = true;
                $loc = route('products.show', ['slug' => $slug]);
                if (isset($seen[$loc])) {
                    continue;
                }

                $seen[$loc] = true;
                $urls[] = [
                    'loc' => $loc,
                    'lastmod' => ($product->updated_at ?? now())->toAtomString(),
                    'changefreq' => 'weekly',
                    'priority' => '0.8',
                ];
            }
        }

        if (! $hasDbProducts) {
            foreach (array_merge(ShopController::staticCatalogItems(), ShopController::staticPromoItems()) as $item) {
                $slug = trim((string) ($item['slug'] ?? Str::slug((string) ($item['name'] ?? ''))));
                if ($slug === '') {
                    continue;
                }

                $loc = route('products.show', ['slug' => $slug]);
                if (isset($seen[$loc])) {
                    continue;
                }

                $seen[$loc] = true;
                $urls[] = [
                    'loc' => $loc,
                    'lastmod' => $now,
                    'changefreq' => 'weekly',
                    'priority' => '0.8',
                ];
            }
        }

        $entries = array_map(static function (array $entry): string {
            return implode("\n", [
                '    <url>',
                '        <loc>'.e($entry['loc']).'</loc>',
                '        <lastmod>'.e($entry['lastmod']).'</lastmod>',
                '        <changefreq>'.e($entry['changefreq']).'</changefreq>',
                '        <priority>'.e($entry['priority']).'</priority>',
                '    </url>',
            ]);
        }, $urls);

        $xml = implode("\n", [
            '<?xml version="1.0" encoding="UTF-8"?>',
            '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">',
            implode("\n", $entries),
            '</urlset>',
        ]);

        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }
}
