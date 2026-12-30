@extends('errors.layout')

@section('code', '403')
@section('title', 'Akses Dibatasi')
@section('eyebrow_id', '403 · Akses Ditolak')
@section('eyebrow_en', '403 · Access Restricted')
@section('heading_id', 'Anda tidak memiliki izin untuk membuka ')
@section('heading_en', 'You do not have permission to open ')
@section('heading_accent_id', 'halaman ini.')
@section('heading_accent_en', 'this page.')
@section('message_id', 'Halaman ini hanya dapat diakses oleh akun atau peran yang berwenang. Jika Anda merasa ini sebuah kekeliruan, silakan masuk kembali atau hubungi tim Yudindo Elektrik.')
@section('message_en', 'This area is restricted to authorized accounts or roles. If you believe this is a mistake, please sign in again or contact the Yudindo Elektrik team.')

@section('icon')
    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <rect width="18" height="11" x="3" y="11" rx="2" ry="2" />
        <path d="M7 11V7a5 5 0 0 1 10 0v4" />
    </svg>
@endsection
