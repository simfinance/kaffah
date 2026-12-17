@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-heading', 'Dashboard')

@section('content')
<div id="kf-page">
    <dashboard-page
        user-name="{{ auth()->user()->name }}"
        :summary='@json($summary)'
        :latest-orders='@json($latestOrders->values())'
        :latest-tailoring='@json($latestTailoring->values())'
        :routes='@json(['tailoring' => route('tailoring.index'), 'orders' => route('orders.index'), 'catalog' => route('admin.catalog.index'), 'books' => route('catalog.books')])'
    ></dashboard-page>
</div>
@endsection
