@extends('layouts.admin')

@section('title', 'Order')
@section('page-heading', 'Order')

@section('content')
<div class="mb-8">
    <p class="text-sm text-gray-500">Kelola transaksi, pembayaran, dan invoice Kaffah Store.</p>
</div>

<div class="bg-white rounded-2xl border border-gray-200 p-8 sm:p-10 text-center shadow-sm">
    <div class="w-14 h-14 mx-auto rounded-2xl bg-yellow-50 text-yellow-700 flex items-center justify-center">
        <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M7 4h10l2 3v13H5V7l2-3zM8 10h8M8 14h8M8 18h4" />
        </svg>
    </div>
    <h2 class="mt-5 text-xl font-bold text-gray-900">Pusat transaksi</h2>
    <p class="mt-2 max-w-lg mx-auto text-sm leading-relaxed text-gray-500">Daftar order, pembayaran, dan invoice akan dikelola dari halaman ini. Modul akan dibangun setelah alur Tailoring diselesaikan.</p>
    <span class="inline-flex mt-6 px-4 py-2 rounded-full bg-yellow-50 text-yellow-800 text-xs font-bold">Kerangka halaman siap</span>
</div>
@endsection
