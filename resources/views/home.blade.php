@extends('layouts.app')

@section('title', 'Yudindo Elektrik — Solusi Elektronik Hunian & Kerja')
@section('meta_description', 'Yudindo Elektrik menyediakan AC, Smart TV, perangkat audio, dan perangkat kerja dengan garansi resmi, instalasi rapi, serta konsultasi AI.')

@section('content')
    <x-hero />
    <x-our-story />
    <x-catalog />
    <x-why-choose-us />
    @include('sections.stacking-showcase')
    @include('sections.brand-values')
    @include('sections.store-locations')
@endsection
