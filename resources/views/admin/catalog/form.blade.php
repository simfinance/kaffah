@extends('layouts.admin')

@section('title', $product ? 'Edit Produk' : 'Tambah Produk')
@section('page-heading', $product ? 'Edit Produk' : 'Tambah Produk')

@section('content')
@php
    $type = old('catalog_type', $product->catalog_type ?? 'fashion');
    $details = old('details', $details);
    $variants = old('variants', $variants);
@endphp

<div class="max-w-5xl">
    <div class="mb-6">
        <a href="{{ route('admin.catalog.index') }}" class="text-sm font-bold text-yellow-700 hover:text-yellow-900">← Kembali ke katalog</a>
        <p class="mt-2 text-sm text-gray-500">Kelola identitas produk, spesifikasi, serta pilihan variasi dalam satu halaman.</p>
    </div>

    @if ($errors->any())
        <div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            <p class="font-bold">Ada data yang perlu diperbaiki:</p>
            <ul class="mt-2 list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form
        method="POST"
        action="{{ $product ? route('admin.catalog.update', $product->id) : route('admin.catalog.store') }}"
        enctype="multipart/form-data"
        class="space-y-6 rounded-2xl border border-gray-200 bg-white p-5 sm:p-8 shadow-sm"
    >
        @csrf
        @if ($product)
            @method('PUT')
        @endif

        <section class="space-y-4">
            <h2 class="text-lg font-extrabold text-gray-900">Informasi produk</h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label for="catalog_type" class="mb-2 block text-sm font-bold text-gray-700">Jenis katalog</label>
                    <select id="catalog_type" name="catalog_type" class="w-full rounded-xl border-gray-300 px-4 py-3 focus:border-yellow-500 focus:ring-yellow-500">
                        <option value="fashion" {{ $type === 'fashion' ? 'selected' : '' }}>Fashion</option>
                        <option value="book" {{ $type === 'book' ? 'selected' : '' }}>Buku</option>
                    </select>
                </div>
                <div>
                    <label for="category" class="mb-2 block text-sm font-bold text-gray-700">Kategori produk</label>
                    <input id="category" name="category" value="{{ old('category', $product->category ?? '') }}" placeholder="Contoh: Cadar / Niqab, Khimar, Set Abaya, Mukena" class="w-full rounded-xl border-gray-300 px-4 py-3 focus:border-yellow-500 focus:ring-yellow-500">
                </div>
                <div>
                    <label for="product_code" class="mb-2 block text-sm font-bold text-gray-700">Kode katalog</label>
                    <input id="product_code" name="product_code" value="{{ old('product_code', $product->product_code ?? '') }}" placeholder="Contoh: #001" class="w-full rounded-xl border-gray-300 px-4 py-3 focus:border-yellow-500 focus:ring-yellow-500">
                </div>
                <div>
                    <label for="name" class="mb-2 block text-sm font-bold text-gray-700">Nama produk</label>
                    <input id="name" name="name" type="text" required value="{{ old('name', $product->name ?? '') }}" class="w-full rounded-xl border-gray-300 px-4 py-3 focus:border-yellow-500 focus:ring-yellow-500">
                </div>
            </div>

            <div>
                <label for="description" class="mb-2 block text-sm font-bold text-gray-700">Deskripsi</label>
                <textarea id="description" name="description" rows="4" class="w-full rounded-xl border-gray-300 px-4 py-3 focus:border-yellow-500 focus:ring-yellow-500">{{ old('description', $product->description ?? '') }}</textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label for="price" class="mb-2 block text-sm font-bold text-gray-700">Harga dasar (Rp, opsional)</label>
                    <input id="price" name="price" type="number" min="0" step="1" value="{{ old('price', $product && $product->price > 0 ? $product->price : '') }}" placeholder="Kosongkan jika harga belum ditentukan" class="w-full rounded-xl border-gray-300 px-4 py-3 focus:border-yellow-500 focus:ring-yellow-500">
                    <p class="mt-1 text-xs text-gray-400">Harga kosong atau 0 tidak akan ditampilkan di etalase.</p>
                </div>
                <div>
                    <label for="sort_order" class="mb-2 block text-sm font-bold text-gray-700">Urutan tampil</label>
                    <input id="sort_order" name="sort_order" type="number" min="0" value="{{ old('sort_order', $product->sort_order ?? '0') }}" class="w-full rounded-xl border-gray-300 px-4 py-3 focus:border-yellow-500 focus:ring-yellow-500">
                </div>
            </div>

            <div>
                <label for="cover_image" class="mb-2 block text-sm font-bold text-gray-700">Foto utama / sampul</label>
                <input id="cover_image" name="cover_image" type="file" accept="image/jpeg,image/png,image/webp" class="block w-full text-sm text-gray-600 file:mr-4 file:rounded-lg file:border-0 file:bg-yellow-50 file:px-4 file:py-2 file:font-bold file:text-yellow-800">
                <p class="mt-2 text-xs text-gray-400">Format JPG, PNG, atau WEBP. Maksimal 4 MB.</p>
                @if ($product && $product->cover_image)
                    <img src="{{ asset('storage/' . $product->cover_image) }}" alt="Foto {{ $product->name }}" class="mt-4 h-32 w-32 rounded-xl object-cover">
                @endif
            </div>
        </section>

        <section id="fashion-fields" class="space-y-4 rounded-xl bg-gray-50 p-4 {{ $type === 'book' ? 'hidden' : '' }}">
            <div>
                <h2 class="text-lg font-extrabold text-gray-900">Spesifikasi fashion</h2>
                <p class="mt-1 text-xs text-gray-500">Kolom bersifat fleksibel; isi yang relevan dengan produk.</p>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="fashion-material" class="mb-2 block text-xs font-bold text-gray-600">Bahan utama</label>
                    <input id="fashion-material" name="details[material]" value="{{ $details['material'] ?? '' }}" placeholder="Sifon silk premium, Arabeschi, Mina..." class="w-full rounded-lg border-gray-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label for="fashion-dimension" class="mb-2 block text-xs font-bold text-gray-600">Ukuran / dimensi</label>
                    <input id="fashion-dimension" name="details[dimension]" value="{{ $details['dimension'] ?? '' }}" placeholder="Contoh: 38cm x 45cm" class="w-full rounded-lg border-gray-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label for="fashion-model" class="mb-2 block text-xs font-bold text-gray-600">Model</label>
                    <input id="fashion-model" name="details[model]" value="{{ $details['model'] ?? '' }}" placeholder="Model potongan atau desain" class="w-full rounded-lg border-gray-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label for="fashion-request" class="mb-2 block text-xs font-bold text-gray-600">Catatan request / pemesanan</label>
                    <input id="fashion-request" name="details[request]" value="{{ $details['request'] ?? '' }}" placeholder="Contoh: Bisa request size dan model manset" class="w-full rounded-lg border-gray-300 px-3 py-2 text-sm">
                </div>
            </div>
        </section>

        <section id="book-fields" class="space-y-4 rounded-xl bg-gray-50 p-4 {{ $type === 'book' ? '' : 'hidden' }}">
            <h2 class="text-lg font-extrabold text-gray-900">Informasi buku</h2>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label for="book-author" class="mb-2 block text-xs font-bold text-gray-600">Penulis</label>
                    <input id="book-author" name="details[author]" value="{{ $details['author'] ?? '' }}" class="w-full rounded-lg border-gray-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label for="book-publisher" class="mb-2 block text-xs font-bold text-gray-600">Penerbit</label>
                    <input id="book-publisher" name="details[publisher]" value="{{ $details['publisher'] ?? '' }}" class="w-full rounded-lg border-gray-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label for="book-isbn" class="mb-2 block text-xs font-bold text-gray-600">ISBN</label>
                    <input id="book-isbn" name="details[isbn]" value="{{ $details['isbn'] ?? '' }}" class="w-full rounded-lg border-gray-300 px-3 py-2 text-sm">
                </div>
            </div>
        </section>

        <section class="space-y-4">
            <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-lg font-extrabold text-gray-900">Variasi / pilihan produk</h2>
                    <p class="mt-1 text-xs text-gray-500">Tambahkan warna, bahan, ukuran, model, atau harga khusus. Tidak wajib diisi.</p>
                </div>
                <button type="button" id="add-variant" class="rounded-lg border border-yellow-300 bg-yellow-50 px-4 py-2 text-sm font-bold text-yellow-800 hover:bg-yellow-100">+ Tambah variasi</button>
            </div>

            <div id="variant-list" class="space-y-3">
                @foreach ($variants as $index => $variant)
                    @php
                        $attributes = is_array($variant->attributes ?? null) ? $variant->attributes : ($variant['attributes'] ?? []);
                        $label = $variant->label ?? $variant['label'] ?? '';
                        $variantPrice = $variant->price ?? $variant['price'] ?? '';
                    @endphp
                    <div class="variant-row rounded-xl border border-gray-200 p-4">
                        <div class="mb-3 flex items-center justify-between">
                            <p class="text-sm font-bold text-gray-700">Variasi <span class="variant-number">{{ $loop->iteration }}</span></p>
                            <button type="button" class="remove-variant text-xs font-bold text-red-600 hover:text-red-800">Hapus</button>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                            <input name="variants[{{ $index }}][label]" value="{{ $label }}" placeholder="Nama variasi" class="rounded-lg border-gray-300 px-3 py-2 text-sm">
                            <input name="variants[{{ $index }}][color]" value="{{ $attributes['color'] ?? '' }}" placeholder="Warna" class="rounded-lg border-gray-300 px-3 py-2 text-sm">
                            <input name="variants[{{ $index }}][material]" value="{{ $attributes['material'] ?? '' }}" placeholder="Bahan" class="rounded-lg border-gray-300 px-3 py-2 text-sm">
                            <input name="variants[{{ $index }}][size]" value="{{ $attributes['size'] ?? '' }}" placeholder="Ukuran" class="rounded-lg border-gray-300 px-3 py-2 text-sm">
                            <input name="variants[{{ $index }}][model]" value="{{ $attributes['model'] ?? '' }}" placeholder="Model / detail" class="rounded-lg border-gray-300 px-3 py-2 text-sm">
                            <input name="variants[{{ $index }}][price]" type="number" min="0" step="1" value="{{ $variantPrice }}" placeholder="Harga khusus (opsional)" class="rounded-lg border-gray-300 px-3 py-2 text-sm">
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        <label class="flex items-start gap-3 rounded-xl border border-gray-200 p-4">
            <input type="checkbox" name="is_published" value="1" {{ old('is_published', $product->is_published ?? false) ? 'checked' : '' }} class="mt-1 rounded border-gray-300 text-yellow-600 focus:ring-yellow-500">
            <span>
                <span class="block text-sm font-bold text-gray-800">Tampilkan di etalase publik</span>
                <span class="mt-1 block text-xs text-gray-500">Jika tidak dicentang, produk tersimpan sebagai draft.</span>
            </span>
        </label>

        <div class="flex flex-col-reverse gap-3 border-t border-gray-100 pt-5 sm:flex-row sm:justify-end">
            <a href="{{ route('admin.catalog.index') }}" class="rounded-xl border border-gray-300 px-5 py-3 text-center text-sm font-bold text-gray-600 hover:bg-gray-50">Batal</a>
            <button type="submit" class="rounded-xl bg-gray-900 px-6 py-3 text-sm font-bold text-white hover:bg-gray-700">Simpan Produk</button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function ()
    {
        var type = document.getElementById('catalog_type');
        var fashionFields = document.getElementById('fashion-fields');
        var bookFields = document.getElementById('book-fields');
        var variantList = document.getElementById('variant-list');
        var addVariantButton = document.getElementById('add-variant');
        var variantIndex = variantList.querySelectorAll('.variant-row').length;

        function updateFields()
        {
            var isBook = type.value === 'book';

            fashionFields.classList.toggle('hidden', isBook);
            bookFields.classList.toggle('hidden', !isBook);
        }

        function updateVariantNumbers()
        {
            variantList.querySelectorAll('.variant-row').forEach(function (row, index)
            {
                row.querySelector('.variant-number').textContent = index + 1;
            });
        }

        function addVariant()
        {
            var row = document.createElement('div');

            row.className = 'variant-row rounded-xl border border-gray-200 p-4';
            row.innerHTML = `
                <div class="mb-3 flex items-center justify-between">
                    <p class="text-sm font-bold text-gray-700">Variasi <span class="variant-number"></span></p>
                    <button type="button" class="remove-variant text-xs font-bold text-red-600 hover:text-red-800">Hapus</button>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                    <input name="variants[${variantIndex}][label]" placeholder="Nama variasi" class="rounded-lg border-gray-300 px-3 py-2 text-sm">
                    <input name="variants[${variantIndex}][color]" placeholder="Warna" class="rounded-lg border-gray-300 px-3 py-2 text-sm">
                    <input name="variants[${variantIndex}][material]" placeholder="Bahan" class="rounded-lg border-gray-300 px-3 py-2 text-sm">
                    <input name="variants[${variantIndex}][size]" placeholder="Ukuran" class="rounded-lg border-gray-300 px-3 py-2 text-sm">
                    <input name="variants[${variantIndex}][model]" placeholder="Model / detail" class="rounded-lg border-gray-300 px-3 py-2 text-sm">
                    <input name="variants[${variantIndex}][price]" type="number" min="0" step="1" placeholder="Harga khusus (opsional)" class="rounded-lg border-gray-300 px-3 py-2 text-sm">
                </div>
            `;

            variantList.appendChild(row);
            variantIndex++;
            updateVariantNumbers();
        }

        variantList.addEventListener('click', function (event)
        {
            if (event.target.classList.contains('remove-variant'))
            {
                event.target.closest('.variant-row').remove();
                updateVariantNumbers();
            }
        });

        addVariantButton.addEventListener('click', addVariant);
        type.addEventListener('change', updateFields);

        updateFields();
        updateVariantNumbers();
    });
</script>
@endpush
