@extends('layouts.admin')

@section('title', 'PO Jahit')
@section('page-heading', 'Input PO Jahit')

@section('content')
<div id="kf-page">
    <tailoring-po-page
        :expeditions='@json($expeditions)'
        :old='@json(old())'
        :errors='@json($errors->all())'
        :routes='@json(["store" => route("tailoring.po.store"), "tailoring" => route("tailoring.index"), "customerSuggestions" => route("tailoring.customers.suggestions")])'
        csrf="{{ csrf_token() }}"
        success="{{ session('success') }}"
    ></tailoring-po-page>
</div>
@endsection
