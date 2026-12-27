@extends('layouts.admin')

@section('title', 'Order')
@section('page-heading', 'Order')

@section('content')
<div id="kf-page">
    <order-menu
        :routes='@json(['books' => route('orders.books.create'), 'tailoring' => route('tailoring.po.create'), 'customers' => route('tailoring.customers.index'), 'invoices' => route('orders.invoices.index')])'
        logo-url="{{ asset('images/kaffah_hijab.png') }}"
    ></order-menu>
</div>

@endsection
