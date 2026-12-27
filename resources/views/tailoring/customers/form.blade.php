@extends('layouts.admin')

@section('title', $customer ? 'Edit Pelanggan' : 'Tambah Pelanggan')
@section('page-heading', $customer ? 'Edit Pelanggan' : 'Tambah Pelanggan')

@section('content')
<div id="kf-page">
    <customer-form-page
        :customer='@json($customer ? ["id" => $customer->id, "name" => $customer->name, "phone" => $customer->phone, "address" => $customer->address] : null)'
        :form-action='@json($formAction)'
        :form-method='@json($formMethod)'
        :csrf='@json(csrf_token())'
        :routes='@json(["index" => route("tailoring.customers.index")])'
        :errors='@json($errors->all())'
        :field-errors='@json($errors->getMessages())'
        :old='@json(old())'
    ></customer-form-page>
</div>

@endsection
