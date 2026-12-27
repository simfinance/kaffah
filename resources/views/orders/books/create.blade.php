@extends('layouts.admin')

@section('title', 'Order Buku')
@section('page-heading', 'Order Buku')

@section('content')
<div id="kf-page">
    <book-order-page
        :products='@json($products->map(function ($product) { return ["id" => $product->id, "name" => $product->name, "category" => $product->category, "product_code" => $product->product_code, "description" => \Illuminate\Support\Str::limit(strip_tags($product->description), 90), "price" => (float) $product->price, "cover_image" => $product->cover_image ? asset("storage/" . $product->cover_image) : null]; })->values())'
        :expeditions='@json($expeditions)'
        :csrf='@json(csrf_token())'
        :order-date='@json(date("Y-m-d"))'
        :routes='@json(["orders" => route("orders.index"), "catalog" => route("admin.catalog.index", ["type" => "book"]), "store" => route("orders.books.store"), "customerSuggestions" => route("tailoring.customers.suggestions")])'
        :errors='@json($errors->all())'
        :old='@json(old())'
    ></book-order-page>
</div>

@endsection
