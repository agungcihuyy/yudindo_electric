<?php

namespace App\Http\Controllers;

use App\Services\ProductReviewStore;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function __construct(public ProductReviewStore $reviewStore) {}

    /**
     * Render the Yudindo Elektrik company profile and curated catalog.
     *
     * The catalog is static configuration, so it is resolved per request instead
     * of being cached as objects that database cache stores cannot unserialize safely.
     */
    public function index(): View
    {
        return view('home', [
            'brand' => config('yudindo.brand', []),
            'hero' => config('yudindo.hero', []),
            'pillars' => $this->orderedContent('yudindo.pillars'),
            'products' => $this->orderedContent('yudindo.products'),
            'locations' => $this->orderedContent('yudindo.locations'),
            'brands' => config('yudindo.brands', []),
            'productReviews' => $this->reviewStore->approved(),
        ]);
    }

    /**
     * @return array<int, object>
     */
    private function orderedContent(string $key): array
    {
        return collect(config($key, []))
            ->sortBy('sort_order')
            ->map(fn (array $item): object => (object) $item)
            ->values()
            ->all();
    }
}
