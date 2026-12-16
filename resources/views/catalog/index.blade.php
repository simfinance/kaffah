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
                $productVariants = $variantsByProduct->get($product->id, collect());
            @endphp
            <article class="bg-white rounded-2xl border border-gray-100 overflow-hidden">
                @if ($product->cover_image)
                    <img src="{{ asset('storage/' . $product->cover_image) }}" alt="{{ $product->name }}" class="w-full h-52 object-cover">
                @else
                    <div class="w-full h-52 bg-gray-100 flex items-center justify-center text-sm text-gray-400">{{ $catalogType === 'book' ? 'Sampul buku' : 'Foto produk' }}</div>
                @endif
                <div class="p-4">
                    @if ($product->product_code)
                        <p class="text-xs font-bold uppercase tracking-wide text-yellow-700">{{ $product->product_code }}</p>
                    @endif
                    @if ($product->category)
                        <p class="mt-1 text-xs text-gray-400">{{ $product->category }}</p>
                    @endif
                    <h2 class="mt-1 font-semibold text-gray-900">{{ $product->name }}</h2>
                    @if ($product->description)
                        <p class="mt-2 text-sm text-gray-500">{{ \Illuminate\Support\Str::limit(strip_tags($product->description), 110) }}</p>
                    @endif

                    @if ($catalogType === 'book')
                        @if (!empty($details['author']))
                            <p class="mt-2 text-xs text-gray-500">Penulis: {{ $details['author'] }}</p>
                        @endif
                        @if (!empty($details['publisher']))
                            <p class="mt-1 text-xs text-gray-500">Penerbit: {{ $details['publisher'] }}</p>
                        @endif
                    @else
                        @php
                            $specifications = collect([
                                $details['material'] ?? null,
                                $details['dimension'] ?? null,
                                $details['model'] ?? null,
                            ])->filter();
                        @endphp
                        @if ($specifications->isNotEmpty())
                            <p class="mt-2 text-xs leading-relaxed text-gray-500">{{ $specifications->implode(' · ') }}</p>
                        @endif
                        @if (!empty($details['request']))
                            <p class="mt-2 text-xs text-gray-500">{{ $details['request'] }}</p>
                        @endif
                    @endif

                    @if ($productVariants->isNotEmpty())
                        <div class="mt-3 space-y-2 border-t border-gray-100 pt-3">
                            <p class="text-xs font-bold text-gray-700">Pilihan tersedia</p>
                            @foreach ($productVariants as $variant)
                                @php
                                    $variantAttributes = json_decode($variant->attributes ?: '{}', true) ?: [];
                                @endphp
                                <div class="text-xs text-gray-500">
                                    <span class="font-semibold text-gray-700">{{ $variant->label }}</span>
                                    @if (count($variantAttributes))
                                        <span> · {{ implode(' · ', $variantAttributes) }}</span>
                                    @endif
                                    @if ($variant->price > 0)
                                        <span class="block mt-1 font-bold text-yellow-700">Rp {{ number_format($variant->price, 0, ',', '.') }}</span>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @endif

                    @if ($product->price > 0)
                        <p class="mt-3 text-lg font-extrabold text-yellow-700">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                    @endif
                </div>
            </article>
        @empty
            <div class="col-span-full rounded-2xl border border-dashed border-gray-300 bg-white p-12 text-center text-gray-500">Belum ada produk yang ditampilkan.</div>
        @endforelse
    </div>

    <div class="mt-8">{{ $products->links() }}</div>
</section>
@endsection
