@extends('layouts.admin')

@section('title', 'Ekspedisi')
@section('page-heading', 'Kelola Ekspedisi')

@section('content')
<div class="max-w-5xl mx-auto">
    <div class="flex flex-wrap items-center justify-between gap-3 mb-7">
        <div>
            <p class="text-xs font-bold tracking-widest text-yellow-700 uppercase">PENGATURAN TOKO</p>
            <h2 class="mt-2 text-3xl font-bold text-gray-900" style="font-family: var(--kf-serif);">Kelola Ekspedisi</h2>
            <p class="mt-2 text-sm leading-6 text-gray-500">Daftar ini digunakan sebagai pilihan ekspedisi pada form PO Jahit.</p>
        </div>
        <a href="{{ route('settings.index') }}" class="px-4 py-3 text-xs font-bold text-yellow-800 bg-white border border-yellow-200 rounded-xl">← Pengaturan</a>
    </div>

    @if (session('success'))
        <div class="p-4 mb-5 text-sm font-semibold text-green-800 bg-green-50 border border-green-200 rounded-xl">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="p-4 mb-5 text-sm text-red-700 bg-red-50 border border-red-200 rounded-xl">
            <strong>Periksa kembali data ekspedisi.</strong>
            <ul class="mt-2 pl-5 list-disc">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <section class="p-5 mb-7 bg-white border border-yellow-200 rounded-2xl shadow-sm">
        <h3 class="mb-1 text-base font-bold text-gray-900">Tambah ekspedisi</h3>
        <p class="mb-5 text-xs text-gray-500">Tambahkan jasa pengiriman lain jika diperlukan.</p>

        <form method="POST" action="{{ route('settings.expeditions.store') }}" class="grid grid-cols-1 gap-4 md:grid-cols-3">
            @csrf
            <label class="block md:col-span-2">
                <span class="block mb-2 text-xs font-bold text-gray-700">Nama ekspedisi</span>
                <input type="text" name="name" value="{{ old('name') }}" placeholder="Contoh: JNE" required class="w-full px-4 py-3 text-sm border border-gray-200 rounded-xl focus:border-yellow-500 focus:outline-none">
            </label>
            <label class="block">
                <span class="block mb-2 text-xs font-bold text-gray-700">Status</span>
                <select name="is_active" required class="w-full px-4 py-3 text-sm border border-gray-200 rounded-xl focus:border-yellow-500 focus:outline-none">
                    <option value="1" selected>Aktif</option>
                    <option value="0">Nonaktif</option>
                </select>
            </label>
            <div class="md:col-span-3">
                <button type="submit" class="inline-flex items-center justify-center px-5 py-3 text-sm font-bold text-gray-900 bg-yellow-400 rounded-xl shadow-sm hover:bg-yellow-300">+ Tambahkan Ekspedisi</button>
            </div>
        </form>
    </section>

    <section class="p-5 bg-white border border-gray-200 rounded-2xl shadow-sm">
        <div class="flex items-center justify-between gap-3 mb-5">
            <div>
                <h3 class="text-base font-bold text-gray-900">Daftar ekspedisi</h3>
                <p class="mt-1 text-xs text-gray-500">{{ $expeditions->count() }} ekspedisi terdaftar</p>
            </div>
            <span class="px-3 py-1 text-xs font-bold text-green-700 bg-green-50 rounded-full">{{ $expeditions->where('is_active', 1)->count() }} aktif</span>
        </div>

        @forelse ($expeditions as $expedition)
            <form method="POST" action="{{ route('settings.expeditions.update', $expedition->id) }}" class="grid grid-cols-1 gap-3 p-4 mb-3 border border-gray-200 rounded-xl md:grid-cols-3">
                @csrf
                @method('PUT')
                <label class="block md:col-span-2">
                    <span class="block mb-2 text-xs font-bold text-gray-700">Nama ekspedisi</span>
                    <input type="text" name="name" value="{{ $expedition->name }}" required class="w-full px-3 py-2.5 text-sm border border-gray-200 rounded-lg focus:border-yellow-500 focus:outline-none">
                </label>
                <label class="block">
                    <span class="block mb-2 text-xs font-bold text-gray-700">Status</span>
                    <select name="is_active" required class="w-full px-3 py-2.5 text-sm border border-gray-200 rounded-lg focus:border-yellow-500 focus:outline-none">
                        <option value="1" {{ $expedition->is_active ? 'selected' : '' }}>Aktif</option>
                        <option value="0" {{ !$expedition->is_active ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                </label>
                <div class="flex items-center justify-between gap-2 md:col-span-3">
                    <span class="text-xs font-semibold {{ $expedition->is_active ? 'text-green-700' : 'text-gray-500' }}">{{ $expedition->is_active ? '● Aktif di form PO' : '○ Tidak ditampilkan' }}</span>
                    <div class="flex gap-2">
                        <button type="submit" class="px-4 py-2 text-xs font-bold text-gray-900 bg-yellow-300 rounded-lg hover:bg-yellow-200">Simpan</button>
                        <button type="submit" form="delete-expedition-{{ $expedition->id }}" class="px-4 py-2 text-xs font-bold text-red-700 bg-red-50 border border-red-100 rounded-lg hover:bg-red-100">Hapus</button>
                    </div>
                </div>
            </form>

            <form id="delete-expedition-{{ $expedition->id }}" method="POST" action="{{ route('settings.expeditions.destroy', $expedition->id) }}" data-confirm="{{ 'Hapus ekspedisi ' . $expedition->name . '?' }}"
                data-confirm-title="Hapus ekspedisi?"
                data-confirm-button="Ya, hapus">
                @csrf
                @method('DELETE')
            </form>
        @empty
            <div class="py-10 text-center">
                <p class="text-sm font-semibold text-gray-700">Belum ada data ekspedisi.</p>
                <p class="mt-1 text-xs text-gray-500">Jalankan seeder atau tambahkan ekspedisi melalui formulir di atas.</p>
            </div>
        @endforelse
    </section>
</div>
@endsection
