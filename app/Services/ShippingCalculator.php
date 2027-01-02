<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class ShippingCalculator
{
    /**
     * Estimate total shipment weight in grams from checkout cart items.
     *
     * @param  array<int, array<string, mixed>>  $items
     */
    public function estimateWeightGrams(array $items): int
    {
        $totalGrams = 0;

        foreach ($items as $item) {
            $qty = max(1, (int) ($item['qty'] ?? 1));
            $name = strtolower((string) ($item['name'] ?? ''));

            if (isset($item['weight_grams']) && is_numeric($item['weight_grams']) && (int) $item['weight_grams'] > 0) {
                $unitWeight = (int) $item['weight_grams'];
            } elseif (str_contains($name, 'industrial fan') || str_contains($name, 'kipas')) {
                $unitWeight = 4200;
            } elseif (str_contains($name, 'kabel') || str_contains($name, 'cable') || str_contains($name, '50m')) {
                $unitWeight = 3200;
            } elseif (str_contains($name, 'rice cooker') || str_contains($name, 'magic com') || str_contains($name, 'blender') || str_contains($name, 'bor cordless')) {
                $unitWeight = 2200;
            } elseif (str_contains($name, 'speaker') || str_contains($name, 'subwoofer') || str_contains($name, 'solar 200w')) {
                $unitWeight = 1800;
            } elseif (str_contains($name, 'regulator') || str_contains($name, 'jet shower') || str_contains($name, 'set top box') || str_contains($name, 'antena')) {
                $unitWeight = 900;
            } elseif (str_contains($name, 'seal tape') || str_contains($name, 'baterai') || str_contains($name, 'fitting') || str_contains($name, 'steker') || str_contains($name, 'mcb') || str_contains($name, 'kanebo')) {
                $unitWeight = 300;
            } else {
                $unitWeight = 750;
            }

            $totalGrams += $unitWeight * $qty;
        }

        return max(500, $totalGrams);
    }

    /**
     * Calculate shipping options using live RajaOngkir/Komerce API when configured,
     * falling back cleanly to weight-scaled regional Indonesian carrier estimates.
     *
     * @return array{
     *     zone: string,
     *     zone_label: string,
     *     source: string,
     *     weight_grams: int,
     *     weight_kg: float,
     *     options: array{
     *         standard: array{method: string, courier: string, service: string, cost: int, eta: string, label: string},
     *         express: array{method: string, courier: string, service: string, cost: int, eta: string, label: string}
     *     }
     * }
     */
    public function quote(?string $province, ?string $city, int $weightGrams = 1000, ?string $postalCode = null): array
    {
        $weightGrams = max(500, $weightGrams);
        $chargeableKg = max(1, (int) ceil($weightGrams / 1000));
        $extraKg = max(0, $chargeableKg - 1);
        $weightKg = round($weightGrams / 1000, 1);

        $normalizedProvince = strtolower(trim((string) $province));
        $normalizedCity = strtolower(trim((string) $city));

        if ($normalizedProvince === '' || $normalizedProvince === 'bali') {
            $isDenpasarOrBadung = $normalizedCity === ''
                || str_contains($normalizedCity, 'denpasar')
                || str_contains($normalizedCity, 'badung');

            if ($isDenpasarOrBadung) {
                $expressExtra = max(0, $chargeableKg - 5) * 10000;

                return [
                    'zone' => 'bali_metro',
                    'zone_label' => 'Area Denpasar & Badung',
                    'source' => 'yudindo_fleet',
                    'weight_grams' => $weightGrams,
                    'weight_kg' => $weightKg,
                    'options' => [
                        'standard' => [
                            'method' => 'standard',
                            'courier' => 'Kurir Yudindo',
                            'service' => 'Pengiriman Standar / Ambil Gerai',
                            'cost' => 0,
                            'eta' => '1-2 hari kerja',
                            'label' => 'Kurir Yudindo (Standar)',
                        ],
                        'express' => [
                            'method' => 'express',
                            'courier' => 'Kurir Yudindo Express',
                            'service' => 'Express + Instalasi Teknisi',
                            'cost' => 50000 + $expressExtra,
                            'eta' => 'Same-day area Denpasar & Badung',
                            'label' => 'Express + Instalasi Teknisi',
                        ],
                    ],
                ];
            }
        }

        // Try live RajaOngkir/Komerce API for destinations outside Denpasar & Badung when API key is present.
        $liveQuote = $this->fetchLiveRajaOngkirQuote($province, $city, $weightGrams, $postalCode);
        if ($liveQuote !== null) {
            return $liveQuote;
        }

        if ($normalizedProvince === 'bali') {
            return [
                'zone' => 'bali_regional',
                'zone_label' => 'Luar Denpasar (Bali)',
                'source' => 'regional_weight',
                'weight_grams' => $weightGrams,
                'weight_kg' => $weightKg,
                'options' => [
                    'standard' => [
                        'method' => 'standard',
                        'courier' => 'Kurir Yudindo Bali',
                        'service' => 'Pengiriman Regional Bali',
                        'cost' => 25000 + ($extraKg * 8000),
                        'eta' => '1-2 hari kerja',
                        'label' => 'Kurir Yudindo Regional Bali',
                    ],
                    'express' => [
                        'method' => 'express',
                        'courier' => 'Kurir Yudindo Express',
                        'service' => 'Express + Instalasi Teknisi',
                        'cost' => 75000 + ($extraKg * 12000),
                        'eta' => '1 hari kerja',
                        'label' => 'Express + Instalasi Teknisi Bali',
                    ],
                ],
            ];
        }

        $javaAndNusa = [
            'dki jakarta',
            'jawa barat',
            'jawa tengah',
            'di yogyakarta',
            'jawa timur',
            'banten',
            'nusa tenggara barat',
            'nusa tenggara timur',
        ];

        if (in_array($normalizedProvince, $javaAndNusa, true)) {
            return [
                'zone' => 'jawa_nusra',
                'zone_label' => 'Jawa & Nusa Tenggara',
                'source' => 'regional_weight',
                'weight_grams' => $weightGrams,
                'weight_kg' => $weightKg,
                'options' => [
                    'standard' => [
                        'method' => 'standard',
                        'courier' => 'JNE Reguler',
                        'service' => 'JNE Reguler (Asuransi)',
                        'cost' => 45000 + ($extraKg * 18000),
                        'eta' => '2-4 hari kerja',
                        'label' => 'JNE Reguler',
                    ],
                    'express' => [
                        'method' => 'express',
                        'courier' => 'J&T Express',
                        'service' => 'J&T Express Prioritas',
                        'cost' => 85000 + ($extraKg * 28000),
                        'eta' => '1-2 hari kerja',
                        'label' => 'J&T Express Prioritas',
                    ],
                ],
            ];
        }

        $eastIndonesia = ['maluku', 'maluku utara', 'papua', 'papua barat', 'papua selatan', 'papua tengah', 'papua pegunungan', 'papua barat daya'];

        if (in_array($normalizedProvince, $eastIndonesia, true)) {
            return [
                'zone' => 'indonesia_timur',
                'zone_label' => 'Maluku & Papua',
                'source' => 'regional_weight',
                'weight_grams' => $weightGrams,
                'weight_kg' => $weightKg,
                'options' => [
                    'standard' => [
                        'method' => 'standard',
                        'courier' => 'JNE Reguler',
                        'service' => 'JNE Reguler Kargo Udara',
                        'cost' => 95000 + ($extraKg * 42000),
                        'eta' => '4-7 hari kerja',
                        'label' => 'JNE Reguler (Indonesia Timur)',
                    ],
                    'express' => [
                        'method' => 'express',
                        'courier' => 'J&T Express',
                        'service' => 'J&T Express Udara',
                        'cost' => 150000 + ($extraKg * 55000),
                        'eta' => '3-4 hari kerja',
                        'label' => 'J&T Express Udara',
                    ],
                ],
            ];
        }

        return [
            'zone' => 'sumatera_kalimantan_sulawesi',
            'zone_label' => 'Sumatera, Kalimantan & Sulawesi',
            'source' => 'regional_weight',
            'weight_grams' => $weightGrams,
            'weight_kg' => $weightKg,
            'options' => [
                'standard' => [
                    'method' => 'standard',
                    'courier' => 'JNE Reguler',
                    'service' => 'JNE Reguler Nasional',
                    'cost' => 65000 + ($extraKg * 26000),
                    'eta' => '3-5 hari kerja',
                    'label' => 'JNE Reguler Nasional',
                ],
                'express' => [
                    'method' => 'express',
                    'courier' => 'SiCepat BEST',
                    'service' => 'SiCepat BEST Prioritas',
                    'cost' => 115000 + ($extraKg * 38000),
                    'eta' => '2-3 hari kerja',
                    'label' => 'SiCepat BEST Prioritas',
                ],
            ],
        ];
    }

    /**
     * Resolve a single selected shipping option for checkout calculations.
     *
     * @return array{method: string, courier: string, service: string, cost: int, eta: string, label: string}
     */
    public function resolveOption(
        ?string $province,
        ?string $city,
        ?string $method = 'standard',
        int $weightGrams = 1000,
        ?string $postalCode = null,
    ): array {
        $quote = $this->quote($province, $city, $weightGrams, $postalCode);
        $key = $method === 'express' ? 'express' : 'standard';

        return $quote['options'][$key];
    }

    /**
     * Query RajaOngkir / Komerce domestic shipping API when RAJAONGKIR_API_KEY is configured.
     *
     * @return array{
     *     zone: string,
     *     zone_label: string,
     *     source: string,
     *     weight_grams: int,
     *     weight_kg: float,
     *     options: array{
     *         standard: array{method: string, courier: string, service: string, cost: int, eta: string, label: string},
     *         express: array{method: string, courier: string, service: string, cost: int, eta: string, label: string}
     *     }
     * }|null
     */
    private function fetchLiveRajaOngkirQuote(?string $province, ?string $city, int $weightGrams, ?string $postalCode): ?array
    {
        $apiKey = trim((string) config('services.rajaongkir.key', ''));
        if ($apiKey === '') {
            return null;
        }

        $baseUrl = rtrim((string) config('services.rajaongkir.base_url', 'https://rajaongkir.komerce.id/api/v1'), '/');
        $originId = (string) config('services.rajaongkir.origin_id', '114');
        $couriers = (string) config('services.rajaongkir.couriers', 'jne:jnt:sicepat');
        $searchTerm = trim((string) ($postalCode ?: $city ?: $province));

        if ($searchTerm === '') {
            return null;
        }

        $cacheKey = 'yudindo.shipping.rajaongkir.'.md5(strtolower($province.'|'.$city.'|'.$postalCode.'|'.$weightGrams));

        return Cache::remember($cacheKey, now()->addMinutes(30), function () use ($apiKey, $baseUrl, $originId, $couriers, $searchTerm, $province, $city, $weightGrams): ?array {
            try {
                $destResponse = Http::timeout(4)
                    ->withHeaders(['key' => $apiKey, 'Accept' => 'application/json'])
                    ->get("{$baseUrl}/destination/domestic-destination", [
                        'search' => $searchTerm,
                        'limit' => 3,
                    ]);

                if (! $destResponse->successful()) {
                    return null;
                }

                $destList = $destResponse->json('data', []);
                $destinationId = is_array($destList) && isset($destList[0]['id']) ? (string) $destList[0]['id'] : '';
                if ($destinationId === '') {
                    return null;
                }

                $costResponse = Http::timeout(5)
                    ->asForm()
                    ->withHeaders(['key' => $apiKey, 'Accept' => 'application/json'])
                    ->post("{$baseUrl}/calculate/domestic-cost", [
                        'origin' => $originId,
                        'destination' => $destinationId,
                        'weight' => $weightGrams,
                        'courier' => $couriers,
                    ]);

                if (! $costResponse->successful()) {
                    return null;
                }

                $rates = collect($costResponse->json('data', []))
                    ->filter(fn ($row): bool => is_array($row) && isset($row['cost']) && (int) $row['cost'] > 0)
                    ->sortBy('cost')
                    ->values();

                if ($rates->isEmpty()) {
                    return null;
                }

                $stdRow = $rates->first();
                $expRow = $rates->first(function (array $row): bool {
                    $svc = strtoupper((string) ($row['service'] ?? ''));

                    return str_contains($svc, 'YES') || str_contains($svc, 'BEST') || str_contains($svc, 'EXPRESS') || str_contains($svc, 'ONS');
                }) ?? $rates->last();

                $stdCourier = strtoupper((string) ($stdRow['code'] ?? $stdRow['name'] ?? 'JNE'));
                $expCourier = strtoupper((string) ($expRow['code'] ?? $expRow['name'] ?? 'JNT'));
                $stdSvc = (string) ($stdRow['service'] ?? 'REG');
                $expSvc = (string) ($expRow['service'] ?? 'EXP');

                return [
                    'zone' => 'rajaongkir_live',
                    'zone_label' => trim(($city ?: $province).' (Tarif Live)'),
                    'source' => 'rajaongkir',
                    'weight_grams' => $weightGrams,
                    'weight_kg' => round($weightGrams / 1000, 1),
                    'options' => [
                        'standard' => [
                            'method' => 'standard',
                            'courier' => "{$stdCourier} {$stdSvc}",
                            'service' => (string) ($stdRow['description'] ?? "{$stdCourier} {$stdSvc}"),
                            'cost' => (int) $stdRow['cost'],
                            'eta' => (string) ($stdRow['etd'] ?? '2-4 hari kerja'),
                            'label' => "{$stdCourier} {$stdSvc}",
                        ],
                        'express' => [
                            'method' => 'express',
                            'courier' => "{$expCourier} {$expSvc}",
                            'service' => (string) ($expRow['description'] ?? "{$expCourier} {$expSvc}"),
                            'cost' => (int) $expRow['cost'],
                            'eta' => (string) ($expRow['etd'] ?? '1-2 hari kerja'),
                            'label' => "{$expCourier} {$expSvc}",
                        ],
                    ],
                ];
            } catch (\Throwable) {
                return null;
            }
        });
    }
}
