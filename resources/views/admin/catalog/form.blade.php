@extends('layouts.admin')

@section('title', $product ? 'Edit Produk' : 'Tambah Produk')
@section('page-heading', $product ? 'Edit Produk' : 'Tambah Produk')

@section('content')
@php
    $type = old('catalog_type', $product->catalog_type ?? 'fashion');
    $details = old('details', $details);
    $variants = old('variants', $variants);

    $variantFields = [
        'label'    => 'Nama variasi',
        'color'    => 'Warna',
        'material' => 'Bahan',
        'size'     => 'Ukuran',
        'model'    => 'Model / detail',
        'price'    => 'Harga jual khusus',
    ];

    // Samakan bentuk data variasi (model dari database maupun input lama setelah gagal validasi)
    $variantRows = [];
    foreach ($variants as $index => $variant) {
        $attributes = is_array($variant->attributes ?? null)
            ? $variant->attributes
            : ($variant['attributes'] ?? (is_array($variant) ? $variant : []));

        $variantRows[$index] = [
            'label'    => $variant->label ?? ($variant['label'] ?? ''),
            'color'    => $attributes['color'] ?? '',
            'material' => $attributes['material'] ?? '',
            'size'     => $attributes['size'] ?? '',
            'model'    => $attributes['model'] ?? '',
            'price'    => $variant->price ?? ($variant['price'] ?? ''),
        ];
    }

    $numericKeys = collect(array_keys($variantRows))->filter(fn ($k) => is_numeric($k))->map(fn ($k) => (int) $k);
    $nextVariantIndex = $numericKeys->isEmpty() ? 0 : $numericKeys->max() + 1;
    $variantOpen = count($variantRows) > 0 || $errors->any();
    $existingCover = $product && $product->cover_image ? asset('storage/' . $product->cover_image) : '';
    $isPublished = (bool) old('is_published', $product->is_published ?? false);
@endphp
<style>
    .cg-page { --cg-gold: var(--kf-gold, #d9ad45); --cg-gold-light: var(--kf-gold-light, #f7e2a0); --cg-deep: var(--kf-gold-deep, #8a6414); --cg-ink: #17140e; --cg-line: #e7dfcd; --cg-soft: #faf6ec; --cg-muted: #7b7566; --cg-danger: #b4322a; --cg-metal: var(--kf-gold-metal, linear-gradient(135deg, #fbeab0 0%, #dcb04a 42%, #a87b1c 68%, #f1d27c 100%)); max-width: 64rem; margin: 0 auto; font-family: var(--kf-sans, system-ui, sans-serif); color: var(--cg-ink); }
    .cg-page *, .cg-page *::before, .cg-page *::after { box-sizing: border-box; }
    .cg-page [hidden] { display: none !important; }
    .cg-page svg { width: 20px; height: 20px; flex: none; fill: none; stroke: currentColor; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; }
    .cg-page a { text-decoration: none; color: inherit; }

    /* Pengantar */
    .cg-intro { display: flex; align-items: flex-start; justify-content: space-between; gap: 12px; margin-bottom: 16px; }
    .cg-crumb { margin: 0; font-size: 11px; font-weight: 800; letter-spacing: .18em; text-transform: uppercase; color: var(--cg-deep); }
    .cg-intro p:last-child { margin: 6px 0 0; font-size: 14px; line-height: 1.5; color: var(--cg-muted); }
    .cg-back { flex: none; display: grid; place-items: center; width: 46px; height: 46px; border: 1px solid var(--cg-line); border-radius: 15px; background: #fff; color: var(--cg-ink); transition: border-color .2s, transform .12s; }
    .cg-back:hover { border-color: var(--cg-gold); }
    .cg-back:active { transform: scale(.94); }

    /* Langkah */
    .cg-steps { display: grid; grid-template-columns: repeat(3, 1fr); gap: 8px; margin-bottom: 16px; }
    .cg-step { display: flex; align-items: center; justify-content: center; gap: 8px; min-height: 46px; padding: 0 6px; border: 1px solid var(--cg-line); border-radius: 15px; background: #fff; font-size: 12px; font-weight: 700; color: var(--cg-muted); transition: .2s; }
    .cg-step b { display: grid; place-items: center; flex: none; width: 22px; height: 22px; border-radius: 50%; background: #efe8d6; color: var(--cg-deep); font-size: 11px; }
    .cg-step.is-on { border-color: var(--cg-gold); background: #fffaf0; color: var(--cg-ink); }
    .cg-step.is-on b { background: var(--cg-metal); color: #0b0a08; }

    /* Notifikasi */
    .cg-alert { margin-bottom: 16px; padding: 14px 16px; border: 1px solid #f0c3bd; border-radius: 16px; background: #fdf0ee; color: #8e2a20; font-size: 14px; line-height: 1.5; }
    .cg-alert ul { margin: 8px 0 0; padding-left: 18px; }

    /* Kartu */
    .cg-card { margin-bottom: 16px; border: 1px solid var(--cg-line); border-radius: 24px; background: #fff; box-shadow: 0 16px 32px -26px rgba(23, 20, 14, .55); scroll-margin-top: 96px; }
    .cg-card-head { display: flex; align-items: center; gap: 12px; padding: 18px 18px 8px; }
    .cg-badge { display: grid; place-items: center; flex: none; width: 42px; height: 42px; border-radius: 14px; background: var(--cg-ink); color: var(--cg-gold-light); }
    .cg-card-head h3 { margin: 0; font: 700 23px/1.15 var(--kf-serif, Georgia, serif); }
    .cg-card-head p { margin: 3px 0 0; font-size: 12.5px; line-height: 1.4; color: var(--cg-muted); }
    .cg-card-body { display: grid; gap: 18px; padding: 14px 18px 20px; }
    details.cg-card > summary { list-style: none; cursor: pointer; }
    details.cg-card > summary::-webkit-details-marker { display: none; }
    details.cg-card > summary .cg-card-head { padding-bottom: 18px; }
    details.cg-card[open] > summary .cg-card-head { padding-bottom: 8px; }
    .cg-pill { margin-left: auto; padding: 4px 10px; border-radius: 999px; background: #f4ecd6; color: var(--cg-deep); font-size: 11px; font-weight: 800; letter-spacing: .04em; }
    details > summary .cg-chev { transition: transform .2s; color: var(--cg-muted); }
    details[open] > summary .cg-chev { transform: rotate(180deg); }

    /* Form */
    .cg-grid { display: grid; gap: 18px; }
    .cg-grid.c2 { grid-template-columns: 1fr; }
    .cg-grid.item { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px; }
    .cg-grid .w2 { grid-column: 1 / -1; }
    .cg-field { display: grid; gap: 7px; min-width: 0; align-content: start; }
    .cg-label { display: flex; align-items: center; gap: 4px; font-size: 13px; font-weight: 700; color: #3b362b; }
    .cg-req { color: var(--cg-danger); }
    .cg-opt { font-weight: 500; color: #a39d8c; }
    .cg-input, .cg-textarea { display: block; width: 100%; min-height: 52px; padding: 0 14px; border: 1.5px solid var(--cg-line); border-radius: 15px; background: var(--cg-soft); color: var(--cg-ink); font: 500 16px var(--kf-sans, system-ui, sans-serif); outline: none; transition: border-color .2s, box-shadow .2s, background .2s; -webkit-appearance: none; appearance: none; }
    .cg-textarea { padding: 13px 14px; min-height: 96px; line-height: 1.45; resize: vertical; }
    .cg-input::placeholder, .cg-textarea::placeholder { color: #aaa38f; }
    .cg-input:focus, .cg-textarea:focus { border-color: var(--cg-gold); background: #fff; box-shadow: 0 0 0 4px rgba(217, 173, 69, .22); }
    .cg-input.is-invalid, .cg-textarea.is-invalid { border-color: #c9473b; }
    .cg-input[type=number] { -moz-appearance: textfield; }
    .cg-input[type=number]::-webkit-outer-spin-button, .cg-input[type=number]::-webkit-inner-spin-button { -webkit-appearance: none; margin: 0; }
    .cg-help { margin: 0; font-size: 12px; line-height: 1.5; color: var(--cg-muted); }
    .cg-err { margin: 0; font-size: 12px; font-weight: 700; color: var(--cg-danger); }
    .cg-affix { position: relative; }
    .cg-affix > span { position: absolute; top: 50%; left: 14px; transform: translateY(-50%); font-size: 13px; font-weight: 800; color: var(--cg-deep); pointer-events: none; }
    .cg-affix .cg-input { padding-left: 42px; }

    /* Chip */
    .cg-chips { display: flex; flex-wrap: wrap; gap: 8px; }
    .cg-chip { position: relative; display: block; }
    .cg-chip input { position: absolute; inset: 0; width: 100%; height: 100%; margin: 0; opacity: 0; cursor: pointer; }
    .cg-chip span { display: inline-flex; align-items: center; min-height: 44px; padding: 0 20px; border: 1.5px solid var(--cg-line); border-radius: 999px; background: #fff; color: #4a4538; font: 700 13px var(--kf-sans, system-ui, sans-serif); transition: .15s; }
    .cg-chip input:checked + span { border-color: var(--cg-ink); background: var(--cg-ink); color: var(--cg-gold-light); }
    .cg-chip input:focus-visible + span { outline: 2px solid var(--cg-gold); outline-offset: 2px; }

    /* Foto */
    .cg-drop { position: relative; display: grid; place-items: center; min-height: 230px; padding: 22px; overflow: hidden; border: 1.5px dashed #e2d3a8; border-radius: 20px; background: #fffaf0; text-align: center; transition: border-color .2s, background .2s; }
    .cg-drop:hover, .cg-drop.is-over { border-color: var(--cg-gold); background: #fff4d6; }
    .cg-drop:focus-within { outline: 2px solid var(--cg-gold); outline-offset: 2px; }
    .cg-drop input[type=file] { position: absolute; inset: 0; z-index: 1; width: 100%; height: 100%; margin: 0; padding: 0; opacity: 0; cursor: pointer; }
    .cg-drop-empty { pointer-events: none; }
    .cg-drop-ico { display: grid; place-items: center; width: 54px; height: 54px; margin: 0 auto 12px; border-radius: 18px; background: var(--cg-ink); color: var(--cg-gold-light); }
    .cg-drop-empty b { display: block; font-size: 15px; font-weight: 800; }
    .cg-drop-empty span { display: block; margin-top: 4px; font-size: 12.5px; color: var(--cg-muted); }
    .cg-drop-preview { position: absolute; inset: 0; display: none; background: var(--cg-ink); }
    .cg-drop-preview img { display: block; width: 100%; height: 100%; object-fit: cover; }
    .cg-drop-preview::after { content: ''; position: absolute; inset: 0; pointer-events: none; background: linear-gradient(180deg, rgba(0, 0, 0, .55), transparent 30%, transparent 58%, rgba(0, 0, 0, .7)); }
    .cg-drop.has-preview { border-style: solid; border-color: var(--cg-gold); }
    .cg-drop.has-preview .cg-drop-preview { display: block; }
    .cg-drop.has-preview .cg-drop-empty { display: none; }
    .cg-drop-name { position: absolute; top: 12px; left: 14px; right: 14px; z-index: 2; margin: 0; overflow: hidden; text-align: left; font-size: 12.5px; font-weight: 600; color: #fff; text-overflow: ellipsis; white-space: nowrap; text-shadow: 0 1px 3px rgba(0, 0, 0, .6); pointer-events: none; }
    .cg-drop-actions { position: absolute; left: 12px; right: 12px; bottom: 12px; z-index: 2; display: none; gap: 8px; }
    .cg-drop.has-preview .cg-drop-actions { display: flex; }
    .cg-drop-actions button { flex: 1; min-height: 44px; border: 1px solid rgba(247, 226, 160, .55); border-radius: 14px; background: rgba(14, 12, 9, .72); -webkit-backdrop-filter: blur(8px); backdrop-filter: blur(8px); color: var(--cg-gold-light); font: 800 13px var(--kf-sans, system-ui, sans-serif); cursor: pointer; }

    /* Variasi */
    .cg-items { display: grid; gap: 14px; }
    .cg-item { overflow: hidden; border: 1.5px solid var(--cg-line); border-radius: 22px; background: #fffdf8; animation: cg-rise .25s ease both; transition: opacity .18s, transform .18s; }
    .cg-item.is-leaving { opacity: 0; transform: scale(.98); }
    .cg-item-head { display: flex; align-items: center; gap: 2px; padding: 4px 6px 4px 6px; }
    .cg-toggle { display: flex; align-items: center; flex: 1; gap: 12px; min-width: 0; min-height: 62px; padding: 6px 8px; border: 0; background: none; text-align: left; font-family: inherit; color: inherit; cursor: pointer; }
    .cg-num { display: grid; place-items: center; flex: none; width: 36px; height: 36px; border-radius: 12px; background: var(--cg-metal); color: #0b0a08; font-size: 13px; font-weight: 800; }
    .cg-item-text { flex: 1; min-width: 0; }
    .cg-item-title { display: block; overflow: hidden; font-size: 15px; font-weight: 700; text-overflow: ellipsis; white-space: nowrap; }
    .cg-item-text small { display: block; overflow: hidden; margin-top: 2px; font-size: 12px; color: var(--cg-muted); text-overflow: ellipsis; white-space: nowrap; }
    .cg-toggle .cg-chev { color: var(--cg-muted); transition: transform .2s; }
    .cg-item.is-collapsed .cg-toggle .cg-chev { transform: rotate(-90deg); }
    .cg-iconbtn { display: grid; place-items: center; flex: none; width: 44px; height: 44px; border: 0; border-radius: 14px; background: transparent; color: var(--cg-muted); cursor: pointer; transition: .15s; }
    .cg-iconbtn:hover { background: #f7f1e0; color: var(--cg-deep); }
    .cg-iconbtn.is-danger { color: var(--cg-danger); }
    .cg-iconbtn.is-danger:hover { background: #fdf0ee; }
    .cg-item-body { padding: 16px; border-top: 1px dashed var(--cg-line); }
    .cg-item.is-collapsed .cg-item-body { display: none; }
    .cg-empty { padding: 26px 18px; border: 1.5px dashed #e2d3a8; border-radius: 20px; background: #fffaf0; text-align: center; font-size: 13.5px; line-height: 1.5; color: var(--cg-muted); }
    .cg-add { display: flex; align-items: center; justify-content: center; gap: 10px; width: 100%; min-height: 56px; border: 1.5px dashed var(--cg-gold); border-radius: 18px; background: #fffaf0; color: #6e4f0c; font: 800 14px var(--kf-sans, system-ui, sans-serif); cursor: pointer; transition: .15s; }
    .cg-add:hover { background: #fff3d2; }
    .cg-add:active { transform: scale(.98); }

    /* Saklar */
    .cg-switch { display: flex; align-items: center; gap: 14px; padding: 18px; cursor: pointer; }
    .cg-switch input { position: absolute; opacity: 0; width: 0; height: 0; pointer-events: none; }
    .cg-track { position: relative; flex: none; width: 52px; height: 30px; border-radius: 999px; background: #ddd5c0; transition: background .2s; }
    .cg-track::after { content: ''; position: absolute; top: 3px; left: 3px; width: 24px; height: 24px; border-radius: 50%; background: #fff; box-shadow: 0 1px 3px rgba(0, 0, 0, .3); transition: transform .2s cubic-bezier(.3, .7, .3, 1); }
    .cg-switch input:checked + .cg-track { background: var(--cg-metal); }
    .cg-switch input:checked + .cg-track::after { transform: translateX(22px); }
    .cg-switch input:focus-visible + .cg-track { outline: 2px solid var(--cg-gold); outline-offset: 3px; }
    .cg-switch-text b { display: block; font-size: 15px; font-weight: 800; }
    .cg-switch-text small { display: block; margin-top: 3px; font-size: 12.5px; line-height: 1.4; color: var(--cg-muted); }

    /* Bilah simpan */
    .cg-bar { position: sticky; z-index: 20; bottom: calc(env(safe-area-inset-bottom, 0px) + 94px); display: flex; align-items: center; gap: 12px; padding: 12px 12px 12px 18px; border: 1px solid rgba(217, 173, 69, .5); border-radius: 24px; background: rgba(14, 12, 9, .96); -webkit-backdrop-filter: blur(14px); backdrop-filter: blur(14px); box-shadow: 0 22px 42px -16px rgba(11, 10, 8, .75); color: #fff; }
    .cg-bar-info { flex: 1; min-width: 0; }
    .cg-bar-info > span { display: block; font-size: 10px; font-weight: 700; letter-spacing: .18em; text-transform: uppercase; color: var(--cg-gold); }
    .cg-bar-info strong { display: block; overflow: hidden; font: 700 25px/1.15 var(--kf-serif, Georgia, serif); color: var(--cg-gold-light); text-overflow: ellipsis; white-space: nowrap; }
    .cg-bar-info small { display: block; overflow: hidden; font-size: 11px; color: #a89f8a; text-overflow: ellipsis; white-space: nowrap; }
    .cg-save { display: flex; align-items: center; gap: 8px; flex: none; min-height: 54px; padding: 0 20px; border: 0; border-radius: 17px; background: var(--cg-metal); color: #0b0a08; font: 800 14px var(--kf-sans, system-ui, sans-serif); cursor: pointer; box-shadow: 0 8px 20px -8px rgba(217, 173, 69, .7); transition: transform .12s, opacity .2s; }
    .cg-save:active { transform: scale(.96); }
    .cg-save[disabled] { opacity: .65; cursor: wait; }

    .cg-page :focus-visible { outline: 2px solid var(--cg-gold); outline-offset: 2px; }
    @keyframes cg-rise { from { opacity: 0; transform: translateY(8px); } to { opacity: 1; transform: none; } }

    @media (min-width: 640px) {
        .cg-grid.c2 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .cg-grid .span2 { grid-column: 1 / -1; }
        .cg-card-head, .cg-card-body { padding-left: 26px; padding-right: 26px; }
        .cg-item-body { padding: 18px 22px 18px; }
        .cg-switch { padding: 20px 26px; }
    }
    @media (min-width: 768px) {
        .cg-grid.item { grid-template-columns: repeat(4, minmax(0, 1fr)); }
        .cg-grid.item .w2 { grid-column: span 2; }
    }
    @media (min-width: 1024px) {
        .cg-bar { bottom: 16px; }
    }
    @media (max-width: 380px) {
        .cg-save-text { display: none; }
        .cg-save { padding: 0 16px; }
    }
    @media (prefers-reduced-motion: reduce) {
        .cg-page * { transition: none !important; animation: none !important; }
    }
</style>

<div class="cg-page">
    <div class="cg-intro">
        <div>
            <p class="cg-crumb">Katalog / {{ $product ? 'Edit produk' : 'Produk baru' }}</p>
            <p>Kelola identitas produk, spesifikasi, serta pilihan variasi dalam satu halaman.</p>
        </div>
        <a href="{{ route('admin.catalog.index') }}" class="cg-back" aria-label="Kembali ke katalog">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M15 19l-7-7 7-7" /></svg>
        </a>
    </div>

    <nav class="cg-steps" aria-label="Langkah pengisian">
        <a href="#cg-sec-1" class="cg-step is-on" data-sec="cg-sec-1"><b>1</b>Produk</a>
        <a href="#cg-sec-2" class="cg-step" data-sec="cg-sec-2"><b>2</b>Detail</a>
        <a href="#cg-sec-3" class="cg-step" data-sec="cg-sec-3"><b>3</b>Variasi</a>
    </nav>

    @if ($errors->any())
        <div class="cg-alert" role="alert">
            <strong>Ada data yang perlu diperbaiki:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form
        id="cg-form"
        method="POST"
        action="{{ $product ? route('admin.catalog.update', $product->id) : route('admin.catalog.store') }}"
        enctype="multipart/form-data"
    >
        @csrf
        @if ($product)
            @method('PUT')
        @endif

        {{-- 1. Informasi produk --}}
        <section class="cg-card" id="cg-sec-1">
            <div class="cg-card-head">
                <span class="cg-badge"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 7l-8-4-8 4m16 0v10l-8 4m8-14l-8 4m0 10L4 17V7m8 4v10" /></svg></span>
                <div>
                    <h3>Informasi Produk</h3>
                    <p>Identitas utama yang tampil di etalase.</p>
                </div>
            </div>
            <div class="cg-card-body">
                <div class="cg-grid c2">
                    <div class="cg-field span2">
                        <span class="cg-label" id="cg-type-label">Jenis Katalog</span>
                        <div class="cg-chips" role="radiogroup" aria-labelledby="cg-type-label">
                            <label class="cg-chip"><input type="radio" name="catalog_type" value="fashion" {{ $type !== 'book' ? 'checked' : '' }}><span>Fashion</span></label>
                            <label class="cg-chip"><input type="radio" name="catalog_type" value="book" {{ $type === 'book' ? 'checked' : '' }}><span>Buku</span></label>
                        </div>
                        @error('catalog_type') <p class="cg-err">{{ $message }}</p> @enderror
                    </div>

                    <div class="cg-field">
                        <label for="category" class="cg-label">Kategori Produk</label>
                        <input id="category" name="category" list="cg-categories" value="{{ old('category', $product->category ?? '') }}" placeholder="Contoh: Khimar, Set Abaya" class="cg-input @error('category') is-invalid @enderror" autocomplete="off" enterkeyhint="next">
                        <datalist id="cg-categories">
                            <option value="Cadar / Niqab">
                            <option value="Khimar">
                            <option value="Set Abaya">
                            <option value="Mukena">
                        </datalist>
                        @error('category') <p class="cg-err">{{ $message }}</p> @enderror
                    </div>

                    <div class="cg-field">
                        <label for="product_code" class="cg-label">Kode Katalog</label>
                        <input id="product_code" name="product_code" value="{{ old('product_code', $product->product_code ?? '') }}" placeholder="Contoh: #001" class="cg-input @error('product_code') is-invalid @enderror" autocomplete="off" enterkeyhint="next">
                        @error('product_code') <p class="cg-err">{{ $message }}</p> @enderror
                    </div>

                    <div class="cg-field span2">
                        <label for="name" class="cg-label">Nama Produk <span class="cg-req">*</span></label>
                        <input id="name" name="name" type="text" required value="{{ old('name', $product->name ?? '') }}" class="cg-input @error('name') is-invalid @enderror" enterkeyhint="next">
                        @error('name') <p class="cg-err">{{ $message }}</p> @enderror
                    </div>

                    <div class="cg-field span2">
                        <label for="description" class="cg-label">Deskripsi</label>
                        <textarea id="description" name="description" rows="4" class="cg-textarea @error('description') is-invalid @enderror" placeholder="Ceritakan bahan, keunggulan, dan detail produk">{{ old('description', $product->description ?? '') }}</textarea>
                        @error('description') <p class="cg-err">{{ $message }}</p> @enderror
                    </div>

                    <div class="cg-field">
                        <label for="cost_price" class="cg-label">Harga Modal <span class="cg-opt">(opsional)</span></label>
                        <div class="cg-affix"><span>Rp</span>
                            <input id="cost_price" name="cost_price" type="number" inputmode="numeric" min="0" step="1" value="{{ old('cost_price', $product && $product->cost_price > 0 ? $product->cost_price : '') }}" placeholder="Belum ditentukan" class="cg-input @error('cost_price') is-invalid @enderror">
                        </div>
                        <p class="cg-help">Harga modal hanya untuk pencatatan internal dan tidak ditampilkan kepada pelanggan.</p>
                        @error('cost_price') <p class="cg-err">{{ $message }}</p> @enderror
                    </div>

                    <div class="cg-field">
                        <label for="price" class="cg-label">Harga Jual <span class="cg-opt">(opsional)</span></label>
                        <div class="cg-affix"><span>Rp</span>
                            <input id="price" name="price" type="number" inputmode="numeric" min="0" step="1" value="{{ old('price', $product && $product->price > 0 ? $product->price : '') }}" placeholder="Belum ditentukan" class="cg-input @error('price') is-invalid @enderror">
                        </div>
                        <p class="cg-help">Harga jual ditampilkan di etalase dan digunakan untuk perhitungan order serta invoice.</p>
                        @error('price') <p class="cg-err">{{ $message }}</p> @enderror
                    </div>

                    <div class="cg-field">
                        <label for="sort_order" class="cg-label">Urutan Tampil</label>
                        <input id="sort_order" name="sort_order" type="number" inputmode="numeric" min="0" value="{{ old('sort_order', $product->sort_order ?? '0') }}" class="cg-input @error('sort_order') is-invalid @enderror">
                        <p class="cg-help">Angka lebih kecil tampil lebih awal.</p>
                        @error('sort_order') <p class="cg-err">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>
        </section>

        {{-- 2. Foto dan spesifikasi --}}
        <section class="cg-card" id="cg-sec-2">
            <div class="cg-card-head">
                <span class="cg-badge"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 5h18v14H3zM3 16l5-5 4 4 3-3 6 6" /></svg></span>
                <div>
                    <h3>Foto &amp; Spesifikasi</h3>
                    <p>Foto sampul serta rincian sesuai jenis produk.</p>
                </div>
            </div>
            <div class="cg-card-body">
                <div class="cg-field">
                    <span class="cg-label">Foto Utama / Sampul</span>
                    <div id="cg-drop" class="cg-drop {{ $existingCover ? 'has-preview' : '' }}" data-existing="{{ $existingCover }}">
                        <input id="cover_image" name="cover_image" type="file" accept="image/jpeg,image/png,image/webp" aria-label="Pilih foto sampul">
                        <div class="cg-drop-empty">
                            <div class="cg-drop-ico"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 16V4m0 0L8 8m4-4l4 4M4 16v3a1 1 0 001 1h14a1 1 0 001-1v-3" /></svg></div>
                            <b>Tarik foto ke sini</b>
                            <span>atau ketuk untuk memilih berkas</span>
                        </div>
                        <div class="cg-drop-preview"><img id="cg-drop-img" src="{{ $existingCover }}" alt="Pratinjau foto sampul"></div>
                        <p id="cg-drop-name" class="cg-drop-name">{{ $existingCover ? 'Foto saat ini' : '' }}</p>
                        <div class="cg-drop-actions">
                            <button type="button" id="cg-drop-pick">Ganti foto</button>
                            <button type="button" id="cg-drop-clear" hidden>Batal pilih</button>
                        </div>
                    </div>
                    <p class="cg-help">Format JPG, PNG, atau WEBP. Maksimal 4 MB.</p>
                    <p id="cg-cover-error" class="cg-err" role="alert" hidden></p>
                    @error('cover_image') <p class="cg-err">{{ $message }}</p> @enderror
                </div>

                <div id="fashion-fields" @if ($type === 'book') hidden @endif>
                    <div class="cg-grid c2">
                        <div class="cg-field">
                            <label for="fashion-material" class="cg-label">Bahan Utama</label>
                            <input id="fashion-material" name="details[material]" value="{{ $details['material'] ?? '' }}" placeholder="Sifon silk premium, Arabeschi, Mina..." class="cg-input" enterkeyhint="next">
                        </div>
                        <div class="cg-field">
                            <label for="fashion-dimension" class="cg-label">Ukuran / Dimensi</label>
                            <input id="fashion-dimension" name="details[dimension]" value="{{ $details['dimension'] ?? '' }}" placeholder="Contoh: 38cm x 45cm" class="cg-input" enterkeyhint="next">
                        </div>
                        <div class="cg-field">
                            <label for="fashion-model" class="cg-label">Model</label>
                            <input id="fashion-model" name="details[model]" value="{{ $details['model'] ?? '' }}" placeholder="Model potongan atau desain" class="cg-input" enterkeyhint="next">
                        </div>
                        <div class="cg-field">
                            <label for="fashion-request" class="cg-label">Catatan Request / Pemesanan</label>
                            <input id="fashion-request" name="details[request]" value="{{ $details['request'] ?? '' }}" placeholder="Contoh: Bisa request size dan model manset" class="cg-input" enterkeyhint="next">
                        </div>
                    </div>
                </div>

                <div id="book-fields" @if ($type !== 'book') hidden @endif>
                    <div class="cg-grid c2">
                        <div class="cg-field">
                            <label for="book-author" class="cg-label">Penulis</label>
                            <input id="book-author" name="details[author]" value="{{ $details['author'] ?? '' }}" class="cg-input" enterkeyhint="next">
                        </div>
                        <div class="cg-field">
                            <label for="book-publisher" class="cg-label">Penerbit</label>
                            <input id="book-publisher" name="details[publisher]" value="{{ $details['publisher'] ?? '' }}" class="cg-input" enterkeyhint="next">
                        </div>
                        <div class="cg-field span2">
                            <label for="book-isbn" class="cg-label">ISBN</label>
                            <input id="book-isbn" name="details[isbn]" value="{{ $details['isbn'] ?? '' }}" class="cg-input" enterkeyhint="next">
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- 3. Variasi --}}
        <details class="cg-card" id="cg-sec-3" {{ $variantOpen ? 'open' : '' }}>
            <summary>
                <div class="cg-card-head">
                    <span class="cg-badge"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1.500" /><rect x="14" y="3" width="7" height="7" rx="1.500" /><rect x="14" y="14" width="7" height="7" rx="1.500" /><rect x="3" y="14" width="7" height="7" rx="1.500" /></svg></span>
                    <div>
                        <h3>Variasi Produk</h3>
                        <p>Warna, bahan, ukuran, model, atau harga khusus.</p>
                    </div>
                    <span class="cg-pill">Opsional</span>
                    <svg class="cg-chev" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 9l6 6 6-6" /></svg>
                </div>
            </summary>
            <div class="cg-card-body">
                <div id="cg-variants" class="cg-items" data-next="{{ $nextVariantIndex }}">
                    @foreach ($variantRows as $index => $row)
                        <div class="cg-item" data-variant>
                            <div class="cg-item-head">
                                <button type="button" class="cg-toggle" aria-expanded="true">
                                    <span class="cg-num">01</span>
                                    <span class="cg-item-text">
                                        <span class="cg-item-title">Variasi baru</span>
                                        <small class="cg-item-sub">Belum ada detail</small>
                                    </span>
                                    <svg class="cg-chev" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 9l6 6 6-6" /></svg>
                                </button>
                                <button type="button" class="cg-iconbtn" data-action="duplicate" aria-label="Duplikat variasi" title="Duplikat">
                                    <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="9" y="9" width="13" height="13" rx="2" /><path d="M5 15H4a2 2 0 01-2-2V4a2 2 0 012-2h9a2 2 0 012 2v1" /></svg>
                                </button>
                                <button type="button" class="cg-iconbtn is-danger" data-action="remove" aria-label="Hapus variasi" title="Hapus">
                                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16M10 11v6M14 11v6M6 7l1 13h10l1-13M9 7V4h6v3" /></svg>
                                </button>
                            </div>
                            <div class="cg-item-body">
                                <div class="cg-grid item">
                                    @foreach ($variantFields as $key => $label)
                                        <div class="cg-field {{ in_array($key, ['label', 'price'], true) ? 'w2' : '' }}">
                                            <label class="cg-label" for="v-{{ $index }}-{{ $key }}">{{ $label }}@if ($key === 'price') <span class="cg-opt">(opsional)</span>@endif</label>
                                            @if ($key === 'price')
                                                <div class="cg-affix"><span>Rp</span>
                                                    <input id="v-{{ $index }}-{{ $key }}" data-key="{{ $key }}" name="variants[{{ $index }}][{{ $key }}]" type="number" inputmode="numeric" min="0" step="1" value="{{ $row[$key] }}" class="cg-input">
                                                </div>
                                            @else
                                                <input id="v-{{ $index }}-{{ $key }}" data-key="{{ $key }}" name="variants[{{ $index }}][{{ $key }}]" value="{{ $row[$key] }}" class="cg-input" enterkeyhint="next">
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <p id="cg-variants-empty" class="cg-empty" @if (count($variantRows)) hidden @endif>
                    Belum ada variasi. Tambahkan bila produk punya pilihan warna, ukuran, atau harga khusus.
                </p>

                <button type="button" id="cg-add-variant" class="cg-add">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14M5 12h14" /></svg>
                    Tambah Variasi
                </button>

                <template id="cg-variant-template">
                    <div class="cg-item" data-variant>
                        <div class="cg-item-head">
                            <button type="button" class="cg-toggle" aria-expanded="true">
                                <span class="cg-num">01</span>
                                <span class="cg-item-text">
                                    <span class="cg-item-title">Variasi baru</span>
                                    <small class="cg-item-sub">Belum ada detail</small>
                                </span>
                                <svg class="cg-chev" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 9l6 6 6-6" /></svg>
                            </button>
                            <button type="button" class="cg-iconbtn" data-action="duplicate" aria-label="Duplikat variasi" title="Duplikat">
                                <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="9" y="9" width="13" height="13" rx="2" /><path d="M5 15H4a2 2 0 01-2-2V4a2 2 0 012-2h9a2 2 0 012 2v1" /></svg>
                            </button>
                            <button type="button" class="cg-iconbtn is-danger" data-action="remove" aria-label="Hapus variasi" title="Hapus">
                                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16M10 11v6M14 11v6M6 7l1 13h10l1-13M9 7V4h6v3" /></svg>
                            </button>
                        </div>
                        <div class="cg-item-body">
                            <div class="cg-grid item">
                                @foreach ($variantFields as $key => $label)
                                    <div class="cg-field {{ in_array($key, ['label', 'price'], true) ? 'w2' : '' }}">
                                        <label class="cg-label" for="v-__INDEX__-{{ $key }}">{{ $label }}@if ($key === 'price') <span class="cg-opt">(opsional)</span>@endif</label>
                                        @if ($key === 'price')
                                            <div class="cg-affix"><span>Rp</span>
                                                <input id="v-__INDEX__-{{ $key }}" data-key="{{ $key }}" name="variants[__INDEX__][{{ $key }}]" type="number" inputmode="numeric" min="0" step="1" class="cg-input">
                                            </div>
                                        @else
                                            <input id="v-__INDEX__-{{ $key }}" data-key="{{ $key }}" name="variants[__INDEX__][{{ $key }}]" class="cg-input" enterkeyhint="next">
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </template>
            </div>
        </details>

        {{-- Status tayang --}}
        <label class="cg-card cg-switch" for="is_published">
            <input id="is_published" type="checkbox" role="switch" name="is_published" value="1" {{ $isPublished ? 'checked' : '' }}>
            <span class="cg-track" aria-hidden="true"></span>
            <span class="cg-switch-text">
                <b>Tampilkan di etalase publik</b>
                <small>Jika dinonaktifkan, produk tersimpan sebagai draft.</small>
            </span>
        </label>

        <div class="cg-bar">
            <div class="cg-bar-info">
                <span>Status produk</span>
                <strong id="cg-status">{{ $isPublished ? 'Tayang' : 'Draft' }}</strong>
                <small id="cg-bar-detail">0 variasi</small>
            </div>
            <button type="submit" class="cg-save" id="cg-submit">
                <span class="cg-save-text">Simpan Produk</span>
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6" /></svg>
            </button>
        </div>
    </form>
</div>

<script>
    (function ()
    {
        const $ = function (id) { return document.getElementById(id); };
        const form = $('cg-form');
        const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        let dirty = false;

        form.addEventListener('input', function () { dirty = true; });
        form.addEventListener('change', function () { dirty = true; });

        /* ---------- Jenis katalog ---------- */
        const fashionPanel = $('fashion-fields');
        const bookPanel = $('book-fields');

        function syncType()
        {
            const checked = form.querySelector('input[name="catalog_type"]:checked');
            const isBook = !!checked && checked.value === 'book';

            fashionPanel.hidden = isBook;
            bookPanel.hidden = !isBook;
        }

        form.querySelectorAll('input[name="catalog_type"]').forEach(function (radio)
        {
            radio.addEventListener('change', syncType);
        });
        syncType();

        /* ---------- Foto sampul ---------- */
        const drop = $('cg-drop');
        const fileInput = $('cover_image');
        const previewImg = $('cg-drop-img');
        const nameLabel = $('cg-drop-name');
        const pickButton = $('cg-drop-pick');
        const clearButton = $('cg-drop-clear');
        const errorBox = $('cg-cover-error');
        const existing = drop.getAttribute('data-existing') || '';
        const MAX_SIZE = 4 * 1024 * 1024;
        const ALLOWED = ['image/jpeg', 'image/png', 'image/webp'];
        let objectUrl = null;

        function showError(message)
        {
            errorBox.textContent = message;
            errorBox.hidden = !message;
        }

        function setPreview(src, label, isNew)
        {
            if (src)
            {
                previewImg.src = src;
                nameLabel.textContent = label;
                drop.classList.add('has-preview');
            }
            else
            {
                previewImg.removeAttribute('src');
                nameLabel.textContent = '';
                drop.classList.remove('has-preview');
            }

            clearButton.hidden = !isNew;
        }

        function resetCover()
        {
            if (objectUrl) { URL.revokeObjectURL(objectUrl); objectUrl = null; }

            fileInput.value = '';
            setPreview(existing, 'Foto saat ini', false);
        }

        fileInput.addEventListener('change', function ()
        {
            showError('');

            const file = fileInput.files && fileInput.files[0];

            if (!file) { resetCover(); return; }
            if (ALLOWED.indexOf(file.type) === -1) { resetCover(); showError('Format foto harus JPG, PNG, atau WEBP.'); return; }
            if (file.size > MAX_SIZE) { resetCover(); showError('Ukuran foto melebihi 4 MB.'); return; }

            if (objectUrl) { URL.revokeObjectURL(objectUrl); }

            objectUrl = URL.createObjectURL(file);
            setPreview(objectUrl, file.name + ' · ' + (file.size / 1048576).toFixed(1) + ' MB', true);
        });

        ['dragenter', 'dragover'].forEach(function (name)
        {
            drop.addEventListener(name, function () { drop.classList.add('is-over'); });
        });
        ['dragleave', 'drop'].forEach(function (name)
        {
            drop.addEventListener(name, function () { drop.classList.remove('is-over'); });
        });

        pickButton.addEventListener('click', function () { fileInput.click(); });
        clearButton.addEventListener('click', function () { showError(''); resetCover(); });

        /* ---------- Variasi ---------- */
        const list = $('cg-variants');
        const template = $('cg-variant-template');
        const emptyNote = $('cg-variants-empty');
        let nextIndex = parseInt(list.getAttribute('data-next'), 10) || 0;

        function setCollapsed(item, collapsed)
        {
            item.classList.toggle('is-collapsed', collapsed);
            item.querySelector('.cg-toggle').setAttribute('aria-expanded', collapsed ? 'false' : 'true');
        }

        function summarize(item)
        {
            const label = item.querySelector('[data-key="label"]').value.trim();
            const parts = ['color', 'size', 'model', 'material']
                .map(function (key) { return item.querySelector('[data-key="' + key + '"]').value.trim(); })
                .filter(Boolean);

            item.querySelector('.cg-item-title').textContent = label || 'Variasi baru';
            item.querySelector('.cg-item-sub').textContent = parts.length ? parts.join(' · ') : 'Belum ada detail';
        }

        function refreshVariants()
        {
            const items = list.querySelectorAll('[data-variant]');

            items.forEach(function (item, index)
            {
                item.querySelector('.cg-num').textContent = String(index + 1).padStart(2, '0');
            });

            emptyNote.hidden = items.length > 0;
            $('cg-bar-detail').textContent = items.length + ' variasi';
        }

        function buildRow(values)
        {
            const holder = document.createElement('div');

            holder.innerHTML = template.innerHTML.replace(/__INDEX__/g, String(nextIndex++)).trim();

            const row = holder.firstElementChild;

            if (values)
            {
                Object.keys(values).forEach(function (key)
                {
                    const field = row.querySelector('[data-key="' + key + '"]');

                    if (field) { field.value = values[key]; }
                });
            }

            summarize(row);

            return row;
        }

        function readRow(row)
        {
            const values = {};

            row.querySelectorAll('[data-key]').forEach(function (field)
            {
                values[field.getAttribute('data-key')] = field.value;
            });

            return values;
        }

        $('cg-add-variant').addEventListener('click', function ()
        {
            list.querySelectorAll('[data-variant]').forEach(function (existingRow)
            {
                if (existingRow.querySelector('[data-key="label"]').value.trim()) { setCollapsed(existingRow, true); }
            });

            const row = buildRow();

            list.appendChild(row);
            refreshVariants();
            row.scrollIntoView({ behavior: reduceMotion ? 'auto' : 'smooth', block: 'start' });
            row.querySelector('[data-key="label"]').focus({ preventScroll: true });
            dirty = true;
        });

        list.addEventListener('click', function (event)
        {
            const row = event.target.closest('[data-variant]');

            if (!row) { return; }

            const action = event.target.closest('[data-action]');
            const toggle = event.target.closest('.cg-toggle');

            if (toggle)
            {
                setCollapsed(row, !row.classList.contains('is-collapsed'));
            }
            else if (action && action.getAttribute('data-action') === 'duplicate')
            {
                const copy = buildRow(readRow(row));

                row.after(copy);
                refreshVariants();
                copy.querySelector('[data-key="label"]').focus({ preventScroll: true });
                dirty = true;
            }
            else if (action)
            {
                dirty = true;

                if (reduceMotion)
                {
                    row.remove();
                    refreshVariants();
                    return;
                }

                row.classList.add('is-leaving');
                setTimeout(function () { row.remove(); refreshVariants(); }, 180);
            }
        });

        list.addEventListener('input', function (event)
        {
            const row = event.target.closest('[data-variant]');

            if (row) { summarize(row); }
        });

        // Variasi yang sudah ada diringkas bila jumlahnya banyak
        const initialRows = list.querySelectorAll('[data-variant]');

        initialRows.forEach(function (row) { summarize(row); });
        if (initialRows.length > 3) { initialRows.forEach(function (row) { setCollapsed(row, true); }); }
        refreshVariants();

        /* ---------- Status tayang ---------- */
        $('is_published').addEventListener('change', function ()
        {
            $('cg-status').textContent = this.checked ? 'Tayang' : 'Draft';
        });

        /* ---------- Kenyamanan input ---------- */
        // Pilih seluruh isi angka saat fokus agar mudah diganti
        form.addEventListener('focusin', function (event)
        {
            const target = event.target;

            if (target.matches('input[type=number]') && target.value !== '')
            {
                setTimeout(function () { target.select(); }, 0);
            }
        });

        // Enter pindah ke kolom berikutnya, bukan langsung menyimpan form
        form.addEventListener('keydown', function (event)
        {
            const target = event.target;

            if (event.key !== 'Enter' || !target.matches('input:not([type=submit]):not([type=radio]):not([type=checkbox]):not([type=file])')) { return; }

            event.preventDefault();

            const fields = Array.from(form.querySelectorAll('input:not([type=hidden]):not([type=radio]):not([type=checkbox]):not([type=file]), textarea'))
                .filter(function (field) { return field.offsetParent !== null; });
            const next = fields[fields.indexOf(target) + 1];

            if (next) { next.focus(); }
        });

        // Buka bagian yang tersembunyi bila berisi kolom yang belum valid
        form.addEventListener('invalid', function (event)
        {
            const row = event.target.closest('[data-variant]');
            const details = event.target.closest('details');

            if (row) { setCollapsed(row, false); }
            if (details) { details.open = true; }
        }, true);

        /* ---------- Simpan ---------- */
        const saveButton = $('cg-submit');
        const saveText = saveButton.querySelector('.cg-save-text');

        form.addEventListener('submit', function ()
        {
            dirty = false;
            saveButton.disabled = true;
            saveText.textContent = 'Menyimpan...';
        });

        window.addEventListener('pageshow', function ()
        {
            saveButton.disabled = false;
            saveText.textContent = 'Simpan Produk';
        });

        window.addEventListener('beforeunload', function (event)
        {
            if (!dirty) { return; }

            event.preventDefault();
            event.returnValue = '';
        });

        /* ---------- Penanda langkah ---------- */
        const stepLinks = document.querySelectorAll('.cg-step');

        stepLinks.forEach(function (link)
        {
            link.addEventListener('click', function (event)
            {
                event.preventDefault();

                const target = $(link.dataset.sec);

                if (target.tagName === 'DETAILS') { target.open = true; }

                target.scrollIntoView({ behavior: reduceMotion ? 'auto' : 'smooth', block: 'start' });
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

            ['cg-sec-1', 'cg-sec-2', 'cg-sec-3'].forEach(function (id) { observer.observe($(id)); });
        }
    })();
</script>
@endsection