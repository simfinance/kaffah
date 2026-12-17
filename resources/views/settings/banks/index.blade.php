@extends('layouts.admin')

@section('title', 'Rekening Bank')
@section('page-heading', 'Rekening Bank')

@section('content')
<div class="max-w-5xl mx-auto">
    <div class="mb-7">
        <p class="text-xs font-bold tracking-widest text-yellow-700 uppercase">PENGATURAN TOKO</p>
        <h2 class="mt-2 text-3xl font-bold text-gray-900" style="font-family: var(--kf-serif);">Kelola Rekening Bank</h2>
        <p class="mt-2 text-sm leading-6 text-gray-500">Tambahkan rekening tujuan transfer. Semua rekening yang aktif akan ditampilkan pada invoice agar pelanggan dapat memilih.</p>
    </div>

    @if (session('success'))
        <div class="p-4 mb-5 text-sm font-semibold text-green-800 bg-green-50 border border-green-200 rounded-xl">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="p-4 mb-5 text-sm text-red-700 bg-red-50 border border-red-200 rounded-xl">
            <strong>Periksa kembali data rekening.</strong>
            <ul class="mt-2 pl-5 list-disc">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <section class="p-5 mb-7 bg-white border border-yellow-200 rounded-2xl shadow-sm">
        <div class="mb-5">
            <h3 class="text-base font-bold text-gray-900">Tambah rekening bank</h3>
            <p class="mt-1 text-xs text-gray-500">Isi data rekening yang akan digunakan untuk pembayaran.</p>
        </div>

        <form method="POST" action="{{ route('settings.bank.store') }}" class="grid grid-cols-1 gap-4 md:grid-cols-2">
            @csrf
            <label class="block">
                <span class="block mb-2 text-xs font-bold text-gray-700">Nama bank</span>
                <input type="text" name="bank_name" value="{{ old('bank_name') }}" placeholder="Contoh: Bank Syariah Indonesia" required class="w-full px-4 py-3 text-sm border border-gray-200 rounded-xl focus:border-yellow-500 focus:outline-none">
            </label>

            <label class="block">
                <span class="block mb-2 text-xs font-bold text-gray-700">Nama pemilik rekening</span>
                <input type="text" name="account_holder" value="{{ old('account_holder') }}" placeholder="Nama sesuai buku tabungan" required class="w-full px-4 py-3 text-sm border border-gray-200 rounded-xl focus:border-yellow-500 focus:outline-none">
            </label>

            <label class="block">
                <span class="block mb-2 text-xs font-bold text-gray-700">Nomor rekening</span>
                <input type="text" name="account_number" value="{{ old('account_number') }}" inputmode="numeric" placeholder="Masukkan nomor rekening" required class="w-full px-4 py-3 text-sm border border-gray-200 rounded-xl focus:border-yellow-500 focus:outline-none">
            </label>

            <label class="block">
                <span class="block mb-2 text-xs font-bold text-gray-700">Status rekening</span>
                <select name="is_active" required class="w-full px-4 py-3 text-sm border border-gray-200 rounded-xl focus:border-yellow-500 focus:outline-none">
                    <option value="1" selected>Aktif — tampil di invoice</option>
                    <option value="0">Nonaktif — sembunyikan dari invoice</option>
                </select>
            </label>

            <div class="md:col-span-2">
                <button type="submit" class="inline-flex items-center justify-center px-5 py-3 text-sm font-bold text-gray-900 bg-yellow-400 rounded-xl shadow-sm hover:bg-yellow-300">
                    + Tambahkan Rekening
                </button>
            </div>
        </form>
    </section>

    <section class="p-5 bg-white border border-gray-200 rounded-2xl shadow-sm">
        <div class="flex items-center justify-between gap-3 mb-5">
            <div>
                <h3 class="text-base font-bold text-gray-900">Daftar rekening</h3>
                <p class="mt-1 text-xs text-gray-500">{{ $bankAccounts->count() }} rekening terdaftar</p>
            </div>
            <span class="px-3 py-1 text-xs font-bold text-green-700 bg-green-50 rounded-full">{{ $bankAccounts->where('is_active', 1)->count() }} aktif</span>
        </div>

        @forelse ($bankAccounts as $account)
            <form method="POST" action="{{ route('settings.bank.update', $account->id) }}" class="p-4 mb-4 border border-gray-200 rounded-xl last:mb-0">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                    <label class="block">
                        <span class="block mb-2 text-xs font-bold text-gray-700">Nama bank</span>
                        <input type="text" name="bank_name" value="{{ $account->bank_name }}" required class="w-full px-3 py-2.5 text-sm border border-gray-200 rounded-lg focus:border-yellow-500 focus:outline-none">
                    </label>

                    <label class="block">
                        <span class="block mb-2 text-xs font-bold text-gray-700">Nama pemilik rekening</span>
                        <input type="text" name="account_holder" value="{{ $account->account_holder }}" required class="w-full px-3 py-2.5 text-sm border border-gray-200 rounded-lg focus:border-yellow-500 focus:outline-none">
                    </label>

                    <label class="block">
                        <span class="block mb-2 text-xs font-bold text-gray-700">Nomor rekening</span>
                        <input type="text" name="account_number" value="{{ $account->account_number }}" required class="w-full px-3 py-2.5 text-sm border border-gray-200 rounded-lg focus:border-yellow-500 focus:outline-none">
                    </label>

                    <label class="block">
                        <span class="block mb-2 text-xs font-bold text-gray-700">Status</span>
                        <select name="is_active" required class="w-full px-3 py-2.5 text-sm border border-gray-200 rounded-lg focus:border-yellow-500 focus:outline-none">
                            <option value="1" {{ $account->is_active ? 'selected' : '' }}>Aktif — tampil di invoice</option>
                            <option value="0" {{ !$account->is_active ? 'selected' : '' }}>Nonaktif — sembunyikan dari invoice</option>
                        </select>
                    </label>
                </div>

                <div class="flex flex-wrap items-center justify-between gap-3 mt-4">
                    <span class="text-xs font-semibold {{ $account->is_active ? 'text-green-700' : 'text-gray-500' }}">
                        {{ $account->is_active ? '● Aktif di invoice' : '○ Tidak ditampilkan' }}
                    </span>
                    <div class="flex items-center gap-2">
                        <button type="submit" class="px-4 py-2 text-xs font-bold text-gray-900 bg-yellow-300 rounded-lg hover:bg-yellow-200">Simpan Perubahan</button>
                        <button type="submit" form="delete-bank-{{ $account->id }}" class="px-4 py-2 text-xs font-bold text-red-700 bg-red-50 border border-red-100 rounded-lg hover:bg-red-100">Hapus</button>
                    </div>
                </div>
            </form>

            <form id="delete-bank-{{ $account->id }}" method="POST" action="{{ route('settings.bank.destroy', $account->id) }}" data-confirm="{{ 'Hapus rekening ' . $account->bank_name . '?' }}"
                data-confirm-title="Hapus rekening bank?"
                data-confirm-button="Ya, hapus">
                @csrf
                @method('DELETE')
            </form>
        @empty
            <div class="py-10 text-center">
                <p class="text-sm font-semibold text-gray-700">Belum ada rekening bank.</p>
                <p class="mt-1 text-xs text-gray-500">Tambahkan rekening melalui formulir di atas.</p>
            </div>
        @endforelse
    </section>

    <div class="mt-5">
        <a href="{{ route('settings.index') }}" class="text-xs font-semibold text-yellow-800 hover:text-yellow-900">Kembali ke Pengaturan Toko →</a>
    </div>
</div>
@endsection
