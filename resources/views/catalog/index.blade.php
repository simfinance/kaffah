@extends('layouts.app')

@section('title', $heading . ' - Kaffah Store')

@section('content')
<public-catalog-page
        :heading='@json($heading)'
        :description='@json($description)'
        :catalog-type='@json($catalogType)'
        :pagination-html='@json((string) $products->links())'
        :products='@json($catalogProducts)'
></public-catalog-page>
@endsection
