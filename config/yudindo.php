<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Yudindo Elektrik Editorial Content
    |--------------------------------------------------------------------------
    |
    | Static catalog and storytelling content for the UI-first phase. The
    | shape is intentionally close to the future Eloquent resources, so the
    | data can be moved into models and seeders without changing the views.
    |
    */

    'brand' => [
        'name' => 'Yudindo Elektrik',
        'announcement' => 'Baru • Tanya Rekomendasi Produk via AI',
        'whatsapp' => '6282115668611',
        'whatsapp_display' => '082115668611',
        'email' => 'hello@yudindoelektrik.co.id',
        'founded' => '1996',
    ],

    /*
    |--------------------------------------------------------------------------
    | Admin Dashboard Credentials
    |--------------------------------------------------------------------------
    |
    | The dashboard is database-free, so the single admin account is verified
    | against these values instead of an Eloquent user. Override the password
    | through the environment when this demo is exposed beyond local use.
    |
    */

    'admin' => [
        'name' => env('YUDINDO_ADMIN_NAME', 'Admin Yudindo'),
        'email' => env('YUDINDO_ADMIN_EMAIL', 'admin@yudindo.id'),
        'password' => env('YUDINDO_ADMIN_PASSWORD', 'yudindo2026'),
    ],

    'staff' => [
        'name' => env('YUDINDO_STAFF_NAME', 'Pegawai Yudindo'),
        'email' => env('YUDINDO_STAFF_EMAIL', 'pegawai@yudindo.id'),
        'password' => env('YUDINDO_STAFF_PASSWORD', 'pegawai2026'),
    ],

    'hero' => [
        'prompts' => [
            'Kipas angin',
            'Lampu LED',
            'Baterai AA',
        ],
        'cards' => [
            [
                'image' => 'https://images.unsplash.com/photo-1593359677879-a4bb92f829d1?auto=format&fit=crop&w=700&q=80',
                'alt' => 'Smart TV di ruang keluarga modern',
                'caption' => 'Smart Entertainment',
                'rotate' => '-6',
            ],
            [
                'image' => 'https://images.unsplash.com/photo-1581092160607-ee22621dd758?auto=format&fit=crop&w=700&q=80',
                'alt' => 'Teknisi memasang perangkat elektronik rumah',
                'caption' => 'Instalasi Rapi',
                'rotate' => '5',
            ],
            [
                'image' => 'https://images.unsplash.com/photo-1517336714731-489689fd1ca8?auto=format&fit=crop&w=700&q=80',
                'alt' => 'Laptop untuk kerja produktif',
                'caption' => 'Workspace & Productivity',
                'rotate' => '6',
            ],
            [
                'image' => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?auto=format&fit=crop&w=700&q=80',
                'alt' => 'Headphone audio high fidelity',
                'caption' => 'Audio Hi-Fi',
                'rotate' => '-5',
            ],
        ],
    ],

    'pillars' => [
        [
            'eyebrow' => '01 · Home Living',
            'title' => 'Home Appliances & Pendingin Ruangan',
            'description' => 'AC inverter, kulkas, dan mesin cuci hemat daya untuk hunian yang nyaman sepanjang tahun. Kami bantu menentukan kapasitas yang tepat, bukan sekadar yang terbesar.',
            'specs' => ['AC Inverter 1–2 PK', 'Kulkas hemat energi', 'Mesin cuci 8–12 kg'],
            'image' => 'https://images.unsplash.com/photo-1581092160607-ee22621dd758?auto=format&fit=crop&w=1600&q=85',
            'image_alt' => 'Teknisi sedang memasang perangkat elektronik rumah',
            'sort_order' => 1,
        ],
        [
            'eyebrow' => '02 · Entertainment',
            'title' => 'Smart Entertainment & Audio',
            'description' => 'Televisi OLED dan QLED, soundbar, serta perangkat audio hi-fi yang menghadirkan pengalaman menonton dan mendengar yang lebih hidup di rumah.',
            'specs' => ['OLED & QLED 4K', 'Soundbar 2.1 / 5.1', 'Audio hi-fi'],
            'image' => 'https://images.unsplash.com/photo-1593359677879-a4bb92f829d1?auto=format&fit=crop&w=1600&q=85',
            'image_alt' => 'Televisi pintar di ruang keluarga',
            'sort_order' => 2,
        ],
        [
            'eyebrow' => '03 · Productivity',
            'title' => 'Workspace & Productivity',
            'description' => 'Monitor, laptop, perangkat jaringan, dan aksesori kerja yang dipilih agar meja kerja tetap rapi, cepat, dan nyaman dipakai seharian.',
            'specs' => ['Monitor & laptop', 'Jaringan Wi-Fi 6', 'Aksesori ergonomis'],
            'image' => 'https://images.unsplash.com/photo-1497366754035-f200968a6e72?auto=format&fit=crop&w=1600&q=85',
            'image_alt' => 'Meja kerja modern dengan laptop dan monitor',
            'sort_order' => 3,
        ],
        [
            'eyebrow' => '04 · Service',
            'title' => 'Garansi Resmi & Layanan Purna Jual Yudindo',
            'description' => 'Produk 100% original, instalasi rapi oleh tim berpengalaman, dan dukungan teknisi yang siap membantu selama masa garansi resmi berlaku.',
            'specs' => ['100% produk original', 'Instalasi rapi', 'Dukungan teknisi'],
            'image' => 'https://images.unsplash.com/photo-1558002038-1055907df827?auto=format&fit=crop&w=1600&q=85',
            'image_alt' => 'Teknisi memeriksa perangkat elektronik',
            'sort_order' => 4,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Produk Katalog
    |--------------------------------------------------------------------------
    |
    | Satu sumber data untuk kartu katalog di beranda dan rekomendasi
    | Yudindo AI Advisor. Gambar disimpan relatif agar aman saat config
    | di-cache; komponen katalog yang mengubahnya menjadi URL asset().
    |
    */

    'products' => [
        [
            'sku' => 'FAN-KRB-001',
            'name' => 'Kipas Angin Krisbow',
            'slug' => 'kipas-angin-krisbow',
            'category' => 'pendingin',
            'category_label' => 'Pendingin',
            'brand' => 'Krisbow',
            'price' => 450000,
            'original_price' => 530000,
            'discount_label' => 'HEMAT 15%',
            'service_badge' => 'Siap Kirim',
            'rating' => 5.0,
            'reviews_count' => 0,
            'variants' => [
                ['label' => '16 Inch', 'price' => 450000, 'original_price' => 530000],
                ['label' => '18 Inch', 'price' => 540000, 'original_price' => 635000],
            ],
            'default_variant_index' => 0,
            'description' => 'Kipas angin Krisbow dengan desain modern untuk membantu menjaga sirkulasi udara dan kenyamanan ruangan.',
            'specs' => ['Desain modern', 'Sirkulasi udara optimal', 'Pengaturan kecepatan', 'Penggunaan praktis'],
            'stock_status' => 'in_stock',
            'stock_note' => 'Tersedia di gerai.',
            'image' => 'images/catalog/kipas1.jpeg',
            'tag' => 'TERLARIS',
            'highlight' => 'KRISBOW',
            'sort_order' => 1,
        ],
        [
            'sku' => 'FAN-STD-002',
            'name' => 'Kipas Angin TD',
            'slug' => 'kipas-angin-td',
            'category' => 'pendingin',
            'category_label' => 'Pendingin',
            'brand' => 'Generic',
            'price' => 250000,
            'original_price' => 290000,
            'discount_label' => 'HEMAT 14%',
            'service_badge' => 'Siap Kirim',
            'rating' => 5.0,
            'reviews_count' => 0,
            'variants' => [
                ['label' => '12 Inch', 'price' => 250000, 'original_price' => 290000],
                ['label' => '16 Inch', 'price' => 320000, 'original_price' => 375000],
            ],
            'default_variant_index' => 0,
            'description' => 'Kipas angin untuk kebutuhan rumah tangga dengan desain sederhana dan pengaturan kecepatan yang praktis.',
            'specs' => ['Pengaturan kecepatan', 'Desain praktis', 'Mudah digunakan', 'Cocok untuk rumah'],
            'stock_status' => 'in_stock',
            'stock_note' => 'Tersedia di gerai.',
            'image' => 'images/catalog/IMG_0175.jpg',
            'tag' => 'PILIHAN',
            'highlight' => 'HOME FAN',
            'sort_order' => 2,
        ],
        [
            'sku' => 'BAT-TKN-003',
            'name' => 'Teknox Baterai AA',
            'slug' => 'teknox-baterai-aa',
            'category' => 'energy',
            'category_label' => 'Energy',
            'brand' => 'Teknox',
            'price' => 26500,
            'original_price' => 32000,
            'discount_label' => 'HEMAT 17%',
            'service_badge' => 'Garansi Resmi',
            'rating' => 5.0,
            'reviews_count' => 0,
            'variants' => [
                ['label' => 'Isi 4', 'price' => 26500, 'original_price' => 32000],
                ['label' => 'Isi 8', 'price' => 49000, 'original_price' => 59000],
            ],
            'default_variant_index' => 0,
            'description' => 'Baterai Teknox untuk mendukung kebutuhan daya berbagai perangkat elektronik sehari-hari.',
            'specs' => ['Merek Teknox', 'Praktis digunakan', 'Untuk perangkat elektronik', 'Kemasan ekonomis'],
            'stock_status' => 'in_stock',
            'stock_note' => 'Tersedia di gerai.',
            'image' => 'images/catalog/teknok.jpg',
            'tag' => 'PRODUK UNGGULAN',
            'highlight' => 'TEKNOX AA',
            'sort_order' => 3,
        ],
        [
            'sku' => 'CBL-KUN-004',
            'name' => 'Kabel Roll Terminal Kuningan',
            'slug' => 'kabel-roll-terminal-kuningan',
            'category' => 'workspace',
            'category_label' => 'Workspace',
            'brand' => 'Generic',
            'price' => 185000,
            'original_price' => 220000,
            'discount_label' => 'HEMAT 16%',
            'service_badge' => 'Garansi Resmi',
            'rating' => 5.0,
            'reviews_count' => 0,
            'variants' => [
                ['label' => '10 Meter', 'price' => 185000, 'original_price' => 220000],
                ['label' => '15 Meter', 'price' => 235000, 'original_price' => 280000],
            ],
            'default_variant_index' => 0,
            'description' => 'Kabel roll dengan terminal kuningan untuk membantu kebutuhan sambungan listrik berbagai perangkat.',
            'specs' => ['Terminal kuningan', 'Kabel gulung', 'Praktis digunakan', 'Untuk kebutuhan listrik'],
            'stock_status' => 'in_stock',
            'stock_note' => 'Tersedia di gerai.',
            'image' => 'images/catalog/stopkontak.jpg',
            'tag' => 'PILIHAN',
            'highlight' => 'TERMINAL KUNINGAN',
            'sort_order' => 4,
        ],
        [
            'sku' => 'LMP-PHL-005',
            'name' => 'Lampu Philips LED',
            'slug' => 'lampu-philips-led',
            'category' => 'penerangan',
            'category_label' => 'Pencahayaan',
            'brand' => 'Philips',
            'price' => 45000,
            'original_price' => 54000,
            'discount_label' => 'HEMAT 17%',
            'service_badge' => 'Garansi Resmi',
            'rating' => 5.0,
            'reviews_count' => 0,
            'variants' => [
                ['label' => '9W', 'price' => 45000, 'original_price' => 54000],
                ['label' => '12W', 'price' => 58000, 'original_price' => 69000],
            ],
            'default_variant_index' => 0,
            'description' => 'Lampu LED Philips untuk kebutuhan pencahayaan rumah dan ruangan dengan desain praktis.',
            'specs' => ['Teknologi LED', 'Merek Philips', 'Konsumsi energi efisien', 'Pemasangan praktis'],
            'stock_status' => 'in_stock',
            'stock_note' => 'Tersedia di gerai.',
            'image' => 'images/catalog/phlips.jpg',
            'tag' => 'TERLARIS',
            'highlight' => 'PHILIPS LED',
            'sort_order' => 5,
        ],
        [
            'sku' => 'LMP-ORN-006',
            'name' => 'Lampu Orenchi',
            'slug' => 'lampu-orenchi',
            'category' => 'penerangan',
            'category_label' => 'Pencahayaan',
            'brand' => 'Orenchi',
            'price' => 35000,
            'original_price' => 42000,
            'discount_label' => 'HEMAT 17%',
            'service_badge' => 'Siap Kirim',
            'rating' => 5.0,
            'reviews_count' => 0,
            'variants' => [
                ['label' => '9W', 'price' => 35000, 'original_price' => 42000],
                ['label' => '15W', 'price' => 49000, 'original_price' => 59000],
            ],
            'default_variant_index' => 0,
            'description' => 'Lampu Orenchi untuk memenuhi kebutuhan pencahayaan rumah, toko, maupun ruang kerja.',
            'specs' => ['Merek Orenchi', 'Pencahayaan ruangan', 'Desain praktis', 'Mudah dipasang'],
            'stock_status' => 'in_stock',
            'stock_note' => 'Tersedia di gerai.',
            'image' => 'images/catalog/oernchi.jpg',
            'tag' => 'PILIHAN',
            'highlight' => 'ORENCHI',
            'sort_order' => 6,
        ],
    ],

    'locations' => [
        [
            'name' => 'Yudindo Elektrik Jakarta Pusat',
            'address' => 'Jl. Gunung Sahari No. 72',
            'city' => 'Jakarta Pusat',
            'phone' => '+62 21 3456 7890',
            'maps_url' => 'https://maps.google.com/?q=Gunung+Sahari+Jakarta',
            'opening_hours' => 'Senin–Minggu, 09.00–20.00',
            'sort_order' => 1,
        ],
        [
            'name' => 'Yudindo Elektrik Bandung',
            'address' => 'Jl. Dago No. 118, Coblong',
            'city' => 'Bandung',
            'phone' => '+62 22 420 1188',
            'maps_url' => 'https://maps.google.com/?q=Jl+Dago+Bandung',
            'opening_hours' => 'Senin–Sabtu, 09.00–19.00',
            'sort_order' => 2,
        ],
        [
            'name' => 'Yudindo Elektrik Surabaya',
            'address' => 'Jl. Tunjungan No. 45',
            'city' => 'Surabaya',
            'phone' => '+62 31 567 8890',
            'maps_url' => 'https://maps.google.com/?q=Tunjungan+Surabaya',
            'opening_hours' => 'Senin–Sabtu, 09.00–19.00',
            'sort_order' => 3,
        ],
    ],

    'brands' => [
        'Daikin',
        'Samsung',
        'LG',
        'Panasonic',
        'Sony',
        'JBL',
        'Apple',
        'Logitech',
    ],

];
