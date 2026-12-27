@extends('layouts.admin')

@section('title', 'Data Pelanggan')
@section('page-heading', 'Data Pelanggan')

@section('content')
<div id="kf-page">
    <customer-list-page
        :summary='@json($summary)'
        :customers='@json($customers->getCollection()->map(function ($customer) { return ["id" => $customer->id, "name" => $customer->name, "phone" => $customer->phone, "address" => $customer->address, "orders_count" => (int) $customer->orders_count, "last_order_date" => $customer->last_order_date ? \Carbon\Carbon::parse($customer->last_order_date)->format("d/m/Y") : null]; })->values())'
        :total='@json($customers->total())'
        :search='@json($search)'
        :pagination='@json((string) $customers->links())'
        :success='@json(session("success", ""))'
        :routes='@json(["index" => route("tailoring.customers.index"), "create" => route("tailoring.customers.create"), "edit" => route("tailoring.customers.edit", ["id" => "__ID__"])])'
    ></customer-list-page>
</div>

@endsection
