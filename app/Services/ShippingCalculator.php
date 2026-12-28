<?php

namespace App\Services;

class ShippingCalculator
{
    /**
     * Calculate regional shipping options for the given Indonesian province and city.
     *
     * @return array{
     *     zone: string,
     *     zone_label: string,
     *     options: array{
     *         standard: array{method: string, courier: string, service: string, cost: int, eta: string, label: string},
     *         express: array{method: string, courier: string, service: string, cost: int, eta: string, label: string}
     *     }
     * }
     */
    public function quote(?string $province, ?string $city): array
    {
        $normalizedProvince = strtolower(trim((string) $province));
        $normalizedCity = strtolower(trim((string) $city));

        if ($normalizedProvince === '' || $normalizedProvince === 'bali') {
            $isDenpasarOrBadung = $normalizedCity === ''
                || str_contains($normalizedCity, 'denpasar')
                || str_contains($normalizedCity, 'badung');

            if ($isDenpasarOrBadung) {
                return [
                    'zone' => 'bali_metro',
                    'zone_label' => 'Area Denpasar & Badung',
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
                            'cost' => 50000,
                            'eta' => 'Same-day area Denpasar & Badung',
                            'label' => 'Express + Instalasi Teknisi',
                        ],
                    ],
                ];
            }

            return [
                'zone' => 'bali_regional',
                'zone_label' => 'Luar Denpasar (Bali)',
                'options' => [
                    'standard' => [
                        'method' => 'standard',
                        'courier' => 'Kurir Yudindo Bali',
                        'service' => 'Pengiriman Regional Bali',
                        'cost' => 25000,
                        'eta' => '1-2 hari kerja',
                        'label' => 'Kurir Yudindo Regional Bali',
                    ],
                    'express' => [
                        'method' => 'express',
                        'courier' => 'Kurir Yudindo Express',
                        'service' => 'Express + Instalasi Teknisi',
                        'cost' => 75000,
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
                'options' => [
                    'standard' => [
                        'method' => 'standard',
                        'courier' => 'JNE Reguler',
                        'service' => 'JNE Reguler (Asuransi)',
                        'cost' => 45000,
                        'eta' => '2-4 hari kerja',
                        'label' => 'JNE Reguler',
                    ],
                    'express' => [
                        'method' => 'express',
                        'courier' => 'J&T Express',
                        'service' => 'J&T Express Prioritas',
                        'cost' => 85000,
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
                'options' => [
                    'standard' => [
                        'method' => 'standard',
                        'courier' => 'JNE Reguler',
                        'service' => 'JNE Reguler Kargo Udara',
                        'cost' => 95000,
                        'eta' => '4-7 hari kerja',
                        'label' => 'JNE Reguler (Indonesia Timur)',
                    ],
                    'express' => [
                        'method' => 'express',
                        'courier' => 'J&T Express',
                        'service' => 'J&T Express Udara',
                        'cost' => 150000,
                        'eta' => '3-4 hari kerja',
                        'label' => 'J&T Express Udara',
                    ],
                ],
            ];
        }

        return [
            'zone' => 'sumatera_kalimantan_sulawesi',
            'zone_label' => 'Sumatera, Kalimantan & Sulawesi',
            'options' => [
                'standard' => [
                    'method' => 'standard',
                    'courier' => 'JNE Reguler',
                    'service' => 'JNE Reguler Nasional',
                    'cost' => 65000,
                    'eta' => '3-5 hari kerja',
                    'label' => 'JNE Reguler Nasional',
                ],
                'express' => [
                    'method' => 'express',
                    'courier' => 'SiCepat BEST',
                    'service' => 'SiCepat BEST Prioritas',
                    'cost' => 115000,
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
    public function resolveOption(?string $province, ?string $city, ?string $method = 'standard'): array
    {
        $quote = $this->quote($province, $city);
        $key = $method === 'express' ? 'express' : 'standard';

        return $quote['options'][$key];
    }
}
