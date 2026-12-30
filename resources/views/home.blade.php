@extends('layouts.app')

@section('title', 'Yudindo Elektrik — Solusi Elektronik Hunian & Kerja')
@section('meta_description', 'Yudindo Elektrik menyediakan AC, Smart TV, perangkat audio, dan perangkat kerja dengan garansi resmi, instalasi rapi, serta konsultasi AI.')
@section('og_image', asset('images/yudindo-logo.png'))

@php
    $storeStructuredData = [
        '@context' => 'https://schema.org',
        '@type' => 'ElectronicsStore',
        'name' => 'Yudindo Elektrik',
        'description' => 'Toko elektronik terpercaya di Pedungan, Denpasar Selatan — menyediakan kipas angin, lampu LED, perangkat rumah tangga, dan solusi kerja modern bergaransi resmi.',
        'url' => route('home'),
        'logo' => asset('images/yudindo-logo.png'),
        'image' => asset('images/yudindo-logo.png'),
        'telephone' => '+'.config('yudindo.brand.whatsapp', '6282115668611'),
        'email' => config('yudindo.brand.email', 'hello@yudindoelektrik.co.id'),
        'priceRange' => 'Rp',
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => 'Jl. Pulau Belitung, Pedungan',
            'addressLocality' => 'Denpasar Selatan',
            'addressRegion' => 'Bali',
            'addressCountry' => 'ID',
        ],
        'openingHoursSpecification' => [
            [
                '@type' => 'OpeningHoursSpecification',
                'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Friday', 'Saturday', 'Sunday'],
                'opens' => '16:00',
                'closes' => '23:00',
            ],
        ],
    ];
@endphp

@push('structured_data')
    <script type="application/ld+json">{!! json_encode($storeStructuredData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@section('content')
    <div class="isolate overflow-x-clip">
        <x-hero />
        <x-our-story />
        <x-catalog :products="$products" :reviews="$productReviews ?? []" />
        <x-brand-partners />
        <x-why-choose-us />
        <x-reviews />
        <x-special-offers />
        <x-faq />
        <x-location-map />
    </div>
@endsection
