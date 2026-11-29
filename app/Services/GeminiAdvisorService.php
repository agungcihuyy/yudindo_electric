<?php

namespace App\Services;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

class GeminiAdvisorService
{
    /**
     * Answer a product consultation with Gemini, falling back to local curation.
     *
     * @return array{answer: string, products: array<int, array<string, mixed>>, source: string}
     */
    public function answer(string $message): array
    {
        $products = collect(config('yudindo.products', []))->sortBy('sort_order')->values();
        $apiKey = config('services.gemini.key');

        if (blank($apiKey)) {
            return $this->fallback($message, $products);
        }

        try {
            $response = Http::connectTimeout(5)
                ->timeout(20)
                ->withHeaders(['x-goog-api-key' => $apiKey])
                ->post($this->endpoint(), $this->payload($message, $products))
                ->throw();

            $answer = data_get($response->json(), 'candidates.0.content.parts.0.text');

            if (blank($answer)) {
                throw new RuntimeException('Gemini returned an empty response.');
            }

            return [
                'answer' => trim((string) $answer),
                'products' => $this->serializeProducts($this->matchingProducts($message, $products)),
                'source' => 'gemini',
            ];
        } catch (Throwable $exception) {
            report($exception);

            return $this->fallback($message, $products);
        }
    }

    private function endpoint(): string
    {
        return sprintf(
            'https://generativelanguage.googleapis.com/v1beta/models/%s:generateContent',
            config('services.gemini.model', 'gemini-2.5-flash'),
        );
    }

    /**
     * @param  Collection<int, array<string, mixed>>  $products
     * @return array<string, mixed>
     */
    private function payload(string $message, Collection $products): array
    {
        return [
            'systemInstruction' => [
                'parts' => [['text' => 'Anda adalah Yudindo AI Tech Advisor, konsultan produk elektronik dari Yudindo Elektrik yang ramah, ringkas, dan membantu. '
                    .'Gunakan hanya katalog berikut. Rekomendasikan maksimal tiga produk, sebutkan alasan singkat, harga dalam Rupiah, dan ketersediaan. '
                    .'Jika kebutuhan pengguna tidak cocok, tawarkan alternatif terdekat. Jangan mengarang produk atau spesifikasi. '
                    .'Katalog: '.$this->catalogContext($products)]],
            ],
            'contents' => [[
                'role' => 'user',
                'parts' => [['text' => $message]],
            ]],
            'generationConfig' => [
                'temperature' => 0.4,
                'maxOutputTokens' => 700,
            ],
        ];
    }

    /**
     * @param  Collection<int, array<string, mixed>>  $products
     */
    private function catalogContext(Collection $products): string
    {
        return $products->map(fn (array $product): array => [
            'sku' => $product['sku'],
            'name' => $product['name'],
            'category' => $product['category_label'],
            'brand' => $product['brand'],
            'price_idr' => $product['price'],
            'specs' => $product['specs'],
            'stock' => $product['stock_status'],
            'stock_note' => $product['stock_note'],
        ])->toJson(JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }

    /**
     * @param  Collection<int, array<string, mixed>>  $products
     * @return array{answer: string, products: array<int, array<string, mixed>>, source: string}
     */
    private function fallback(string $message, Collection $products): array
    {
        $matches = $this->matchingProducts($message, $products);
        $recommendations = $matches->isEmpty() ? $products->take(3) : $matches;

        $answer = $recommendations->isEmpty()
            ? 'Katalog Yudindo Elektrik sedang diperbarui. Silakan hubungi tim kami melalui WhatsApp untuk rekomendasi langsung.'
            : 'Berdasarkan kebutuhan Anda, saya merekomendasikan '.$recommendations
                ->map(fn (array $product): string => $product['name'].' (Rp'.number_format($product['price'], 0, ',', '.').')')
                ->join(', ').'. '.$recommendations
                ->map(fn (array $product): string => $product['name'].' — '.$product['description'])
                ->join(' ');

        return [
            'answer' => $answer,
            'products' => $this->serializeProducts($recommendations),
            'source' => 'fallback',
        ];
    }

    /**
     * @param  Collection<int, array<string, mixed>>  $products
     * @return Collection<int, array<string, mixed>>
     */
    private function matchingProducts(string $message, Collection $products): Collection
    {
        $needle = Str::lower($message);

        return $products
            ->map(function (array $product) use ($needle): array {
                $haystack = Str::lower(implode(' ', [
                    $product['name'],
                    $product['category_label'],
                    $product['brand'],
                    $product['description'],
                    implode(' ', $product['specs'] ?? []),
                ]));

                $score = collect(preg_split('/\W+/', $needle, -1, PREG_SPLIT_NO_EMPTY))
                    ->filter(fn (string $word): bool => mb_strlen($word) > 2)
                    ->sum(fn (string $word): int => Str::contains($haystack, $word) ? 1 : 0);

                return ['product' => $product, 'score' => $score];
            })
            ->filter(fn (array $item): bool => $item['score'] > 0)
            ->sortByDesc('score')
            ->take(3)
            ->pluck('product')
            ->values();
    }

    /**
     * @param  Collection<int, array<string, mixed>>  $products
     * @return array<int, array<string, mixed>>
     */
    private function serializeProducts(Collection $products): array
    {
        return $products->map(fn (array $product): array => [
            'sku' => $product['sku'],
            'name' => $product['name'],
            'slug' => $product['slug'],
            'price' => $product['price'],
            'category' => $product['category_label'],
            'brand' => $product['brand'],
            'stock_status' => $product['stock_status'],
        ])->all();
    }
}
