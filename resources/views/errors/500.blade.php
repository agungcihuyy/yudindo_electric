@extends('errors.layout')

@section('code', '500')
@section('title', 'Gangguan Server Sementara')
@section('eyebrow_id', '500 · Gangguan Server')
@section('eyebrow_en', '500 · Server Error')
@section('heading_id', 'Terjadi gangguan sementara di ')
@section('heading_en', 'We ran into a temporary ')
@section('heading_accent_id', 'sistem kami.')
@section('heading_accent_en', 'server issue.')
@section('message_id', 'Kami mohon maaf atas ketidaknyamanan ini. Silakan coba muat ulang beberapa saat lagi, atau hubungi kami lewat WhatsApp jika Anda sedang memproses pesanan.')
@section('message_en', 'We apologize for the inconvenience. Please try refreshing in a moment, or reach out via WhatsApp if you need help with an active order.')

@section('icon')
    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M13 2 3 14h9l-1 8 10-12h-9l1-8z" />
    </svg>
@endsection
