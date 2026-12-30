@extends('errors.layout')

@section('code', '404')
@section('title', 'Halaman Tidak Ditemukan')
@section('eyebrow_id', '404 · Tidak Ditemukan')
@section('eyebrow_en', '404 · Page Not Found')
@section('heading_id', 'Halaman atau produk yang Anda cari ')
@section('heading_en', 'The page or product you requested ')
@section('heading_accent_id', 'tidak ditemukan.')
@section('heading_accent_en', 'could not be found.')
@section('message_id', 'Tautan mungkin sudah diperbarui, produk telah berganti stok, atau alamat URL keliru. Silakan kembali ke beranda atau telusuri koleksi perangkat terbaru kami di katalog.')
@section('message_en', 'The link may have moved, the product may no longer be listed, or the URL was typed incorrectly. Return to the homepage or browse our latest electronics catalog.')

@section('icon')
    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <circle cx="11" cy="11" r="8" />
        <path d="m21 21-4.3-4.3" />
        <path d="M8.5 8.5 13.5 13.5" />
        <path d="m13.5 8.5-5 5" />
    </svg>
@endsection
