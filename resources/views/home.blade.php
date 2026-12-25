@extends('layouts.app')

@section('title', 'Yudindo Elektrik — Solusi Elektronik Hunian & Kerja')
@section('meta_description', 'Yudindo Elektrik menyediakan AC, Smart TV, perangkat audio, dan perangkat kerja dengan garansi resmi, instalasi rapi, serta konsultasi AI.')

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
