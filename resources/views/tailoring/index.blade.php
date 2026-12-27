@extends('layouts.admin')

@section('title', 'Tailoring')
@section('page-heading', 'Tailoring')

@section('content')
<div id="kf-page">
    <tailoring-menu
        :routes='@json(['po' => route('tailoring.po.create'), 'customers' => route('tailoring.customers.index'), 'measurements' => route('tailoring.measurements.index'), 'production' => route('tailoring.production.index')])'
        logo-url="{{ asset('images/kaffah_hijab.png') }}"
    ></tailoring-menu>
</div>

@endsection
