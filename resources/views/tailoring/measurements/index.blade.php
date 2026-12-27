@extends('layouts.admin')

@section('title', 'Data Ukuran')
@section('page-heading', 'Data Ukuran')

@section('content')
<div id="kf-page">
    <measurement-list-page
        :summary='@json(["total" => $summary["total"], "customers" => $summary["customers"], "latest" => $summary["latest"] ? \Carbon\Carbon::parse($summary["latest"])->format("d/m/y") : null])'
        :measurements='@json($measurements->getCollection()->map(function ($item) { $labels = ["baju" => "Baju", "celana_rok" => "Celana / Rok", "jilbab" => "Jilbab", "custom" => "Custom"]; return ["id" => $item->id, "customer_name" => $item->customer_name, "customer_phone" => $item->customer_phone, "measured_at" => \Carbon\Carbon::parse($item->measured_at)->format("d M Y"), "type_label" => $labels[$item->measurement_type] ?? "Ukuran", "size_label" => $item->size_label_custom ?: $item->size_label]; })->values())'
        :total='@json($measurements->total())'
        :search='@json($search)'
        :pagination='@json((string) $measurements->appends(["q" => $search])->links())'
        :success='@json(session("success", ""))'
        :routes='@json(["index" => route("tailoring.measurements.index"), "create" => route("tailoring.measurements.create"), "edit" => route("tailoring.measurements.edit", ["id" => "__ID__"])])'
    ></measurement-list-page>
</div>

@endsection
