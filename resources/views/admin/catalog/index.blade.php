@extends('layouts.admin')

@section('title', 'Katalog')
@section('page-heading', 'Katalog')

@section('content')
<div id="kf-page">
    <catalog-index-page
        :initial-products='@json($products->getCollection()->map(function ($product) { $product->cover_image = $product->cover_image ? asset("storage/" . $product->cover_image) : null; return $product; })->values())'
        :initial-summary='@json($summary)'
        :categories='@json($categories)'
        :initial-pagination='@json(["current_page" => $products->currentPage(), "last_page" => $products->lastPage(), "total" => $products->total()])'
        :initial-filters='@json(["search" => request("search", ""), "type" => request("type", ""), "category" => request("category", "")])'
        :routes='@json(["index" => route("admin.catalog.index"), "data" => route("admin.catalog.data"), "create" => route("admin.catalog.create"), "edit" => route("admin.catalog.edit", ["__ID__"]), "destroy" => route("admin.catalog.destroy", ["__ID__"])])'
        csrf="{{ csrf_token() }}"
        success="{{ session('success') }}"
    ></catalog-index-page>
</div>
@endsection
