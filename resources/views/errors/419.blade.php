@extends('errors.layout')

@section('code', '419')
@section('title', 'Sesi Halaman Kedaluwarsa')
@section('eyebrow_id', '419 · Sesi Kedaluwarsa')
@section('eyebrow_en', '419 · Session Expired')
@section('heading_id', 'Sesi formulir Anda telah ')
@section('heading_en', 'Your page session has ')
@section('heading_accent_id', 'kedaluwarsa.')
@section('heading_accent_en', 'expired.')
@section('message_id', 'Demi keamanan transaksi dan akun Anda, token formulir otomatis kedaluwarsa setelah beberapa saat tidak aktif. Muat ulang halaman lalu kirim ulang permintaan Anda.')
@section('message_en', 'To keep your account and checkout secure, form tokens automatically expire after inactivity. Refresh the page and try submitting your request again.')

@section('primary_action')
    <button
        type="button"
        onclick="window.location.reload()"
        class="inline-flex cursor-pointer items-center justify-center gap-2 rounded-full bg-[#112428] px-6 py-3 text-xs font-bold text-white shadow-sm transition-colors hover:bg-[#0E8A80] dark:bg-[#0E8A80] dark:hover:bg-[#14B8A6] sm:text-sm"
    >
        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8" />
            <path d="M3 3v5h5" />
        </svg>
        <span data-i18n data-id="Muat Ulang Halaman" data-en="Refresh Page">Muat Ulang Halaman</span>
    </button>
@endsection

@section('icon')
    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <circle cx="12" cy="12" r="10" />
        <polyline points="12 6 12 12 16 14" />
    </svg>
@endsection
