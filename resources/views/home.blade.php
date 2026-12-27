@extends('layouts.app')

@section('title', 'Kaffah Store - Busana Muslimah dan Buku')

@section('content')
<public-home-page
        :products='@json($fashionProducts)'
        :routes='@json(["fashion" => route("catalog.fashion"), "books" => route("catalog.books")])'
></public-home-page>
@endsection
