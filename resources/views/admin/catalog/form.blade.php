@extends('layouts.admin')

@section('title', $product ? 'Edit Produk' : 'Tambah Produk')
@section('page-heading', $product ? 'Edit Produk' : 'Tambah Produk')

@section('content')
@php
    $variantRows = collect(old('variants', $variants))->map(function ($variant) {
        $attributes = is_object($variant) ? (array) ($variant->attributes ?? []) : ($variant['attributes'] ?? []);
        return [
            'label' => is_object($variant) ? ($variant->label ?? '') : ($variant['label'] ?? ''),
            'color' => $attributes['color'] ?? ($variant['color'] ?? ''),
            'material' => $attributes['material'] ?? ($variant['material'] ?? ''),
            'size' => $attributes['size'] ?? ($variant['size'] ?? ''),
            'model' => $attributes['model'] ?? ($variant['model'] ?? ''),
            'price' => is_object($variant) ? ($variant->price ?? '') : ($variant['price'] ?? ''),
        ];
    })->values();
    $productData = $product ? (array) $product : null;
    if ($productData && !empty($productData['cover_image'])) {
        $productData['cover_image'] = asset('storage/' . $productData['cover_image']);
    }
@endphp
<div id="kf-page">
    <catalog-form-page
        :product='@json($productData)'
        :initial-details='@json($details)'
        :initial-variants='@json($variantRows)'
        :old='@json(old())'
        :errors='@json($errors->all())'
        :routes='@json(["index" => route("admin.catalog.index"), "store" => route("admin.catalog.store"), "update" => route("admin.catalog.update", ["__ID__"])])'
        csrf="{{ csrf_token() }}"
    ></catalog-form-page>
</div>
@endsection
