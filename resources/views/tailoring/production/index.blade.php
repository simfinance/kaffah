@extends('layouts.admin')

@section('title', 'Status Pengerjaan')
@section('page-heading', 'Status Pengerjaan')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-xs font-extrabold tracking-widest text-yellow-700">KAFFAH ATELIER / PRODUCTION</p>
            <h2 class="mt-2 text-2xl font-extrabold text-gray-900">Pantau Pengerjaan Jahitan</h2>
            <p class="mt-2 text-sm text-gray-500">Perbarui tahap pengerjaan setiap PO hingga selesai.</p>
        </div>
        <a href="{{ route('tailoring.index') }}" class="inline-flex items-center justify-center rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 hover:border-yellow-500">
            Kembali ke Tailoring
        </a>
    </div>

    @if (session('success'))
        <div class="rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm font-semibold text-green-800">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="grid grid-cols-2 gap-3 xl:grid-cols-4">
        <div class="rounded-2xl border border-gray-200 bg-white p-4 shadow-sm">
            <p class="text-xs font-semibold text-gray-500">Total PO</p>
            <p class="mt-2 text-2xl font-extrabold text-gray-900">{{ number_format($summary['total']) }}</p>
        </div>
        <div class="rounded-2xl border border-gray-200 bg-white p-4 shadow-sm">
            <p class="text-xs font-semibold text-gray-500">Sedang dikerjakan</p>
            <p class="mt-2 text-2xl font-extrabold text-yellow-700">{{ number_format($summary['active']) }}</p>
        </div>
        <div class="rounded-2xl border border-gray-200 bg-white p-4 shadow-sm">
            <p class="text-xs font-semibold text-gray-500">Siap diambil</p>
            <p class="mt-2 text-2xl font-extrabold text-blue-700">{{ number_format($summary['ready']) }}</p>
        </div>
        <div class="rounded-2xl border border-gray-200 bg-white p-4 shadow-sm">
            <p class="text-xs font-semibold text-gray-500">Selesai</p>
            <p class="mt-2 text-2xl font-extrabold text-green-700">{{ number_format($summary['completed']) }}</p>
        </div>
    </div>

    <form method="GET" action="{{ route('tailoring.production.index') }}" class="grid grid-cols-1 gap-3 rounded-2xl border border-gray-200 bg-white p-4 shadow-sm sm:grid-cols-3">
        <div class="sm:col-span-2">
            <label for="q" class="mb-1.5 block text-xs font-bold text-gray-600">Cari PO / pelanggan</label>
            <input id="q" name="q" type="search" value="{{ $search }}" placeholder="Nomor PO, nama, atau nomor HP" class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm focus:border-yellow-500 focus:outline-none focus:ring-2 focus:ring-yellow-100">
        </div>
        <div>
            <label for="status" class="mb-1.5 block text-xs font-bold text-gray-600">Filter status</label>
            <select id="status" name="status" class="w-full rounded-xl border border-gray-300 bg-white px-3 py-3 text-sm focus:border-yellow-500 focus:outline-none focus:ring-2 focus:ring-yellow-100">
                <option value="">Semua status</option>
                @foreach ($statuses as $itemStatus)
                    <option value="{{ $itemStatus }}" {{ $selectedStatus === $itemStatus ? 'selected' : '' }}>{{ $itemStatus }}</option>
                @endforeach
            </select>
        </div>
        <div class="flex gap-2 sm:col-span-3">
            <button type="submit" class="rounded-xl bg-gray-900 px-5 py-2.5 text-sm font-bold text-white hover:bg-gray-700">Terapkan</button>
            <a href="{{ route('tailoring.production.index') }}" class="rounded-xl border border-gray-200 px-5 py-2.5 text-sm font-semibold text-gray-600 hover:bg-gray-50">Reset</a>
        </div>
    </form>

    <div class="space-y-3">
        @forelse ($orders as $order)
            @php
                $isClosed = in_array($order->status, ['Selesai', 'Dibatalkan'], true);
                $statusTone = $isClosed
                    ? ($order->status === 'Selesai' ? 'bg-green-50 text-green-700' : 'bg-red-50 text-red-700')
                    : ($order->status === 'Siap Diambil' ? 'bg-blue-50 text-blue-700' : 'bg-yellow-50 text-yellow-800');
            @endphp
            <article class="rounded-2xl border border-gray-200 bg-white p-4 shadow-sm sm:p-5">
                <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <h3 class="font-extrabold text-gray-900">{{ $order->order_code }}</h3>
                            <span class="rounded-full px-3 py-1 text-xs font-bold {{ $statusTone }}">{{ $order->status }}</span>
                        </div>
                        <p class="mt-2 text-sm font-semibold text-gray-800">{{ $order->customer_name }}</p>
                        <p class="mt-1 text-xs text-gray-500">{{ $order->customer_phone ?: 'Nomor HP belum tersedia' }}</p>
                        <div class="mt-3 flex flex-wrap gap-x-4 gap-y-1 text-xs text-gray-500">
                            <span>Order: {{ \Carbon\Carbon::parse($order->order_date)->format('d M Y') }}</span>
                            <span>Target: {{ $order->due_date ? \Carbon\Carbon::parse($order->due_date)->format('d M Y') : 'Belum ditentukan' }}</span>
                            <span>{{ number_format($order->items_count) }} item</span>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('tailoring.production.update', $order->id) }}" class="grid grid-cols-1 gap-2 sm:grid-cols-[minmax(0,1fr)_auto] lg:w-full lg:max-w-md">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="q" value="{{ $search }}">
                        <input type="hidden" name="status_filter" value="{{ $selectedStatus }}">
                        <div>
                            <label for="status-{{ $order->id }}" class="mb-1 block text-xs font-bold text-gray-600">Ubah status pengerjaan</label>
                            <select id="status-{{ $order->id }}" name="status" class="w-full rounded-xl border border-gray-300 bg-white px-3 py-3 text-sm focus:border-yellow-500 focus:outline-none focus:ring-2 focus:ring-yellow-100">
                                @foreach ($statuses as $itemStatus)
                                    <option value="{{ $itemStatus }}" {{ $order->status === $itemStatus ? 'selected' : '' }}>{{ $itemStatus }}</option>
                                @endforeach
                            </select>
                        </div>
                        <button type="submit" class="self-end rounded-xl bg-yellow-500 px-4 py-3 text-sm font-extrabold text-gray-900 hover:bg-yellow-400">Simpan</button>
                    </form>
                </div>
            </article>
        @empty
            <div class="rounded-2xl border border-dashed border-gray-300 bg-white px-6 py-12 text-center">
                <p class="font-bold text-gray-800">Belum ada PO jahit</p>
                <p class="mt-2 text-sm text-gray-500">Buat PO terlebih dahulu melalui menu PO Jahit.</p>
                <a href="{{ route('tailoring.po.create') }}" class="mt-5 inline-flex rounded-xl bg-gray-900 px-5 py-3 text-sm font-bold text-white">Buat PO Jahit</a>
            </div>
        @endforelse
    </div>

    <div>
        {{ $orders->links() }}
    </div>
</div>
@endsection
