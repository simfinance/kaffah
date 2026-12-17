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

<style>
    .iv-page {
        max-width: 920px;
        margin: 0 auto;
        color: #211d15;
        font-family: var(--kf-sans, system-ui, sans-serif);
    }

    .iv-success {
        margin-bottom: 14px;
        padding: 12px 15px;
        border: 1px solid #bfe0c1;
        border-radius: 12px;
        background: #eef8ee;
        color: #1f5a27;
        font-size: 12px;
        font-weight: 700;
    }

    .iv-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 16px;
    }

    .iv-back,
    .iv-download {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 43px;
        padding: 0 15px;
        border-radius: 12px;
        font-size: 11px;
        font-weight: 800;
        text-decoration: none;
        cursor: pointer;
    }

    .iv-back {
        border: 1px solid #e8e0d0;
        background: #fff;
        color: #8a6414;
    }

    .iv-download {
        border: 0;
        background: linear-gradient(135deg, #fbeab0, #dcb04a 55%, #a87b1c);
        color: #211d15;
    }

    .iv-toolbar-actions {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
    }

    .iv-whatsapp {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 43px;
        padding: 0 15px;
        border: 0;
        border-radius: 12px;
        background: #168b50;
        color: #fff;
        font-size: 11px;
        font-weight: 800;
        cursor: pointer;
    }

    .iv-whatsapp:disabled,
    .iv-download:disabled {
        opacity: .6;
        cursor: wait;
    }

    @media (max-width: 620px) {
        .iv-toolbar {
            align-items: stretch;
            flex-direction: column;
        }

        .iv-toolbar-actions {
            display: grid;
            grid-template-columns: 1fr;
        }
    }

    .iv-paper {
        width: 100%;
        padding: 38px 42px;
        border: 1px solid #e9e1d1;
        border-radius: 8px;
        background: #fff;
        box-shadow: 0 18px 50px rgba(35, 29, 17, .08);
        box-sizing: border-box;
    }

    .iv-brand {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 13px;
        margin-bottom: 25px;
        text-align: left;
    }

    .iv-brand img {
        width: 74px;
        height: 74px;
        object-fit: contain;
    }

    .iv-brand span,
    .iv-brand small {
        display: block;
    }

    .iv-brand span {
        font-family: var(--kf-serif);
        font-size: 28px;
        font-weight: 700;
        letter-spacing: .08em;
    }

    .iv-brand small {
        margin-top: 2px;
        color: #8a6414;
        font-size: 8px;
        font-weight: 800;
        letter-spacing: .25em;
    }

    .iv-rule {
        height: 2px;
        margin-bottom: 22px;
        background: linear-gradient(90deg, #211d15, #d9ad45, #211d15);
    }

    .iv-meta {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 22px;
        margin-bottom: 25px;
        font-size: 11px;
    }

    .iv-meta div,
    .iv-meta address {
        display: grid;
        align-content: start;
        gap: 6px;
        min-width: 0;
    }

    .iv-meta address {
        font-style: normal;
    }

    .iv-meta strong {
        color: #211d15;
        font-weight: 800;
    }

    .iv-meta span {
        color: #6f695d;
        line-height: 1.5;
        overflow-wrap: anywhere;
    }

    .iv-table-wrap {
        width: 100%;
        overflow: visible;
    }

    .iv-table {
        width: 100%;
        table-layout: fixed;
        border-collapse: collapse;
        font-size: 10px;
    }

    .iv-col-product {
        width: 30%;
    }

    .iv-col-code {
        width: 18%;
    }

    .iv-col-price {
        width: 20%;
    }

    .iv-col-qty {
        width: 8%;
    }

    .iv-col-amount {
        width: 24%;
    }

    .iv-table th {
        padding: 11px 8px;
        background: #f5f0e5;
        color: #514833;
        font-size: 9px;
        font-weight: 800;
        text-align: left;
        overflow-wrap: anywhere;
    }

    .iv-table td {
        padding: 12px 8px;
        border-bottom: 1px solid #eee8db;
        color: #5f594d;
        line-height: 1.5;
        overflow-wrap: anywhere;
        vertical-align: top;
    }

    .iv-table td strong {
        color: #211d15;
    }

    .iv-right {
        text-align: right !important;
    }

    .iv-center {
        text-align: center !important;
    }

    .iv-summary {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 28px;
        margin-top: 26px;
        font-size: 10px;
    }

    .iv-payment strong {
        font-size: 11px;
    }

    .iv-payment-note {
        margin: 8px 0 10px;
        color: #777064;
        line-height: 1.7;
    }

    .iv-bank-list {
        display: grid;
        gap: 8px;
    }

    .iv-bank {
        display: grid;
        gap: 3px;
        padding: 9px 10px;
        border: 1px solid #eee8db;
        border-radius: 8px;
        background: #fcfaf5;
        color: #6f695d;
        line-height: 1.5;
        overflow-wrap: anywhere;
    }

    .iv-bank strong {
        color: #8a6414;
        font-size: 10px;
    }

    .iv-bank-number {
        color: #211d15;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: .03em;
    }

    .iv-total {
        display: grid;
        align-content: start;
        gap: 12px;
    }

    .iv-total div {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }

    .iv-total span {
        color: #6f695d;
    }

    .iv-total strong {
        color: #211d15;
        text-align: right;
        overflow-wrap: anywhere;
    }

    .iv-grand {
        padding-top: 12px;
        border-top: 1px solid #d9ad45;
        font-size: 12px;
    }

    .iv-grand strong {
        color: #8a6414;
        font-size: 14px;
    }

    .iv-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-top: 34px;
        padding-top: 14px;
        border-top: 1px solid #eee8db;
        color: #8b8475;
        font-size: 9px;
    }

    .iv-footer small {
        font-size: 8px;
    }

    @media (max-width: 620px) {
        .iv-paper {
            padding: 24px 14px;
        }

        .iv-meta,
        .iv-summary {
            grid-template-columns: 1fr;
        }

        .iv-meta {
            gap: 14px;
        }

        .iv-brand img {
            width: 58px;
            height: 58px;
        }

        .iv-brand span {
            font-size: 23px;
        }

        .iv-table {
            font-size: 8px;
        }

        .iv-table th {
            padding: 8px 4px;
            font-size: 7px;
        }

        .iv-table td {
            padding: 9px 4px;
        }

        .iv-footer {
            align-items: flex-start;
            flex-direction: column;
        }
    }
</style>

<script src="https://unpkg.com/html-to-image"></script>
@endsection
