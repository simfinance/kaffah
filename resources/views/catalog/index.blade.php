@extends('layouts.app')

@section('title', $heading . ' - Kaffah Store')

@section('content')
<div id="app">
    <public-catalog-page
        :heading='@json($heading)'
        :description='@json($description)'
        :catalog-type='@json($catalogType)'
        :products='@json($products->map(function ($product) use ($variantsByProduct) {
            $details = json_decode($product->details ?: "{}", true) ?: [];
            $variants = $variantsByProduct->get($product->id, collect())->map(function ($variant) {
                $attributes = json_decode($variant->attributes ?: "{}", true) ?: [];
                return [
                    "id" => $variant->id,
                    "label" => $variant->label,
                    "attributes" => array_values(array_filter($attributes)),
                    "price" => (float) $variant->price
                ];
            })->values();

            return [
                "id" => $product->id,
                "name" => $product->name,
                "product_code" => $product->product_code,
                "category" => $product->category,
                "description" => \Illuminate\Support\Str::limit(strip_tags($product->description), 110),
                "cover_image" => $product->cover_image ? asset("storage/" . $product->cover_image) : null,
                "price" => (float) $product->price,
                "details" => $details,
                "variants" => $variants
            ];
        })->values())'
    ></public-catalog-page>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-12">
        {{ $products->links() }}
    </div>
</div>
@endsection
