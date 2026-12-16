@extends('layouts.admin')

@section('title', 'Katalog')
@section('page-heading', 'Katalog')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-sm text-gray-500">Kelola produk fashion dan buku beserta kategori serta variasinya.</p>
            <h2 class="mt-1 text-2xl font-bold text-gray-900">Semua produk</h2>
        </div>
        <a href="{{ route('admin.catalog.create') }}" class="inline-flex items-center justify-center px-5 py-3 rounded-xl bg-gray-900 text-white text-sm font-bold hover:bg-gray-700">
            <span class="mr-2 text-lg leading-none">+</span>
            Tambah Produk
        </a>
    </div>

    @if (session('success'))
        <div class="rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm font-semibold text-green-800">{{ session('success') }}</div>
    @endif

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3">
        @foreach ([
            ['label' => 'Semua Produk', 'value' => $summary['all']],
            ['label' => 'Fashion', 'value' => $summary['fashion']],
            ['label' => 'Buku', 'value' => $summary['book']],
            ['label' => 'Ditayangkan', 'value' => $summary['published']],
        ] as $item)
            <div class="rounded-2xl border border-gray-200 bg-white p-4 sm:p-5">
                <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">{{ $item['label'] }}</p>
                <p class="mt-2 text-2xl font-extrabold text-gray-900">{{ number_format($item['value']) }}</p>
            </div>
        @endforeach
    </div>

    <form method="GET" action="{{ route('admin.catalog.index') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-3">
        <input type="search" name="search" value="{{ request('search') }}" placeholder="Cari nama, kode, deskripsi..." class="sm:col-span-2 w-full rounded-xl border-gray-300 bg-white px-4 py-3 text-sm focus:border-yellow-500 focus:ring-yellow-500">
        <select name="type" class="rounded-xl border-gray-300 bg-white px-4 py-3 text-sm focus:border-yellow-500 focus:ring-yellow-500">
            <option value="">Semua jenis</option>
            <option value="fashion" {{ request('type') === 'fashion' ? 'selected' : '' }}>Fashion</option>
            <option value="book" {{ request('type') === 'book' ? 'selected' : '' }}>Buku</option>
        </select>
        <select name="category" class="rounded-xl border-gray-300 bg-white px-4 py-3 text-sm focus:border-yellow-500 focus:ring-yellow-500">
            <option value="">Semua kategori</option>
            @foreach ($categories as $category)
                <option value="{{ $category }}" {{ request('category') === $category ? 'selected' : '' }}>{{ $category }}</option>
            @endforeach
        </select>
        <button type="submit" class="sm:col-span-4 rounded-xl border border-gray-300 bg-white px-5 py-3 text-sm font-bold text-gray-700 hover:bg-gray-50">Terapkan Filter</button>
    </form>

    <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-100">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-5 py-4 text-left text-xs font-bold uppercase tracking-wide text-gray-500">Produk</th>
                        <th class="px-5 py-4 text-left text-xs font-bold uppercase tracking-wide text-gray-500">Kategori</th>
                        <th class="px-5 py-4 text-right text-xs font-bold uppercase tracking-wide text-gray-500">Harga</th>
                        <th class="px-5 py-4 text-center text-xs font-bold uppercase tracking-wide text-gray-500">Status</th>
                        <th class="px-5 py-4 text-right text-xs font-bold uppercase tracking-wide text-gray-500">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($products as $product)
                        <tr>
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3 min-w-56">
                                    @if ($product->cover_image)
                                        <img src="{{ asset('storage/' . $product->cover_image) }}" alt="" class="h-12 w-12 rounded-lg object-cover bg-gray-100">
                                    @else
                                        <div class="h-12 w-12 rounded-lg bg-yellow-50 flex items-center justify-center text-xs font-bold text-yellow-700">{{ $product->catalog_type === 'book' ? 'BUKU' : 'PRODUK' }}</div>
                                    @endif
                                    <div>
                                        <p class="font-bold text-gray-900">{{ $product->name }}</p>
                                        <p class="mt-1 text-xs text-gray-400">{{ $product->product_code ?: 'Tanpa kode' }} · Urutan {{ $product->sort_order }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-4 text-sm text-gray-600">
                                <p>{{ $product->category ?: ($product->catalog_type === 'book' ? 'Buku' : 'Fashion') }}</p>
                                <p class="mt-1 text-xs text-gray-400">{{ $product->catalog_type === 'book' ? 'Buku' : 'Fashion' }}</p>
                            </td>
                            <td class="px-5 py-4 text-right text-sm font-bold text-gray-900 whitespace-nowrap">
                                @if ($product->price > 0)
                                    Rp {{ number_format($product->price, 0, ',', '.') }}
                                @else
                                    <span class="font-normal text-gray-400">Belum ditentukan</span>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-center">
                                @if ($product->is_published)
                                    <span class="inline-flex rounded-full bg-green-50 px-3 py-1 text-xs font-bold text-green-700">Tayang</span>
                                @else
                                    <span class="inline-flex rounded-full bg-gray-100 px-3 py-1 text-xs font-bold text-gray-500">Draft</span>
                                @endif
                            </td>
                            <td class="px-5 py-4">
                                <div class="flex items-center justify-end gap-3">
                                    <a href="{{ route('admin.catalog.edit', $product->id) }}" class="text-sm font-bold text-yellow-700 hover:text-yellow-900">Edit</a>
                                    <form method="POST" action="{{ route('admin.catalog.destroy', $product->id) }}" onsubmit="return confirm('Hapus produk ini dari katalog?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-sm font-bold text-red-600 hover:text-red-800">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-14 text-center">
                                <p class="font-bold text-gray-700">Belum ada produk di katalog.</p>
                                <p class="mt-1 text-sm text-gray-500">Tambahkan produk fashion atau buku untuk mulai mengisi etalase.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-gray-100 px-5 py-4">{{ $products->links() }}</div>
    </div>
</div>
@endsection
