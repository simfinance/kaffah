@extends('layouts.admin')

@section('title', $measurement ? 'Edit Data Ukuran' : 'Catat Ukuran')
@section('page-heading', $measurement ? 'Edit Data Ukuran' : 'Catat Ukuran')

@section('content')
<div id="kf-page">
    <measurement-form-page
        :measurement='@json($measurement ? ["id" => $measurement->id, "customer_id" => $measurement->customer_id, "measurement_type" => $measurement->measurement_type, "size_label" => $measurement->size_label, "size_label_custom" => $measurement->size_label_custom, "measured_at" => $measurement->measured_at, "measurements" => $measurement->measurements, "custom_measurements" => $measurement->custom_measurements, "notes" => $measurement->notes] : null)'
        :customers='@json($customers->map(function ($customer) { return ["id" => $customer->id, "name" => $customer->name, "phone" => $customer->phone]; })->values())'
        :measurement-types='@json($measurementTypes)'
        :form-action='@json($formAction)'
        :form-method='@json($formMethod)'
        :csrf='@json(csrf_token())'
        :errors='@json($errors->all())'
        :old='@json(old())'
        :routes='@json(["index" => route("tailoring.measurements.index"), "customerCreate" => route("tailoring.customers.create")])'
    ></measurement-form-page>
</div>

@endsection
