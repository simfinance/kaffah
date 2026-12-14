@extends('layouts.app')

@section('title', 'Kaffah Store - Busana Muslimah dan Buku')

@section('content')
<section class="bg-yellow-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 md:py-24">
        <div class="max-w-2xl">
            <p class="text-sm font-bold tracking-widest uppercase text-yellow-700">Kaffah Store</p>
            <h1 class="mt-4 text-4xl md:text-6xl font-extrabold leading-tight text-gray-900">Temukan yang terbaik untuk menemani harimu.</h1>
            <p class="mt-5 text-lg text-gray-600">Busana muslimah pilihan, layanan jahit, dan bacaan penuh makna dalam satu tempat.</p>
            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ route('catalog.fashion') }}" class="inline-flex px-6 py-3 rounded-xl bg-gray-900 text-white font-semibold hover:bg-gray-700">Jelajahi Katalog</a>
                <a href="{{ route('catalog.books') }}" class="inline-flex px-6 py-3 rounded-xl bg-white text-gray-900 font-semibold border border-gray-200 hover:border-yellow-400">Lihat Etalase Buku</a>
            </div>
        </div>
    </div>
</section>

<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
    <div class="flex items-end justify-between mb-6">
        <div>
            <p class="text-sm font-semibold text-yellow-700">Pilihan Kaffah</p>
            <h2 class="text-2xl font-bold text-gray-900 mt-1">Katalog Fashion</h2>
        </div>
        <a href="{{ route('catalog.fashion') }}" class="text-sm font-semibold text-yellow-700">Lihat semua</a>
    </div>
    @if ($fashionProducts->isEmpty())
        <div class="rounded-2xl border border-dashed border-gray-300 bg-white p-10 text-center text-gray-500">Produk fashion akan segera hadir.</div>
    @else
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            @foreach ($fashionProducts as $product)
                <article class="bg-white rounded-2xl border border-gray-100 overflow-hidden">
                    <div class="aspect-w-1 aspect-h-1 bg-gray-100">
                        @if ($product->cover_image)
                            <img src="{{ asset('storage/' . $product->cover_image) }}" alt="{{ $product->name }}" class="w-full h-48 object-cover">
                        @else
                            <div class="h-48 flex items-center justify-center text-gray-300 text-sm">Foto produk</div>
                        @endif
                    </div>
                    <div class="p-4">
                        <h3 class="font-semibold text-gray-900">{{ $product->name }}</h3>
                        <p class="mt-2 font-bold text-yellow-700">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                    </div>
                </article>
            @endforeach
        </div>
    @endif
</section>

<section class="bg-gray-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 flex flex-col md:flex-row md:items-center md:justify-between">
        <div>
            <p class="text-yellow-400 text-sm font-semibold">Bacaan pilihan</p>
            <h2 class="mt-2 text-2xl font-bold text-white">Etalase Buku</h2>
            <p class="mt-2 text-gray-300">Temukan buku pilihan beserta informasi harganya.</p>
        </div>
        <a href="{{ route('catalog.books') }}" class="mt-6 md:mt-0 inline-flex px-6 py-3 rounded-xl bg-yellow-400 text-gray-900 font-bold">Jelajahi Buku</a>
    </div>
</section>
@endsection
