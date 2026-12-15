@extends('layouts.admin')

@section('title', 'Setting')
@section('page-heading', 'Setting')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="mb-8">
        <p class="text-xs font-bold tracking-widest text-yellow-700 uppercase">PREFERENCES</p>
        <h2 class="mt-2 text-3xl font-bold text-gray-900" style="font-family: var(--kf-serif);">Pengaturan Kaffah</h2>
        <p class="mt-2 text-sm text-gray-500">Kelola konfigurasi aplikasi dan layanan yang terhubung.</p>
    </div>

    <a href="{{ route('settings.telegram') }}" class="flex items-center justify-between p-5 mb-4 bg-white border border-yellow-200 rounded-2xl shadow-sm hover:shadow-md transition">
        <div class="flex items-center min-w-0">
            <span class="flex items-center justify-center flex-none w-12 h-12 text-yellow-700 bg-yellow-50 rounded-xl">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 4L10 14m11-10l-7 17-4-7-7-4 17-6z" />
                </svg>
            </span>
            <span class="ml-4 min-w-0">
                <strong class="block text-sm font-bold text-gray-900">Integrasi Telegram</strong>
                <span class="block mt-1 text-xs text-gray-500">Daftarkan, periksa, atau lepaskan webhook Kaffah Admin Bot.</span>
            </span>
        </div>
        <span class="ml-4 text-yellow-700" aria-hidden="true">→</span>
    </a>
</div>
@endsection
