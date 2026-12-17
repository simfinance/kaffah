@extends('layouts.admin')

@section('title', 'PO Jahit')
@section('page-heading', 'Input PO Jahit')

@php
    $sizeLabels = ['XS', 'S', 'M', 'L', 'XL', 'XXL', 'XXXL'];
    $shippingOpen = old('expedition') || old('shipping_address') || old('shipping_cost');
@endphp

@section('content')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
<style>
    .po-page { --po-gold: var(--kf-gold, #d9ad45); --po-gold-light: var(--kf-gold-light, #f7e2a0); --po-deep: var(--kf-gold-deep, #8a6414); --po-ink: #17140e; --po-line: #e7dfcd; --po-soft: #faf6ec; --po-muted: #7b7566; --po-danger: #b4322a; --po-metal: var(--kf-gold-metal, linear-gradient(135deg, #fbeab0 0%, #dcb04a 42%, #a87b1c 68%, #f1d27c 100%)); max-width: 64rem; margin: 0 auto; font-family: var(--kf-sans, system-ui, sans-serif); color: var(--po-ink); }
    .po-page *, .po-page *::before, .po-page *::after { box-sizing: border-box; }
    .po-page [hidden] { display: none !important; }
    .po-page svg { width: 20px; height: 20px; flex: none; }

    /* Pengantar */
    .po-intro { display: flex; align-items: flex-start; justify-content: space-between; gap: 12px; margin-bottom: 16px; }
    .po-crumb { margin: 0; font-size: 11px; font-weight: 800; letter-spacing: .18em; text-transform: uppercase; color: var(--po-deep); }
    .po-intro p:last-child { margin: 6px 0 0; font-size: 14px; line-height: 1.5; color: var(--po-muted); }
    .po-back { flex: none; display: grid; place-items: center; width: 46px; height: 46px; border: 1px solid var(--po-line); border-radius: 15px; background: #fff; color: var(--po-ink); transition: border-color .2s, transform .12s; }
    .po-back:hover { border-color: var(--po-gold); }
    .po-back:active { transform: scale(.94); }

    /* Langkah */
    .po-steps { display: grid; grid-template-columns: repeat(3, 1fr); gap: 8px; margin-bottom: 16px; }
    .po-step { display: flex; align-items: center; justify-content: center; gap: 8px; min-height: 46px; padding: 0 6px; border: 1px solid var(--po-line); border-radius: 15px; background: #fff; font-size: 12px; font-weight: 700; color: var(--po-muted); text-decoration: none; transition: .2s; }
    .po-step b { display: grid; place-items: center; flex: none; width: 22px; height: 22px; border-radius: 50%; background: #efe8d6; color: var(--po-deep); font-size: 11px; }
    .po-step.is-on { border-color: var(--po-gold); background: #fffaf0; color: var(--po-ink); }
    .po-step.is-on b { background: var(--po-metal); color: #0b0a08; }

    /* Notifikasi */
    .po-alert { margin-bottom: 16px; padding: 14px 16px; border-radius: 16px; font-size: 14px; line-height: 1.5; }
    .po-alert.ok { border: 1px solid #bfe0c1; background: #eef8ee; color: #1f5a27; font-weight: 700; }
    .po-alert.bad { border: 1px solid #f0c3bd; background: #fdf0ee; color: #8e2a20; }
    .po-alert ul { margin: 8px 0 0; padding-left: 18px; }

    /* Kartu bagian */
    .po-card { margin-bottom: 16px; border: 1px solid var(--po-line); border-radius: 24px; background: #fff; box-shadow: 0 16px 32px -26px rgba(23,20,14,.55); scroll-margin-top: 96px; }
    .po-card-head { display: flex; align-items: center; gap: 12px; padding: 18px 18px 8px; }
    .po-badge { display: grid; place-items: center; flex: none; width: 42px; height: 42px; border-radius: 14px; background: var(--po-ink); color: var(--po-gold-light); }
    .po-card-head h3 { margin: 0; font: 700 23px/1.15 var(--kf-serif, Georgia, serif); }
    .po-card-head p { margin: 3px 0 0; font-size: 12.5px; line-height: 1.4; color: var(--po-muted); }
    .po-card-body { display: grid; gap: 18px; padding: 14px 18px 20px; }
    details.po-card > summary { list-style: none; cursor: pointer; }
    details.po-card > summary::-webkit-details-marker { display: none; }
    details.po-card > summary .po-card-head { padding-bottom: 18px; }
    details.po-card[open] > summary .po-card-head { padding-bottom: 8px; }
    .po-pill { margin-left: auto; padding: 4px 10px; border-radius: 999px; background: #f4ecd6; color: var(--po-deep); font-size: 11px; font-weight: 800; letter-spacing: .04em; }
    details > summary .po-chev { transition: transform .2s; color: var(--po-muted); }
    details[open] > summary .po-chev { transform: rotate(180deg); }

    /* Form */
    .po-grid { display: grid; gap: 18px; }
    .po-grid.c2 { grid-template-columns: 1fr; }
    .po-grid.item { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px; }
    .po-grid .w2 { grid-column: 1 / -1; }
    .po-grid .w4 { grid-column: 1 / -1; }
    .po-field { display: grid; gap: 7px; min-width: 0; align-content: start; }
    .po-label { display: flex; align-items: center; gap: 4px; font-size: 13px; font-weight: 700; color: #3b362b; }
    .po-req { color: var(--po-danger); }
    .po-label.split { justify-content: space-between; }
    .po-input, .po-select, .po-textarea { display: block; width: 100%; min-height: 52px; padding: 0 14px; border: 1.5px solid var(--po-line); border-radius: 15px; background: var(--po-soft); color: var(--po-ink); font: 500 16px var(--kf-sans, system-ui, sans-serif); outline: none; transition: border-color .2s, box-shadow .2s, background .2s; -webkit-appearance: none; appearance: none; }
    .po-textarea { padding: 13px 14px; min-height: 88px; line-height: 1.45; resize: vertical; }
    .po-input::placeholder, .po-textarea::placeholder { color: #aaa38f; }
    .po-input:focus, .po-select:focus, .po-textarea:focus { border-color: var(--po-gold); background: #fff; box-shadow: 0 0 0 4px rgba(217,173,69,.22); }
    .po-input:user-invalid { border-color: #c9473b; }
    .po-select { padding-right: 40px; background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%238a6414' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E"); background-repeat: no-repeat; background-position: right 12px center; background-size: 18px; }
    .po-page .select2-container { width: 100% !important; }
    .po-page .select2-container--default .select2-selection--single { display: flex; align-items: center; min-height: 52px; border: 1.5px solid var(--po-line); border-radius: 15px; background: var(--po-soft); }
    .po-page .select2-container--default .select2-selection--single .select2-selection__rendered { padding-left: 14px; color: var(--po-ink); font-size: 15px; }
    .po-page .select2-container--default .select2-selection--single .select2-selection__arrow { top: 12px; right: 10px; }
    .po-page .select2-container--default.select2-container--open .select2-selection--single { border-color: var(--po-gold); box-shadow: 0 0 0 4px rgba(217,173,69,.22); }
    .po-page .select2-dropdown { overflow: hidden; border: 1px solid var(--po-line); border-radius: 12px; }
    .po-page .select2-search--dropdown .select2-search__field { padding: 9px 10px; border: 1px solid var(--po-line); border-radius: 8px; outline: none; }
    .po-input[type=number] { -moz-appearance: textfield; }
    .po-input[type=number]::-webkit-outer-spin-button, .po-input[type=number]::-webkit-inner-spin-button { -webkit-appearance: none; margin: 0; }
    .po-help { margin: 0; font-size: 12px; line-height: 1.5; color: var(--po-muted); }
    .po-err { margin: 0; font-size: 12px; font-weight: 700; color: var(--po-danger); }
    .po-affix { position: relative; }
    .po-affix > span { position: absolute; top: 50%; transform: translateY(-50%); font-size: 13px; font-weight: 800; color: var(--po-deep); pointer-events: none; }
    .po-affix.pre > span { left: 14px; }
    .po-affix.pre .po-input { padding-left: 42px; }
    .po-affix.suf > span { right: 14px; }
    .po-affix.suf .po-input { padding-right: 44px; }
    .po-tag { padding: 3px 9px; border-radius: 999px; background: #e8f5e8; color: #1f6a2b; font-size: 11px; font-weight: 800; }

    /* Pencarian customer */
    .po-wrap { position: relative; }
    .po-sugg { position: absolute; z-index: 30; left: 0; right: 0; top: calc(100% + 6px); max-height: 272px; overflow-y: auto; border: 1px solid var(--po-line); border-radius: 18px; background: #fff; box-shadow: 0 26px 44px -20px rgba(23,20,14,.5); }
    .po-sugg button { display: flex; align-items: center; gap: 12px; width: 100%; min-height: 60px; padding: 8px 14px; border: 0; border-bottom: 1px solid #f3edde; background: #fff; text-align: left; cursor: pointer; font-family: inherit; }
    .po-sugg button:last-child { border-bottom: 0; }
    .po-sugg button:hover, .po-sugg button:focus-visible { background: #fff8e4; outline: none; }
    .po-sugg-av { display: grid; place-items: center; flex: none; width: 38px; height: 38px; border-radius: 50%; background: var(--po-metal); font-size: 14px; font-weight: 800; color: #0b0a08; }
    .po-sugg-name { display: block; font-size: 14px; font-weight: 700; color: var(--po-ink); }
    .po-sugg-sub { display: block; margin-top: 2px; font-size: 12px; color: var(--po-muted); }
    .po-sugg-note { padding: 14px; font-size: 13px; line-height: 1.5; color: var(--po-muted); }

    /* Pintasan tanggal */
    .po-quick { display: flex; flex-wrap: wrap; gap: 8px; }
    .po-quick button { min-height: 40px; padding: 0 14px; border: 1.5px solid var(--po-line); border-radius: 999px; background: #fff; color: #4a4538; font: 700 12.5px var(--kf-sans, system-ui, sans-serif); cursor: pointer; transition: .15s; }
    .po-quick button:hover { border-color: var(--po-gold); background: #fffaf0; }
    .po-quick button:active { transform: scale(.95); }

    /* Chip pilihan */
    .po-chips { display: flex; flex-wrap: wrap; gap: 8px; }
    .po-chip { position: relative; display: block; }
    .po-chip input { position: absolute; inset: 0; width: 100%; height: 100%; margin: 0; opacity: 0; cursor: pointer; }
    .po-chip span { display: inline-flex; align-items: center; min-height: 44px; padding: 0 16px; border: 1.5px solid var(--po-line); border-radius: 999px; background: #fff; color: #4a4538; font: 700 13px var(--kf-sans, system-ui, sans-serif); transition: .15s; }
    .po-chip input:checked + span { border-color: var(--po-ink); background: var(--po-ink); color: var(--po-gold-light); }
    .po-chip input:focus-visible + span { outline: 2px solid var(--po-gold); outline-offset: 2px; }

    /* Item pesanan */
    .po-items { display: grid; gap: 14px; }
    .po-item { overflow: hidden; border: 1.5px solid var(--po-line); border-radius: 22px; background: #fffdf8; }
    .po-item-head { display: flex; align-items: center; gap: 4px; padding: 4px 8px 4px 6px; }
    .po-toggle { display: flex; align-items: center; flex: 1; gap: 12px; min-width: 0; min-height: 62px; padding: 6px 8px; border: 0; background: none; text-align: left; font-family: inherit; color: inherit; cursor: pointer; }
    .po-num { display: grid; place-items: center; flex: none; width: 36px; height: 36px; border-radius: 12px; background: var(--po-metal); color: #0b0a08; font-size: 13px; font-weight: 800; }
    .po-item-text { flex: 1; min-width: 0; }
    .po-item-title { display: block; overflow: hidden; font-size: 15px; font-weight: 700; text-overflow: ellipsis; white-space: nowrap; }
    .po-item-text small { display: block; margin-top: 2px; font-size: 12px; color: var(--po-muted); }
    .po-item-text small b { color: var(--po-ink); }
    .po-toggle .po-chev { color: var(--po-muted); transition: transform .2s; }
    .po-item.is-collapsed .po-toggle .po-chev { transform: rotate(-90deg); }
    .po-remove { display: grid; place-items: center; flex: none; width: 46px; height: 46px; border: 0; border-radius: 14px; background: transparent; color: var(--po-danger); cursor: pointer; }
    .po-remove:hover { background: #fdf0ee; }
    .po-item-body { display: grid; gap: 16px; padding: 16px 16px 14px; border-top: 1px dashed var(--po-line); }
    .po-item.is-collapsed .po-item-body { display: none; }
    .po-qtybox { display: grid; grid-template-columns: 44px minmax(0, 1fr) 44px; align-items: stretch; overflow: hidden; border: 1.5px solid var(--po-line); border-radius: 15px; background: var(--po-soft); }
    .po-qtybox:focus-within { border-color: var(--po-gold); box-shadow: 0 0 0 4px rgba(217,173,69,.22); background: #fff; }
    .po-qtybox button { border: 0; background: transparent; color: var(--po-deep); cursor: pointer; display: grid; place-items: center; min-height: 49px; }
    .po-qtybox button:active { background: #f4ecd6; }
    .po-qtybox .po-input { min-height: 49px; padding: 0; border: 0; border-radius: 0; background: transparent; box-shadow: none; text-align: center; font-weight: 700; }
    .po-foot { display: flex; align-items: center; justify-content: space-between; padding-top: 12px; border-top: 1px solid #f0e9d8; font-size: 13px; color: var(--po-muted); }
    .po-foot strong { font: 700 20px var(--kf-serif, Georgia, serif); color: var(--po-ink); }

    /* Ukuran */
    .po-measure { border: 1.5px solid #ecd9a4; border-radius: 18px; background: linear-gradient(180deg, #fffbee, #fff6dc); }
    .po-measure > summary { display: flex; align-items: center; gap: 10px; min-height: 58px; padding: 0 14px; list-style: none; cursor: pointer; font-size: 14px; font-weight: 800; }
    .po-measure > summary::-webkit-details-marker { display: none; }
    .po-measure > summary svg:first-child { color: var(--po-deep); }
    .po-measure > summary .po-chev { margin-left: auto; transition: transform .2s; color: var(--po-deep); }
    .po-measure[open] > summary .po-chev { transform: rotate(180deg); }
    .po-measure-body { display: grid; gap: 16px; padding: 0 14px 16px; }
    .po-mfields { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; }
    .po-mfields:empty { display: none; }
    .po-mfields .po-label { font-size: 12.5px; }

    .po-add { display: flex; align-items: center; justify-content: center; gap: 10px; width: 100%; min-height: 56px; border: 1.5px dashed var(--po-gold); border-radius: 18px; background: #fffaf0; color: #6e4f0c; font: 800 14px var(--kf-sans, system-ui, sans-serif); cursor: pointer; transition: .15s; }
    .po-add:hover { background: #fff3d2; }
    .po-add:active { transform: scale(.98); }

    /* Bilah total */
    .po-bar { position: sticky; z-index: 20; bottom: calc(env(safe-area-inset-bottom, 0px) + 94px); display: flex; align-items: center; gap: 12px; padding: 12px 12px 12px 18px; border: 1px solid rgba(217,173,69,.5); border-radius: 24px; background: rgba(14,12,9,.96); -webkit-backdrop-filter: blur(14px); backdrop-filter: blur(14px); box-shadow: 0 22px 42px -16px rgba(11,10,8,.75); color: #fff; }
    .po-bar-total { flex: 1; min-width: 0; }
    .po-bar-total > span { display: block; font-size: 10px; font-weight: 700; letter-spacing: .18em; text-transform: uppercase; color: var(--po-gold); }
    .po-bar-total strong { display: block; overflow: hidden; font: 700 27px/1.15 var(--kf-serif, Georgia, serif); color: var(--po-gold-light); text-overflow: ellipsis; white-space: nowrap; font-variant-numeric: tabular-nums; }
    .po-bar-total small { display: block; overflow: hidden; font-size: 11px; color: #a89f8a; text-overflow: ellipsis; white-space: nowrap; }
    .po-save { display: flex; align-items: center; gap: 8px; flex: none; min-height: 54px; padding: 0 20px; border: 0; border-radius: 17px; background: var(--po-metal); color: #0b0a08; font: 800 14px var(--kf-sans, system-ui, sans-serif); cursor: pointer; box-shadow: 0 8px 20px -8px rgba(217,173,69,.7); transition: transform .12s, opacity .2s; }
    .po-save:active { transform: scale(.96); }
    .po-save[disabled] { opacity: .65; cursor: wait; }

    .po-page :focus-visible { outline: 2px solid var(--po-gold); outline-offset: 2px; }

    @media (min-width: 640px) {
        .po-grid.c2 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .po-grid .span2 { grid-column: 1 / -1; }
        .po-mfields { grid-template-columns: repeat(3, minmax(0, 1fr)); }
        .po-card-head, .po-card-body { padding-left: 26px; padding-right: 26px; }
        .po-item-body { padding: 18px 22px 16px; }
    }
    @media (min-width: 768px) {
        .po-grid.item { grid-template-columns: repeat(4, minmax(0, 1fr)); }
        .po-grid .w2 { grid-column: span 2; }
        .po-grid .w4 { grid-column: 1 / -1; }
    }
    @media (min-width: 1024px) {
        .po-bar { bottom: 16px; }
    }
    @media (max-width: 380px) {
        .po-save-text { display: none; }
        .po-save { padding: 0 16px; }
    }
    @media (prefers-reduced-motion: reduce) {
        .po-page * { transition: none !important; }
    }
</style>

<div class="po-page">
    <div class="po-intro">
        <div>
            <p class="po-crumb">Tailoring / Purchase Order</p>
            <p>Catat customer, spesifikasi jahitan, dan rincian pesanan dalam satu formulir.</p>
        </div>
        <a href="{{ route('tailoring.index') }}" class="po-back" aria-label="Kembali ke Tailoring">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 19l-7-7 7-7" /></svg>
        </a>
    </div>

    <nav class="po-steps" aria-label="Langkah pengisian">
        <a href="#po-sec-1" class="po-step is-on" data-sec="po-sec-1"><b>1</b>Customer</a>
        <a href="#po-sec-2" class="po-step" data-sec="po-sec-2"><b>2</b>Pesanan</a>
        <a href="#po-sec-3" class="po-step" data-sec="po-sec-3"><b>3</b>Kirim</a>
    </nav>

    @if (session('success'))
        <div class="po-alert ok" role="status">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="po-alert bad" role="alert">
            <strong>Periksa kembali data yang diinput.</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('tailoring.po.store') }}" method="POST" id="kf-po-form" novalidate>
        @csrf

        {{-- 1. Customer --}}
        <section class="po-card" id="po-sec-1">
            <div class="po-card-head">
                <span class="po-badge"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM4 21a8 8 0 0116 0" /></svg></span>
                <div>
                    <h3>Data Customer</h3>
                    <p>Cari customer lama atau masukkan customer baru.</p>
                </div>
            </div>
            <div class="po-card-body">
                <div class="po-grid c2">
                    <div class="po-field span2">
                        <label for="customer-search" class="po-label split">
                            <span>Nama Customer <span class="po-req">*</span></span>
                            <span class="po-tag" id="customer-badge" hidden>Terdaftar</span>
                        </label>
                        <div class="po-wrap">
                            <input id="customer-search" name="customer_name" type="text" class="po-input" autocomplete="off" enterkeyhint="next"
                                   placeholder="Ketik nama atau nomor HP customer..." value="{{ old('customer_name') }}" required>
                            <input type="hidden" name="customer_id" id="customer-id" value="{{ old('customer_id') }}">
                            <div id="customer-suggestions" class="po-sugg" role="listbox" hidden></div>
                        </div>
                        <p id="customer-hint" class="po-help">Ketik minimal 2 karakter untuk mencari customer yang sudah terdaftar. Jika tidak ditemukan, data akan dibuat baru saat PO disimpan.</p>
                        @error('customer_name')
                            <p class="po-err">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="po-field">
                        <label for="customer-phone" class="po-label">Nomor HP</label>
                        <input id="customer-phone" name="customer_phone" type="tel" inputmode="tel" maxlength="30" class="po-input"
                               placeholder="08xxxxxxxxxx" value="{{ old('customer_phone') }}" enterkeyhint="next">
                    </div>

                    <div class="po-field">
                        <label for="order-date" class="po-label"><span>Tanggal Pesanan <span class="po-req">*</span></span></label>
                        <input id="order-date" name="order_date" type="date" class="po-input" value="{{ old('order_date', date('Y-m-d')) }}" required>
                    </div>

                    <div class="po-field">
                        <label for="customer-address" class="po-label">Alamat Customer</label>
                        <textarea id="customer-address" name="customer_address" rows="2" class="po-textarea" placeholder="Alamat customer">{{ old('customer_address') }}</textarea>
                    </div>

                    <div class="po-field">
                        <label for="due-date" class="po-label">Target Selesai</label>
                        <input id="due-date" name="due_date" type="date" class="po-input" value="{{ old('due_date') }}">
                        <div class="po-quick" aria-label="Pintasan target selesai">
                            <button type="button" data-days="7">+7 hari</button>
                            <button type="button" data-days="14">+14 hari</button>
                            <button type="button" data-days="30">+30 hari</button>
                        </div>
                        <p class="po-help" id="due-text">Tanggal target penyelesaian jahitan.</p>
                    </div>
                </div>
            </div>
        </section>

        {{-- 2. Detail pesanan --}}
        <section class="po-card" id="po-sec-2">
            <div class="po-card-head">
                <span class="po-badge"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 4l6 4 6-4 3 5-4 2v9H7v-9L3 9l3-5zM9 20v-5h6v5" /></svg></span>
                <div>
                    <h3>Detail Pesanan</h3>
                    <p>Tambahkan item jahitan beserta bahan, harga, kuantitas, dan keterangan.</p>
                </div>
            </div>
            <div class="po-card-body">
                <div id="po-items" class="po-items">
                    <div class="po-item" data-item-index="0">
                        <div class="po-item-head">
                            <button type="button" class="po-toggle" aria-expanded="true">
                                <span class="po-num po-item-index">01</span>
                                <span class="po-item-text">
                                    <span class="po-item-title">Item pesanan baru</span>
                                    <small>Subtotal <b class="po-head-sub">Rp0</b></small>
                                </span>
                                <svg class="po-chev" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 9l6 6 6-6" /></svg>
                            </button>
                            <button type="button" class="po-remove" aria-label="Hapus item" hidden>
                                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 7h16M10 11v6M14 11v6M6 7l1 13h10l1-13M9 7V4h6v3" /></svg>
                            </button>
                        </div>

                        <div class="po-item-body">
                            <div class="po-grid item">
                                <div class="po-field w2">
                                    <label class="po-label">Nama Produk / Jahitan <span class="po-req">*</span></label>
                                    <input name="items[0][product]" type="text" required class="po-input po-product" placeholder="Contoh: Gamis custom" enterkeyhint="next">
                                </div>
                                <div class="po-field w2">
                                    <label class="po-label">Bahan</label>
                                    <input name="items[0][material]" type="text" class="po-input" placeholder="Contoh: Woolpeach" enterkeyhint="next">
                                </div>
                                <div class="po-field w2">
                                    <label class="po-label">Harga Satuan <span class="po-req">*</span></label>
                                    <div class="po-affix pre"><span>Rp</span>
                                        <input name="items[0][price]" type="number" inputmode="numeric" min="0" step="1" value="0" required class="po-input po-price">
                                    </div>
                                </div>
                                <div class="po-field">
                                    <label class="po-label">Kuantitas <span class="po-req">*</span></label>
                                    <div class="po-qtybox">
                                        <button type="button" data-step="-1" aria-label="Kurangi jumlah"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M5 12h14" /></svg></button>
                                        <input name="items[0][qty]" type="number" inputmode="numeric" min="1" step="1" value="1" required class="po-input po-qty" aria-label="Kuantitas">
                                        <button type="button" data-step="1" aria-label="Tambah jumlah"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M12 5v14M5 12h14" /></svg></button>
                                    </div>
                                </div>
                                <div class="po-field">
                                    <label class="po-label">Diskon</label>
                                    <div class="po-affix pre"><span>Rp</span>
                                        <input name="items[0][discount]" type="number" inputmode="numeric" min="0" step="1" value="0" class="po-input po-discount">
                                    </div>
                                </div>
                                <div class="po-field w4">
                                    <label class="po-label">Keterangan</label>
                                    <input name="items[0][description]" type="text" class="po-input" placeholder="Ukuran, model, detail jahitan, dan catatan lain" enterkeyhint="next">
                                </div>
                            </div>

                            <details class="po-measure" open>
                                <summary>
                                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 17L17 3l4 4L7 21zM8 12l2 2M11 9l2 2M14 6l2 2" /></svg>
                                    Informasi Ukuran
                                    <svg class="po-chev" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 9l6 6 6-6" /></svg>
                                </summary>
                                <div class="po-measure-body">
                                    <p class="po-help">Pilih jenis produk agar kolom ukuran umum ditampilkan. Semua ukuran menggunakan satuan cm.</p>

                                    <div class="po-field">
                                        <span class="po-label">Jenis Ukuran</span>
                                        <div class="po-chips">
                                            <label class="po-chip"><input type="radio" name="items[0][measurement_type]" value="baju" class="po-measurement-type" checked><span>Baju / Gamis / Tunik</span></label>
                                            <label class="po-chip"><input type="radio" name="items[0][measurement_type]" value="celana_rok" class="po-measurement-type"><span>Celana / Rok</span></label>
                                            <label class="po-chip"><input type="radio" name="items[0][measurement_type]" value="jilbab" class="po-measurement-type"><span>Jilbab / Khimar</span></label>
                                            <label class="po-chip"><input type="radio" name="items[0][measurement_type]" value="custom" class="po-measurement-type"><span>Custom / Lainnya</span></label>
                                        </div>
                                    </div>

                                    <div class="po-field">
                                        <span class="po-label">Label Ukuran</span>
                                        <div class="po-chips">
                                            <label class="po-chip"><input type="radio" name="items[0][size_label]" value="" checked><span>Tanpa label</span></label>
                                            @foreach ($sizeLabels as $size)
                                                <label class="po-chip"><input type="radio" name="items[0][size_label]" value="{{ $size }}"><span>{{ $size }}</span></label>
                                            @endforeach
                                        </div>
                                    </div>

                                    <div class="po-field">
                                        <label class="po-label">Label Ukuran Custom</label>
                                        <input name="items[0][size_label_custom]" type="text" class="po-input" placeholder="Contoh: All Size, ukuran khusus customer" enterkeyhint="next">
                                    </div>

                                    <div class="po-mfields po-measurement-fields"></div>
                                    <p class="po-help po-custom-note" hidden>Jenis custom tidak punya kolom bawaan. Tulis ukurannya pada kolom di bawah.</p>

                                    <div class="po-field">
                                        <label class="po-label">Ukuran Tambahan / Custom</label>
                                        <textarea name="items[0][custom_measurements]" rows="2" class="po-textarea" placeholder="Satu ukuran per baris, contoh: Lingkar pergelangan: 18 cm"></textarea>
                                        <p class="po-help">Isi jika ada ukuran khusus yang tidak tersedia pada kolom di atas.</p>
                                    </div>
                                </div>
                            </details>

                            <div class="po-foot">
                                <span>Subtotal item</span>
                                <strong class="po-subtotal">Rp0</strong>
                            </div>
                        </div>
                    </div>
                </div>

                <button type="button" id="po-add-item" class="po-add">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M12 5v14M5 12h14" /></svg>
                    Tambah Item Pesanan
                </button>
            </div>
        </section>

        {{-- 3. Pengiriman --}}
        <details class="po-card" id="po-sec-3" {{ $shippingOpen ? 'open' : '' }}>
            <summary>
                <div class="po-card-head">
                    <span class="po-badge"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 6h11v10H3zM14 9h4l3 3v4h-7M7 19a1.500 1.500 0 100-3 1.500 1.500 0 000 3zM17 19a1.500 1.500 0 100-3 1.500 1.500 0 000 3z" /></svg></span>
                    <div>
                        <h3>Informasi Pengiriman</h3>
                        <p>Opsional, isi bila pesanan dikirim.</p>
                    </div>
                    <span class="po-pill">Opsional</span>
                    <svg class="po-chev" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 9l6 6 6-6" /></svg>
                </div>
            </summary>
            <div class="po-card-body">
                <div class="po-grid c2">
                    <div class="po-field">
                        <label for="expedition" class="po-label">Ekspedisi</label>
                        <select id="expedition" name="expedition" class="po-select js-expedition-select">
                            <option value="">Tidak menggunakan ekspedisi</option>
                            @foreach ($expeditions as $expedition)
                                <option value="{{ $expedition }}" {{ old('expedition') === $expedition ? 'selected' : '' }}>{{ $expedition }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="po-field">
                        <label for="shipping-cost" class="po-label">Ongkos Kirim (input manual)</label>
                        <div class="po-affix pre"><span>Rp</span>
                            <input id="shipping-cost" name="shipping_cost" type="number" inputmode="numeric" min="0" step="1" value="{{ old('shipping_cost', 0) }}" class="po-input">
                        </div>
                    </div>

                    <div class="po-field span2">
                        <label for="shipping-address" class="po-label">Alamat Kirim</label>
                        <textarea id="shipping-address" name="shipping_address" rows="2" class="po-textarea" placeholder="Kosongkan jika sama dengan alamat customer">{{ old('shipping_address') }}</textarea>
                    </div>
                </div>
            </div>
        </details>

        <div class="po-bar">
            <div class="po-bar-total">
                <span>Estimasi total</span>
                <strong id="po-grand-total">Rp0</strong>
                <small id="po-bar-detail">1 item, ongkir Rp0</small>
            </div>
            <button type="submit" class="po-save" id="po-submit">
                <span class="po-save-text">Simpan PO</span>
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6" /></svg>
            </button>
        </div>
    </form>
</div>

<script>
    (function ()
    {
        const $ = function (id) { return document.getElementById(id); };
        const form = $('kf-po-form');
        const customerSearch = $('customer-search');
        const customerId = $('customer-id');
        const customerPhone = $('customer-phone');
        const customerAddress = $('customer-address');
        const customerSuggestions = $('customer-suggestions');
        const customerHint = $('customer-hint');
        const customerBadge = $('customer-badge');
        const itemsContainer = $('po-items');
        const saveButton = $('po-submit');
        const saveText = saveButton.querySelector('.po-save-text');
        const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        let customerSearchTimer = null;
        let searchToken = 0;
        let itemIndex = 1;

        const MEASUREMENTS = {
            baju: [
                ['lingkar_dada', 'Lingkar Dada'],
                ['lingkar_pinggang', 'Lingkar Pinggang'],
                ['lingkar_pinggul', 'Lingkar Pinggul'],
                ['lebar_bahu', 'Lebar Bahu'],
                ['panjang_baju', 'Panjang Baju'],
                ['panjang_lengan', 'Panjang Lengan'],
                ['lingkar_lengan', 'Lingkar Lengan']
            ],
            celana_rok: [
                ['lingkar_pinggang', 'Lingkar Pinggang'],
                ['lingkar_pinggul', 'Lingkar Pinggul'],
                ['panjang_celana_rok', 'Panjang Celana / Rok'],
                ['lingkar_paha', 'Lingkar Paha'],
                ['lingkar_bawah_celana', 'Lingkar Bawah Celana'],
                ['tinggi_pesak', 'Tinggi Pesak (Celana)']
            ],
            jilbab: [
                ['lingkar_wajah', 'Lingkar Wajah'],
                ['panjang_depan', 'Panjang Depan'],
                ['panjang_belakang', 'Panjang Belakang'],
                ['lebar_jilbab', 'Lebar Jilbab']
            ],
            custom: []
        };

        function formatRupiah(value)
        {
            return new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                maximumFractionDigits: 0
            }).format(value || 0);
        }

        /* ---------- Customer ---------- */
        function closeCustomerSuggestions()
        {
            customerSuggestions.hidden = true;
            customerSuggestions.innerHTML = '';
        }

        function showSuggestionNote(text)
        {
            customerSuggestions.innerHTML = '';
            const note = document.createElement('div');
            note.className = 'po-sugg-note';
            note.textContent = text;
            customerSuggestions.appendChild(note);
            customerSuggestions.hidden = false;
        }

        function selectCustomer(customer)
        {
            customerId.value = customer.id;
            customerSearch.value = customer.name;
            customerPhone.value = customer.phone || '';
            customerAddress.value = customer.address || '';
            customerHint.textContent = 'Customer terdaftar dipilih. Data customer tidak akan dibuat ulang.';
            customerBadge.hidden = false;
            closeCustomerSuggestions();
            $('order-date').focus({ preventScroll: true });
        }

        customerSearch.addEventListener('input', function ()
        {
            customerId.value = '';
            customerBadge.hidden = true;
            customerHint.textContent = 'Jika customer belum terdaftar, data baru akan dibuat saat PO disimpan.';
            clearTimeout(customerSearchTimer);

            const query = this.value.trim();

            if (query.length < 2)
            {
                searchToken++;
                closeCustomerSuggestions();
                return;
            }

            const token = ++searchToken;
            showSuggestionNote('Mencari customer...');

            customerSearchTimer = setTimeout(function ()
            {
                fetch('{{ route('tailoring.customers.suggestions') }}?q=' + encodeURIComponent(query), {
                    headers: { 'Accept': 'application/json' }
                })
                    .then(function (response)
                    {
                        if (!response.ok) { throw new Error('gagal'); }
                        return response.json();
                    })
                    .then(function (customers)
                    {
                        if (token !== searchToken) { return; }

                        if (!customers.length)
                        {
                            showSuggestionNote('Customer belum ditemukan. Data akan dibuat sebagai customer baru.');
                            return;
                        }

                        customerSuggestions.innerHTML = '';

                        customers.forEach(function (customer)
                        {
                            const option = document.createElement('button');
                            option.type = 'button';
                            option.setAttribute('role', 'option');
                            option.addEventListener('click', function () { selectCustomer(customer); });

                            const avatar = document.createElement('span');
                            avatar.className = 'po-sugg-av';
                            avatar.textContent = (customer.name || '?').trim().charAt(0).toUpperCase();

                            const text = document.createElement('span');
                            const name = document.createElement('span');
                            name.className = 'po-sugg-name';
                            name.textContent = customer.name;
                            const detail = document.createElement('span');
                            detail.className = 'po-sugg-sub';
                            detail.textContent = customer.phone || 'Nomor HP belum tersedia';

                            text.appendChild(name);
                            text.appendChild(detail);
                            option.appendChild(avatar);
                            option.appendChild(text);
                            customerSuggestions.appendChild(option);
                        });

                        customerSuggestions.hidden = false;
                    })
                    .catch(function ()
                    {
                        if (token === searchToken) { closeCustomerSuggestions(); }
                    });
            }, 250);
        });

        document.addEventListener('click', function (event)
        {
            if (!customerSuggestions.contains(event.target) && event.target !== customerSearch)
            {
                closeCustomerSuggestions();
            }
        });

        customerSearch.addEventListener('keydown', function (event)
        {
            if (event.key === 'Escape') { closeCustomerSuggestions(); }
        });

        /* ---------- Total ---------- */
        function updateItemSubtotal(item)
        {
            const price = Number(item.querySelector('.po-price').value) || 0;
            const qty = Number(item.querySelector('.po-qty').value) || 0;
            const discount = Number(item.querySelector('.po-discount').value) || 0;
            const subtotal = Math.max(0, (price * qty) - discount);
            const text = formatRupiah(subtotal);

            item.querySelector('.po-subtotal').textContent = text;
            item.querySelector('.po-head-sub').textContent = text;

            return subtotal;
        }

        function updateGrandTotal()
        {
            const items = itemsContainer.querySelectorAll('.po-item');
            const shipping = Number($('shipping-cost').value) || 0;
            let total = 0;

            items.forEach(function (item) { total += updateItemSubtotal(item); });

            $('po-grand-total').textContent = formatRupiah(total + shipping);
            $('po-bar-detail').textContent = items.length + ' item, ongkir ' + formatRupiah(shipping);
        }

        /* ---------- Ukuran ---------- */
        function renderMeasurementFields(item)
        {
            const checked = item.querySelector('.po-measurement-type:checked');
            const type = checked ? checked.value : 'baju';
            const container = item.querySelector('.po-measurement-fields');
            const index = item.dataset.itemIndex;
            const kept = {};

            container.querySelectorAll('input').forEach(function (input) { kept[input.dataset.key] = input.value; });
            container.innerHTML = '';

            (MEASUREMENTS[type] || []).forEach(function (field)
            {
                const wrapper = document.createElement('div');
                const label = document.createElement('label');
                const box = document.createElement('div');
                const input = document.createElement('input');
                const unit = document.createElement('span');

                wrapper.className = 'po-field';
                label.className = 'po-label';
                label.textContent = field[1];
                box.className = 'po-affix suf';
                unit.textContent = 'cm';
                input.type = 'number';
                input.min = '0';
                input.max = '9999';
                input.step = '0.1';
                input.inputMode = 'decimal';
                input.name = 'items[' + index + '][measurements][' + field[0] + ']';
                input.className = 'po-input';
                input.placeholder = '0';
                input.dataset.key = field[0];
                if (kept[field[0]]) { input.value = kept[field[0]]; }

                box.appendChild(input);
                box.appendChild(unit);
                wrapper.appendChild(label);
                wrapper.appendChild(box);
                container.appendChild(wrapper);
            });

            item.querySelector('.po-custom-note').hidden = type !== 'custom';
        }

        /* ---------- Item ---------- */
        function setCollapsed(item, collapsed)
        {
            item.classList.toggle('is-collapsed', collapsed);
            item.querySelector('.po-toggle').setAttribute('aria-expanded', collapsed ? 'false' : 'true');
        }

        function refreshItemLabels()
        {
            const items = itemsContainer.querySelectorAll('.po-item');

            items.forEach(function (item, index)
            {
                item.querySelector('.po-item-index').textContent = String(index + 1).padStart(2, '0');
                item.querySelector('.po-remove').hidden = items.length === 1;
            });
        }

        function addItem()
        {
            itemsContainer.querySelectorAll('.po-item').forEach(function (existing)
            {
                if (existing.querySelector('.po-product').value.trim()) { setCollapsed(existing, true); }
            });

            const item = itemsContainer.querySelector('.po-item').cloneNode(true);
            item.dataset.itemIndex = itemIndex;
            setCollapsed(item, false);

            item.querySelectorAll('input, select, textarea').forEach(function (control)
            {
                if (control.type === 'radio' || control.type === 'checkbox')
                {
                    control.checked = control.defaultChecked;
                }
                else
                {
                    control.value = control.defaultValue;
                }

                control.name = control.name.replace(/items\[\d+\]/, 'items[' + itemIndex + ']');
            });

            item.querySelector('.po-item-title').textContent = 'Item pesanan baru';
            item.querySelector('.po-measure').open = true;
            item.querySelector('.po-measurement-fields').innerHTML = '';
            itemsContainer.appendChild(item);
            itemIndex++;
            renderMeasurementFields(item);
            refreshItemLabels();
            updateGrandTotal();

            item.scrollIntoView({ behavior: reduceMotion ? 'auto' : 'smooth', block: 'start' });
            item.querySelector('.po-product').focus({ preventScroll: true });
        }

        function removeItem(item)
        {
            const hasData = item.querySelector('.po-product').value.trim() !== '';

            if (hasData && !window.confirm('Hapus item pesanan ini?')) { return; }

            item.remove();
            refreshItemLabels();
            updateGrandTotal();
        }

        /* ---------- Tanggal ---------- */
        function toYmd(date)
        {
            const month = String(date.getMonth() + 1).padStart(2, '0');
            const day = String(date.getDate()).padStart(2, '0');

            return date.getFullYear() + '-' + month + '-' + day;
        }

        function updateDueText()
        {
            const value = $('due-date').value;
            const target = $('due-text');

            if (!value)
            {
                target.textContent = 'Tanggal target penyelesaian jahitan.';
                return;
            }

            const date = new Date(value + 'T00:00:00');
            target.textContent = 'Selesai ' + date.toLocaleDateString('id-ID', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' });
        }

        /* ---------- Event ---------- */
        form.addEventListener('input', function (event)
        {
            const target = event.target;

            if (target.matches('.po-price, .po-qty, .po-discount, #shipping-cost')) { updateGrandTotal(); }

            if (target.matches('.po-product'))
            {
                target.closest('.po-item').querySelector('.po-item-title').textContent = target.value.trim() || 'Item pesanan baru';
            }

            if (target.id === 'due-date') { updateDueText(); }
        });

        form.addEventListener('change', function (event)
        {
            if (event.target.matches('.po-measurement-type'))
            {
                renderMeasurementFields(event.target.closest('.po-item'));
            }

            if (event.target.id === 'due-date') { updateDueText(); }
        });

        form.addEventListener('click', function (event)
        {
            const stepButton = event.target.closest('[data-step]');
            const toggle = event.target.closest('.po-toggle');
            const remove = event.target.closest('.po-remove');
            const quick = event.target.closest('[data-days]');

            if (stepButton)
            {
                const input = stepButton.parentElement.querySelector('.po-qty');
                input.value = Math.max(1, (Number(input.value) || 0) + Number(stepButton.dataset.step));
                input.dispatchEvent(new Event('input', { bubbles: true }));
            }
            else if (toggle)
            {
                const item = toggle.closest('.po-item');
                setCollapsed(item, !item.classList.contains('is-collapsed'));
            }
            else if (remove)
            {
                removeItem(remove.closest('.po-item'));
            }
            else if (quick)
            {
                const base = $('order-date').value ? new Date($('order-date').value + 'T00:00:00') : new Date();
                base.setDate(base.getDate() + Number(quick.dataset.days));
                $('due-date').value = toYmd(base);
                updateDueText();
            }
        });

        // Pilih seluruh isi angka saat fokus, jadi nilai awal "0" mudah diganti.
        form.addEventListener('focusin', function (event)
        {
            const target = event.target;

            if (target.matches('input[type=number]') && target.value !== '')
            {
                setTimeout(function () { target.select(); }, 0);
            }
        });

        // Enter pindah ke kolom berikutnya, bukan langsung menyimpan form.
        form.addEventListener('keydown', function (event)
        {
            const target = event.target;

            if (event.key !== 'Enter' || !target.matches('input:not([type=submit]):not([type=radio])')) { return; }

            event.preventDefault();

            const firstSuggestion = customerSuggestions.querySelector('button');

            if (target === customerSearch && !customerSuggestions.hidden && firstSuggestion)
            {
                firstSuggestion.click();
                return;
            }

            const fields = Array.from(form.querySelectorAll('input:not([type=hidden]):not([type=radio]), select, textarea'))
                .filter(function (field) { return field.offsetParent !== null; });
            const next = fields[fields.indexOf(target) + 1];

            if (next) { next.focus(); }
        });

        // Buka bagian yang tersembunyi jika berisi kolom yang belum valid.
        form.addEventListener('invalid', function (event)
        {
            const item = event.target.closest('.po-item');
            const details = event.target.closest('details');

            if (item) { setCollapsed(item, false); }
            if (details) { details.open = true; }
        }, true);

        $('po-add-item').addEventListener('click', addItem);

        form.addEventListener('submit', function (event)
        {
            if (!customerSearch.value.trim())
            {
                event.preventDefault();
                customerSearch.focus();
                customerHint.textContent = 'Nama customer wajib diisi atau dipilih.';
                return;
            }

            if (!form.checkValidity())
            {
                event.preventDefault();
                form.reportValidity();
                return;
            }

            saveButton.disabled = true;
            saveText.textContent = 'Menyimpan...';
        });

        window.addEventListener('pageshow', function ()
        {
            saveButton.disabled = false;
            saveText.textContent = 'Simpan PO';
        });

        /* ---------- Penanda langkah ---------- */
        const stepLinks = document.querySelectorAll('.po-step');

        stepLinks.forEach(function (link)
        {
            link.addEventListener('click', function (event)
            {
                event.preventDefault();
                $(link.dataset.sec).scrollIntoView({ behavior: reduceMotion ? 'auto' : 'smooth', block: 'start' });
            });
        });

        if ('IntersectionObserver' in window)
        {
            const observer = new IntersectionObserver(function (entries)
            {
                entries.forEach(function (entry)
                {
                    if (!entry.isIntersecting) { return; }

                    stepLinks.forEach(function (link)
                    {
                        link.classList.toggle('is-on', link.dataset.sec === entry.target.id);
                    });
                });
            }, { rootMargin: '-25% 0px -60% 0px' });

            ['po-sec-1', 'po-sec-2', 'po-sec-3'].forEach(function (id) { observer.observe($(id)); });
        }

        /* ---------- Awal ---------- */
        if (customerId.value) { customerBadge.hidden = false; }

        renderMeasurementFields(itemsContainer.querySelector('.po-item'));
        refreshItemLabels();
        updateDueText();
        updateGrandTotal();
    })();
</script>
@push('scripts')
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    $(function ()
    {
        $('#expedition').select2({
            placeholder: 'Pilih ekspedisi',
            allowClear: true,
            width: '100%'
        });
    });
</script>
@endpush
@endsection