@extends('layouts.admin')

@section('title', 'Status Pengerjaan')
@section('page-heading', 'Status Pengerjaan')

@section('content')
<div id="kf-page">
    <production-page
        :summary='@json($summary)'
        :orders='@json($orders->getCollection()->map(function ($order) { return ["id" => $order->id, "order_code" => $order->order_code, "status" => $order->status, "customer_name" => $order->customer_name, "customer_phone" => $order->customer_phone, "order_date" => \Carbon\Carbon::parse($order->order_date)->format("d M Y"), "due_date" => $order->due_date ? \Carbon\Carbon::parse($order->due_date)->format("d M Y") : null, "items_count" => (int) $order->items_count]; })->values())'
        :statuses='@json($statuses)'
        :search='@json($search)'
        :selected-status='@json($selectedStatus)'
        :pagination='@json((string) $orders->links())'
        :csrf='@json(csrf_token())'
        :success='@json(session("success", ""))'
        :errors='@json($errors->all())'
        :routes='@json(["index" => route("tailoring.production.index"), "update" => route("tailoring.production.update", ["id" => "__ID__"]), "tailoring" => route("tailoring.index"), "create" => route("tailoring.po.create")])'
    ></production-page>
</div>

@endsection
