@extends('layouts.app')

@section('title', 'AETHER Electronics — Curated Technology')
@section('meta_description', 'AETHER Electronics — toko elektronik kurasi untuk audio, komputasi, smart home, dan aksesori premium di Indonesia.')

@section('content')
    @include('sections.hero')
    @include('sections.stacking-showcase')
    @include('sections.product-grid')
    @include('sections.brand-values')
    @include('sections.store-locations')
@endsection
