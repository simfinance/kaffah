@extends('layouts.admin')

@section('title', 'Invoice ' . $order->order_number)
@section('page-heading', 'Invoice')

@section('content')
<div id="kf-page">
    <invoice-detail-page
        :invoice='@json(["id" => $order->id, "order_number" => $order->order_number, "order_date" => \Carbon\Carbon::parse($order->order_date)->format("d/m/Y"), "customer_name" => $order->customer_name, "customer_address" => $order->customer_address, "customer_phone" => $order->customer_phone, "invoice_type" => $order->invoice_type, "total_amount" => (float) $order->total_amount, "discount_total" => (float) $order->discount_total, "shipping_cost" => (float) $order->shipping_cost, "grand_total" => (float) $order->grand_total, "expedition" => $order->expedition])'
        :items='@json($items->map(function ($item) { return ["id" => $item->id, "product_name" => $item->product_name, "product_code" => $item->product_code, "price" => (float) $item->price, "qty" => (float) $item->qty, "subtotal" => $item->subtotal === null ? null : (float) $item->subtotal, "total" => (float) $item->total]; })->values())'
        :bank-accounts='@json($bankAccounts->map(function ($account) { return ["id" => $account->id, "bank_name" => $account->bank_name, "account_number" => $account->account_number, "account_holder" => $account->account_holder]; })->values())'
        :success='@json(session("success", ""))'
        :logo-url='@json(asset("images/kaffah_hijab.png"))'
        :routes='@json(["index" => route("orders.invoices.index")])'
        :customer-phone='@json(preg_replace("/[^0-9]/", "", (string) $order->customer_phone))'
        :whatsapp-message='@json("Berikut invoice Kaffah Store " . $order->order_number . ". Terima kasih telah berbelanja.")'
    ></invoice-detail-page>
</div>


<script src="https://unpkg.com/html-to-image"></script>
@endsection
