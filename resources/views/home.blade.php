@extends('layouts.app')

@section('title', 'Yudindo Elektrik — Solusi Elektronik Hunian & Kerja')
@section('meta_description', 'Yudindo Elektrik menyediakan AC, Smart TV, perangkat audio, dan perangkat kerja dengan garansi resmi, instalasi rapi, serta konsultasi AI.')

@section('content')
    <x-hero curve-fill="#112428" />
    <x-our-story />
    <x-catalog :products="$products" />
    @include('sections.stacking-showcase')
    @include('sections.brand-values')
    @include('sections.store-locations')
@endsection
