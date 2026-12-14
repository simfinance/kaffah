@extends('layouts.admin')

@section('title', 'Tailoring')
@section('page-heading', 'Tailoring')

@section('content')
<div class="mb-8">
    <p class="text-sm text-gray-500">Kelola pelanggan, ukuran, dan proses pengerjaan jahitan dalam satu tempat.</p>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5">
    <a href="#" class="block bg-white rounded-2xl border border-gray-200 p-6 shadow-sm hover:shadow-md transition">
        <div class="w-12 h-12 rounded-xl bg-yellow-50 text-yellow-700 flex items-center justify-center">
            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 4l6 4 6-4 3 5-4 2v9H7v-9L3 9l3-5zM9 20v-5h6v5" />
            </svg>
        </div>
        <h2 class="mt-5 text-lg font-bold text-gray-900">Data PO Jahit</h2>
        <p class="mt-2 text-sm leading-relaxed text-gray-500">Catat pesanan jahit, data pelanggan, detail pesanan, dan target penyelesaian.</p>
        <span class="inline-flex mt-5 text-sm font-semibold text-yellow-700">Segera dikerjakan <span class="ml-2">→</span></span>
    </a>

    <div class="bg-white rounded-2xl border border-gray-200 p-6">
        <div class="w-12 h-12 rounded-xl bg-gray-100 text-gray-500 flex items-center justify-center">
            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M16 19h5v-1a4 4 0 00-5-3.87M16 19H8m8 0v-1a4 4 0 00-8 0v1m8-10a4 4 0 11-8 0 4 4 0 018 0zm5 2a3 3 0 10-3-3" />
            </svg>
        </div>
        <h2 class="mt-5 text-lg font-bold text-gray-900">Data Pelanggan</h2>
        <p class="mt-2 text-sm leading-relaxed text-gray-500">Akses informasi pelanggan dan riwayat layanan jahitan.</p>
        <span class="inline-flex mt-5 text-sm font-semibold text-gray-400">Belum tersedia</span>
    </div>

    <div class="bg-white rounded-2xl border border-gray-200 p-6">
        <div class="w-12 h-12 rounded-xl bg-gray-100 text-gray-500 flex items-center justify-center">
            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 19V5m0 14h16M8 15l3-4 3 2 5-6" />
            </svg>
        </div>
        <h2 class="mt-5 text-lg font-bold text-gray-900">Status Pengerjaan</h2>
        <p class="mt-2 text-sm leading-relaxed text-gray-500">Pantau tahapan pengerjaan setiap pesanan jahit.</p>
        <span class="inline-flex mt-5 text-sm font-semibold text-gray-400">Belum tersedia</span>
    </div>
</div>
@endsection
