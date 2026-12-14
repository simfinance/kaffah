@extends('layouts.admin')

@section('title', 'Katalog')
@section('page-heading', 'Katalog')

@section('content')
<div class="mb-8">
    <p class="text-sm text-gray-500">Kelola katalog produk fashion Kaffah Store. Buku tetap ditampilkan melalui etalase publik tersendiri.</p>
</div>

<div class="bg-white rounded-2xl border border-gray-200 p-8 sm:p-10 text-center shadow-sm">
    <div class="w-14 h-14 mx-auto rounded-2xl bg-yellow-50 text-yellow-700 flex items-center justify-center">
        <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M4 5h7v6H4zM13 5h7v6h-7zM4 13h7v6H4zM13 13h7v6h-7z" />
        </svg>
    </div>
    <h2 class="mt-5 text-xl font-bold text-gray-900">Katalog produk fashion</h2>
    <p class="mt-2 max-w-lg mx-auto text-sm leading-relaxed text-gray-500">Halaman pengelolaan produk fashion akan disiapkan pada tahap berikutnya. Tidak ada pengelolaan stok dalam modul ini.</p>
    <span class="inline-flex mt-6 px-4 py-2 rounded-full bg-yellow-50 text-yellow-800 text-xs font-bold">Kerangka halaman siap</span>
</div>
@endsection
