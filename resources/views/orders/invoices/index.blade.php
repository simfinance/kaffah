@extends('layouts.admin')

@section('title', 'Invoice')
@section('page-heading', 'Invoice')

@section('content')
<div id="kf-page">
    <invoice-list-page
        :book-orders='@json($bookOrders->getCollection()->map(function ($order) { return ["id" => $order->id, "order_number" => $order->order_number, "order_date" => \Carbon\Carbon::parse($order->order_date)->format("d/m/Y"), "customer_name" => $order->customer_name, "customer_phone" => $order->customer_phone, "total_amount" => (float) $order->total_amount, "shipping_cost" => (float) $order->shipping_cost]; })->values())'
        :tailoring-orders='@json($tailoringOrders->getCollection()->map(function ($order) { return ["id" => $order->id, "order_number" => $order->order_number, "order_date" => \Carbon\Carbon::parse($order->order_date)->format("d/m/Y"), "customer_name" => $order->customer_name, "customer_phone" => $order->customer_phone, "total_amount" => (float) $order->total_amount, "shipping_cost" => (float) $order->shipping_cost]; })->values())'
        :book-total='@json($bookOrders->total())'
        :tailoring-total='@json($tailoringOrders->total())'
        :book-pagination='@json((string) $bookOrders->links())'
        :tailoring-pagination='@json((string) $tailoringOrders->links())'
        :routes='@json(["orders" => route("orders.index"), "bookCreate" => route("orders.books.create"), "tailoringCreate" => route("tailoring.po.create"), "show" => route("orders.invoices.show", ["type" => "__TYPE__", "id" => "__ID__"])])'
    ></invoice-list-page>
</div>
@endsection
