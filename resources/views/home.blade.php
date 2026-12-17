@extends('layouts.app')

@section('title', 'Kaffah Store - Busana Muslimah dan Buku')

@section('content')
<div id="app">
    <public-home-page
        :products='@json($fashionProducts->map(function ($product) { return ["id" => $product->id, "name" => $product->name, "price" => (float) $product->price, "cover_image" => $product->cover_image ? asset("storage/" . $product->cover_image) : null]; })->values())'
        :routes='@json(["fashion" => route("catalog.fashion"), "books" => route("catalog.books")])'
    ></public-home-page>
</div>
@endsection
