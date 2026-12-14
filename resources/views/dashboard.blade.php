@extends('layouts.app')

@section('title', 'Dashboard - Kaffah Store')

@section('content')
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
        <div>
            <p class="text-sm font-semibold text-yellow-700">Ringkasan usaha</p>
            <h1 class="mt-1 text-3xl font-extrabold text-gray-900">Dashboard</h1>
            <p class="mt-2 text-gray-500">Halo, {{ auth()->user()->name }}. Berikut aktivitas Kaffah Store.</p>
        </div>
        <form method="POST" action="{{ route('logout') }}" class="mt-4 sm:mt-0">
            @csrf
            <button type="submit" class="px-4 py-2 rounded-xl border border-gray-200 text-sm font-semibold hover:bg-white">Keluar</button>
        </form>
    </div>

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mt-8">
        <div class="bg-white rounded-2xl border border-gray-100 p-5">
            <p class="text-sm text-gray-500">Jahitan aktif</p>
            <p class="mt-2 text-3xl font-extrabold text-gray-900">{{ number_format($summary['tailoring_active']) }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-gray-100 p-5">
            <p class="text-sm text-gray-500">Pesanan hari ini</p>
            <p class="mt-2 text-3xl font-extrabold text-gray-900">{{ number_format($summary['orders_today']) }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-gray-100 p-5">
            <p class="text-sm text-gray-500">Produk fashion</p>
            <p class="mt-2 text-3xl font-extrabold text-gray-900">{{ number_format($summary['fashion_products']) }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-gray-100 p-5">
            <p class="text-sm text-gray-500">Buku</p>
            <p class="mt-2 text-3xl font-extrabold text-gray-900">{{ number_format($summary['book_products']) }}</p>
        </div>
    </div>

    <div class="grid lg:grid-cols-2 gap-6 mt-8">
        <div class="bg-white rounded-2xl border border-gray-100 p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="font-bold text-gray-900">Pesanan terbaru</h2>
                <a href="#" class="text-sm font-semibold text-yellow-700">Modul Order</a>
            </div>
            @forelse ($latestOrders as $order)
                <div class="py-3 border-t border-gray-100 flex items-center justify-between">
                    <div>
                        <p class="font-semibold text-sm">{{ $order->order_number }}</p>
                        <p class="text-xs text-gray-500">{{ $order->customer_name ?: 'Pelanggan umum' }}</p>
                    </div>
                    <p class="text-sm font-bold">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</p>
                </div>
            @empty
                <p class="py-6 text-sm text-gray-500">Belum ada pesanan.</p>
            @endforelse
        </div>

        <div class="bg-white rounded-2xl border border-gray-100 p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="font-bold text-gray-900">Pesanan jahit terbaru</h2>
                <a href="#" class="text-sm font-semibold text-yellow-700">Modul Tailoring</a>
            </div>
            @forelse ($latestTailoring as $order)
                <div class="py-3 border-t border-gray-100 flex items-center justify-between">
                    <div>
                        <p class="font-semibold text-sm">{{ $order->order_number }}</p>
                        <p class="text-xs text-gray-500">{{ $order->customer_name }}</p>
                    </div>
                    <span class="text-xs rounded-full bg-yellow-50 text-yellow-800 px-3 py-1">{{ str_replace('_', ' ', $order->status) }}</span>
                </div>
            @empty
                <p class="py-6 text-sm text-gray-500">Belum ada pesanan jahit.</p>
            @endforelse
        </div>
    </div>
</section>
@endsection
