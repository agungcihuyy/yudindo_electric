<?php

namespace App\Http\Controllers;

use App\Models\StoreLocation;
use App\Models\StoreSetting;
use App\Services\ProductReviewStore;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Schema;

class HomeController extends Controller
{
    public function __construct(public ProductReviewStore $reviewStore) {}

    /**
     * Render the Yudindo Elektrik company profile and curated catalog.
     */
    public function index(): View
    {
        $brand = config('yudindo.brand', []);

        if (Schema::hasTable('store_settings')) {
            $dbBrandSettings = StoreSetting::query()
                ->where('group', 'brand')
                ->pluck('value', 'key')
                ->all();

            foreach ($dbBrandSettings as $key => $value) {
                $shortKey = str_starts_with($key, 'brand.') ? substr($key, 6) : $key;
                if ($value !== null && $value !== '') {
                    $brand[$shortKey] = $value;
                }
            }
        }

        $dbHomeProducts = ShopController::homeProductsFromDatabase();
        $products = $dbHomeProducts !== []
            ? array_map(fn (array $item): object => (object) $item, $dbHomeProducts)
            : $this->orderedContent('yudindo.products');

        $locations = $this->resolveLocations();

        return view('home', [
            'brand' => $brand,
            'hero' => config('yudindo.hero', []),
            'pillars' => $this->orderedContent('yudindo.pillars'),
            'products' => $products,
            'locations' => $locations,
            'brands' => config('yudindo.brands', []),
            'productReviews' => $this->reviewStore->approved(),
        ]);
    }

    /**
     * @return array<int, object>
     */
    private function resolveLocations(): array
    {
        if (Schema::hasTable('store_locations')) {
            $dbLocations = StoreLocation::query()
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->get();

            if ($dbLocations->isNotEmpty()) {
                return $dbLocations->map(fn (StoreLocation $location): object => (object) [
                    'name' => $location->name,
                    'address' => $location->address,
                    'city' => $location->city,
                    'phone' => $location->phone,
                    'maps_url' => $location->maps_url,
                    'opening_hours' => $location->opening_hours,
                    'sort_order' => $location->sort_order,
                ])->all();
            }
        }

        return $this->orderedContent('yudindo.locations');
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
