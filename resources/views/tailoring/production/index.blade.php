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

<style>
    .sp-page
    {
        --sp-gold: var(--kf-gold, #d9ad45);
        --sp-gold-light: var(--kf-gold-light, #f7e2a0);
        --sp-deep: var(--kf-gold-deep, #8a6414);
        --sp-ink: #17140e;
        --sp-line: #e7dfcd;
        --sp-soft: #faf6ec;
        --sp-muted: #7b7566;
        --sp-metal: var(--kf-gold-metal, linear-gradient(135deg, #fbeab0 0%, #dcb04a 42%, #a87b1c 68%, #f1d27c 100%));
        max-width: 64rem;
        margin: 0 auto;
        font-family: var(--kf-sans, system-ui, sans-serif);
        color: var(--sp-ink);
    }

    .sp-page *,
    .sp-page *::before,
    .sp-page *::after
    {
        box-sizing: border-box;
    }

    .sp-page svg
    {
        width: 20px;
        height: 20px;
        flex: none;
    }

    .sp-intro
    {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 16px;
    }

    .sp-crumb
    {
        margin: 0;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: .18em;
        text-transform: uppercase;
        color: var(--sp-deep);
    }

    .sp-title
    {
        margin: 6px 0 0;
        font: 700 25px/1.15 var(--kf-serif, Georgia, serif);
    }

    .sp-desc
    {
        margin: 6px 0 0;
        font-size: 14px;
        line-height: 1.5;
        color: var(--sp-muted);
    }

    .sp-back
    {
        flex: none;
        display: grid;
        place-items: center;
        width: 46px;
        height: 46px;
        border: 1px solid var(--sp-line);
        border-radius: 15px;
        background: #fff;
        color: var(--sp-ink);
    }

    .sp-back:hover
    {
        border-color: var(--sp-gold);
    }

    .sp-alert
    {
        margin-bottom: 16px;
        padding: 14px 16px;
        border-radius: 16px;
        font-size: 14px;
        line-height: 1.5;
    }

    .sp-alert.ok
    {
        border: 1px solid #bfe0c1;
        background: #eef8ee;
        color: #1f5a27;
        font-weight: 700;
    }

    .sp-alert.bad
    {
        border: 1px solid #f0c3bd;
        background: #fdf0ee;
        color: #8e2a20;
    }

    .sp-stats
    {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px;
        margin-bottom: 16px;
    }

    .sp-stat
    {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        min-height: 78px;
        padding: 12px 16px;
        border: 1px solid var(--sp-line);
        border-radius: 18px;
        background: #fff;
    }

    .sp-stat span
    {
        font-size: 12px;
        font-weight: 700;
        line-height: 1.35;
        color: var(--sp-muted);
    }

    .sp-stat strong
    {
        font: 700 28px/1 var(--kf-serif, Georgia, serif);
    }

    .sp-card
    {
        margin-bottom: 16px;
        border: 1px solid var(--sp-line);
        border-radius: 24px;
        background: #fff;
        box-shadow: 0 16px 32px -26px rgba(23, 20, 14, .55);
    }

    .sp-filter
    {
        display: grid;
        grid-template-columns: minmax(0, 1fr);
        gap: 16px;
        padding: 18px;
    }

    .sp-field
    {
        display: grid;
        gap: 7px;
        min-width: 0;
    }

    .sp-label
    {
        font-size: 13px;
        font-weight: 700;
        color: #3b362b;
    }

    .sp-input,
    .sp-select
    {
        display: block;
        width: 100%;
        min-height: 52px;
        padding: 0 14px;
        border: 1.5px solid var(--sp-line);
        border-radius: 15px;
        background-color: var(--sp-soft);
        color: var(--sp-ink);
        font: 500 16px var(--kf-sans, system-ui, sans-serif);
        outline: none;
        -webkit-appearance: none;
        appearance: none;
    }

    .sp-select
    {
        padding-right: 40px;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%238a6414' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 12px center;
        background-size: 18px;
    }

    .sp-input:focus,
    .sp-select:focus
    {
        border-color: var(--sp-gold);
        background-color: #fff;
        box-shadow: 0 0 0 4px rgba(217, 173, 69, .22);
    }

    .sp-actions
    {
        display: flex;
        gap: 8px;
    }

    .sp-btn
    {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 52px;
        padding: 0 22px;
        border: 1.5px solid transparent;
        border-radius: 15px;
        font: 800 14px var(--kf-sans, system-ui, sans-serif);
        text-decoration: none;
        cursor: pointer;
    }

    .sp-btn.dark
    {
        flex: 1;
        background: var(--sp-ink);
        color: var(--sp-gold-light);
    }

    .sp-btn.light
    {
        border-color: var(--sp-line);
        background: #fff;
        color: #4a4538;
    }

    .sp-btn.gold
    {
        background: var(--sp-metal);
        color: #0b0a08;
    }

    .sp-order
    {
        overflow: hidden;
    }

    .sp-order-info
    {
        padding: 18px;
    }

    .sp-order-head
    {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
    }

    .sp-code
    {
        margin: 0;
        font: 700 21px/1.2 var(--kf-serif, Georgia, serif);
        overflow-wrap: anywhere;
    }

    .sp-pill
    {
        padding: 5px 12px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 800;
    }

    .sp-pill.is-progress
    {
        background: #f4ecd6;
        color: var(--sp-deep);
    }

    .sp-pill.is-ready
    {
        background: #e8f0fc;
        color: #1d4f99;
    }

    .sp-pill.is-done
    {
        background: #e8f5e8;
        color: #1f6a2b;
    }

    .sp-pill.is-cancel
    {
        background: #fdf0ee;
        color: #8e2a20;
    }

    .sp-name
    {
        margin: 12px 0 0;
        font-size: 15px;
        font-weight: 700;
    }

    .sp-phone
    {
        margin: 3px 0 0;
        font-size: 12.5px;
        color: var(--sp-muted);
    }

    .sp-meta
    {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 10px;
        margin-top: 14px;
        padding-top: 12px;
        border-top: 1px dashed var(--sp-line);
    }

    .sp-meta span
    {
        display: block;
        font-size: 11px;
        color: var(--sp-muted);
    }

    .sp-meta strong
    {
        display: block;
        margin-top: 3px;
        font-size: 12.5px;
    }

    .sp-update
    {
        display: grid;
        grid-template-columns: minmax(0, 1fr) auto;
        align-items: end;
        gap: 8px;
        padding: 14px 18px 18px;
        border-top: 1px solid var(--sp-line);
        background: #fffdf8;
    }

    .sp-empty
    {
        padding: 36px 20px;
        text-align: center;
    }

    .sp-empty-icon
    {
        display: grid;
        place-items: center;
        width: 56px;
        height: 56px;
        margin: 0 auto;
        border-radius: 18px;
        background: var(--sp-ink);
        color: var(--sp-gold-light);
    }

    .sp-empty h3
    {
        margin: 16px 0 0;
        font: 700 21px/1.2 var(--kf-serif, Georgia, serif);
    }

    .sp-empty p
    {
        margin: 6px 0 18px;
        font-size: 13px;
        line-height: 1.5;
        color: var(--sp-muted);
    }

    .sp-page :focus-visible
    {
        outline: 2px solid var(--sp-gold);
        outline-offset: 2px;
    }

    @media (min-width: 768px)
    {
        .sp-stats
        {
            grid-template-columns: repeat(4, minmax(0, 1fr));
        }

        .sp-filter
        {
            grid-template-columns: minmax(0, 1fr) 15rem auto;
            align-items: end;
            padding: 20px 26px;
        }

        .sp-order-info,
        .sp-update
        {
            padding-left: 26px;
            padding-right: 26px;
        }
    }
</style>
@endsection
