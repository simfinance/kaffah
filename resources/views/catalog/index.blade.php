@extends('layouts.app')

@section('title', $heading . ' - Kaffah Store')

@section('content')
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="max-w-2xl">
        <p class="text-sm font-bold tracking-widest uppercase text-yellow-700">Kaffah Store</p>
        <h1 class="mt-3 text-3xl md:text-4xl font-extrabold text-gray-900">{{ $heading }}</h1>
        <p class="mt-3 text-gray-500">{{ $description }}</p>
    </div>

    <div class="mt-8 grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
        @forelse ($products as $product)
            @php
                $details = json_decode($product->details ?: '{}', true) ?: [];
            @endphp
            <article class="bg-white rounded-2xl border border-gray-100 overflow-hidden">
                @if ($product->cover_image)
                    <img src="{{ asset('storage/' . $product->cover_image) }}" alt="{{ $product->name }}" class="w-full h-52 object-cover">
                @else
                    <div class="w-full h-52 bg-gray-100 flex items-center justify-center text-sm text-gray-400">
                        {{ $catalogType === 'book' ? 'Sampul buku' : 'Foto produk' }}
                    </div>
                @endif
                <div class="p-4">
                    <h2 class="font-semibold text-gray-900">{{ $product->name }}</h2>
                    @if ($product->description)
                        <p class="mt-2 text-sm text-gray-500">{{ \Illuminate\Support\Str::limit(strip_tags($product->description), 90) }}</p>
                    @endif
                    @if ($catalogType === 'book' && !empty($details['author']))
                        <p class="mt-2 text-xs text-gray-500">Penulis: {{ $details['author'] }}</p>
                    @elseif ($catalogType === 'fashion')
                        <p class="mt-2 text-xs text-gray-500">
                            {{ collect([$details['material'] ?? null, $details['color'] ?? null, $details['size'] ?? null])->filter()->implode(' · ') }}
                        </p>
                    @endif
                    <p class="mt-3 text-lg font-extrabold text-yellow-700">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                </div>
            </article>
        @empty
            <div class="col-span-full rounded-2xl border border-dashed border-gray-300 bg-white p-12 text-center text-gray-500">
                Belum ada produk yang ditampilkan.
            </div>
        @endforelse
    </div>

    <div class="mt-8">
        {{ $products->links() }}
    </div>
</section>
@endsection
