@extends('layouts.admin')

@section('title', 'Invoice')
@section('page-heading', 'Invoice')

@section('content')
<div class="oi-page">
    <div class="oi-intro">
        <div>
            <p class="oi-eyebrow">ORDER MANAGEMENT</p>
            <h2>Daftar Invoice</h2>
            <p>Pilih transaksi untuk melihat dan mengunduh invoice buku.</p>
        </div>
        <a href="{{ route('orders.index') }}" class="oi-back">Kembali ke Order</a>
    </div>

    <div class="oi-card">
        @if ($orders->isEmpty())
            <div class="oi-empty">
                <h3>Belum ada transaksi buku</h3>
                <p>Invoice akan muncul di sini setelah order buku dibuat.</p>
                <a href="{{ route('orders.books.create') }}">Buat Order Buku</a>
            </div>
        @else
            <div class="oi-table-wrap">
                <table class="oi-table">
                    <thead>
                        <tr>
                            <th>No. Invoice</th>
                            <th>Tanggal</th>
                            <th>Pelanggan</th>
                            <th class="oi-right">Total</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($orders as $order)
                            <tr>
                                <td>
                                    <strong>{{ $order->order_number }}</strong>
                                    <small>Order #{{ $order->id }}</small>
                                </td>
                                <td>{{ \Carbon\Carbon::parse($order->order_date)->format('d/m/Y') }}</td>
                                <td>
                                    <strong>{{ $order->customer_name ?: 'Pelanggan' }}</strong>
                                    <small>{{ $order->customer_phone ?: '—' }}</small>
                                </td>
                                <td class="oi-right oi-amount">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                                <td class="oi-action">
                                    <a href="{{ route('orders.invoices.show', $order->id) }}">Lihat Invoice <span>↗</span></a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="oi-pagination">{{ $orders->links() }}</div>
        @endif
    </div>
</div>

<style>
    .oi-page {
        color: #211d15;
        font-family: var(--kf-sans, system-ui, sans-serif);
    }

    .oi-intro {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 14px;
        margin-bottom: 20px;
    }

    .oi-eyebrow {
        margin: 0;
        color: #8a6414;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .2em;
    }

    .oi-intro h2 {
        margin: 7px 0 4px;
        font-family: var(--kf-serif);
        font-size: 34px;
        font-weight: 700;
    }

    .oi-intro p:last-child {
        margin: 0;
        color: #817b6e;
        font-size: 13px;
    }

    .oi-back {
        flex: none;
        padding: 11px 14px;
        border: 1px solid #e8e0d0;
        border-radius: 13px;
        background: #fff;
        color: #8a6414;
        font-size: 11px;
        font-weight: 800;
        text-decoration: none;
    }

    .oi-card {
        overflow: hidden;
        border: 1px solid #e8e0d0;
        border-radius: 20px;
        background: #fff;
        box-shadow: 0 10px 25px rgba(45, 37, 22, .05);
    }

    .oi-table-wrap {
        overflow-x: auto;
    }

    .oi-table {
        width: 100%;
        border-collapse: collapse;
        white-space: nowrap;
    }

    .oi-table th {
        padding: 14px 16px;
        background: #faf7ef;
        color: #8a6414;
        font-size: 9px;
        font-weight: 800;
        letter-spacing: .12em;
        text-align: left;
        text-transform: uppercase;
    }

    .oi-table td {
        padding: 15px 16px;
        border-top: 1px solid #f1ecdf;
        color: #615b4e;
        font-size: 11px;
    }

    .oi-table td strong,
    .oi-table td small {
        display: block;
    }

    .oi-table td strong {
        color: #29251d;
        font-size: 11px;
    }

    .oi-table td small {
        margin-top: 4px;
        color: #a29a89;
        font-size: 9px;
    }

    .oi-right {
        text-align: right !important;
    }

    .oi-amount {
        color: #8a6414 !important;
        font-weight: 800;
    }

    .oi-action {
        text-align: right;
    }

    .oi-action a {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 9px 12px;
        border-radius: 10px;
        background: #211d15;
        color: #f7e2a0;
        font-size: 10px;
        font-weight: 800;
        text-decoration: none;
    }

    .oi-pagination {
        padding: 14px 16px;
        border-top: 1px solid #f1ecdf;
    }

    .oi-empty {
        padding: 50px 20px;
        text-align: center;
    }

    .oi-empty h3 {
        margin: 0;
        font-family: var(--kf-serif);
        font-size: 25px;
    }

    .oi-empty p {
        color: #817b6e;
        font-size: 12px;
    }

    .oi-empty a {
        display: inline-flex;
        margin-top: 8px;
        padding: 10px 14px;
        border-radius: 11px;
        background: #211d15;
        color: #f7e2a0;
        font-size: 11px;
        font-weight: 800;
        text-decoration: none;
    }
</style>
@endsection
