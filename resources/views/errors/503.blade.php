@extends('errors.layout')

@section('code', '503')
@section('title', 'Sedang Dalam Pemeliharaan')
@section('eyebrow_id', '503 · Pemeliharaan Berkala')
@section('eyebrow_en', '503 · Scheduled Maintenance')
@section('heading_id', 'Yudindo Elektrik sedang ')
@section('heading_en', 'Yudindo Elektrik is currently ')
@section('heading_accent_id', 'disegarkan.')
@section('heading_accent_en', 'under maintenance.')
@section('message_id', 'Kami sedang melakukan pembaruan layanan agar pengalaman belanja dan konsultasi Anda makin cepat. Silakan kembali beberapa menit lagi atau hubungi gerai kami melalui WhatsApp.')
@section('message_en', 'We are updating our systems to make shopping and consultation even faster. Please check back in a few minutes or message our store on WhatsApp.')

@section('icon')
    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z" />
    </svg>
@endsection
