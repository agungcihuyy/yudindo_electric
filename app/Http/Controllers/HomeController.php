<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    /**
     * Render the AETHER company profile and curated catalog.
     *
     * The catalog is static configuration, so it is resolved per request instead
     * of being cached as objects that database cache stores cannot unserialize safely.
     */
    public function index(): View
    {
        return view('home', [
            'pillars' => $this->orderedContent('aether.pillars'),
            'products' => $this->orderedContent('aether.products'),
            'locations' => $this->orderedContent('aether.locations'),
            'brands' => config('aether.brands', []),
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
