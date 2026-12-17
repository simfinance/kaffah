@extends('layouts.admin')

@section('title', 'Katalog')
@section('page-heading', 'Katalog')

@section('content')
@php
    $filtered = request()->filled('search') || request()->filled('type') || request()->filled('category');
@endphp
<style>
    .cg-page { --cg-gold: var(--kf-gold, #d9ad45); --cg-gold-light: var(--kf-gold-light, #f7e2a0); --cg-deep: var(--kf-gold-deep, #8a6414); --cg-ink: #17140e; --cg-line: #e7dfcd; --cg-soft: #faf6ec; --cg-muted: #7b7566; --cg-danger: #b4322a; --cg-metal: var(--kf-gold-metal, linear-gradient(135deg, #fbeab0 0%, #dcb04a 42%, #a87b1c 68%, #f1d27c 100%)); max-width: 72rem; margin: 0 auto; font-family: var(--kf-sans, system-ui, sans-serif); color: var(--cg-ink); }
    .cg-page *, .cg-page *::before, .cg-page *::after { box-sizing: border-box; }
    .cg-page [hidden] { display: none !important; }
    .cg-page svg { width: 20px; height: 20px; flex: none; fill: none; stroke: currentColor; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; }
    .cg-page a { text-decoration: none; color: inherit; }

    /* Pengantar */
    .cg-intro { display: flex; align-items: flex-start; justify-content: space-between; gap: 12px; margin-bottom: 16px; }
    .cg-crumb { margin: 0; font-size: 11px; font-weight: 800; letter-spacing: .18em; text-transform: uppercase; color: var(--cg-deep); }
    .cg-intro p:last-child { margin: 6px 0 0; font-size: 14px; line-height: 1.5; color: var(--cg-muted); }
    .cg-new { flex: none; display: inline-flex; align-items: center; gap: 8px; min-height: 46px; padding: 0 18px; border-radius: 15px; background: var(--cg-metal); color: #0b0a08 !important; font: 800 13.5px var(--kf-sans, system-ui, sans-serif); box-shadow: 0 8px 20px -10px rgba(217, 173, 69, .8); transition: transform .12s; }
    .cg-new:active { transform: scale(.96); }

    /* Statistik */
    .cg-stats { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px; margin-bottom: 16px; }
    .cg-stat { padding: 14px 16px; border: 1px solid var(--cg-line); border-radius: 20px; background: #fff; }
    .cg-stat strong { display: block; font: 700 30px/1 var(--kf-serif, Georgia, serif); font-variant-numeric: tabular-nums; }
    .cg-stat span { display: block; margin-top: 7px; font-size: 12px; font-weight: 600; color: var(--cg-muted); }
    .cg-stat.is-live { border-color: rgba(217, 173, 69, .55); background: var(--cg-ink); }
    .cg-stat.is-live strong { color: var(--cg-gold-light); }
    .cg-stat.is-live span { color: #a89f8a; }

    /* Notifikasi */
    .cg-alert { display: flex; align-items: center; gap: 10px; margin-bottom: 16px; padding: 14px 16px; border: 1px solid #bfe0c1; border-radius: 16px; background: #eef8ee; color: #1f5a27; font-size: 14px; font-weight: 700; line-height: 1.5; }

    /* Filter */
    .cg-filter { display: grid; gap: 12px; margin-bottom: 16px; padding: 14px; border: 1px solid var(--cg-line); border-radius: 24px; background: #fff; box-shadow: 0 16px 32px -26px rgba(23, 20, 14, .55); }
    .cg-search { position: relative; }
    .cg-search > svg { position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: var(--cg-muted); pointer-events: none; }
    .cg-input, .cg-select { display: block; width: 100%; min-height: 52px; padding: 0 14px; border: 1.5px solid var(--cg-line); border-radius: 15px; background-color: var(--cg-soft); color: var(--cg-ink); font: 500 16px var(--kf-sans, system-ui, sans-serif); outline: none; transition: border-color .2s, box-shadow .2s, background-color .2s; -webkit-appearance: none; appearance: none; }
    .cg-search .cg-input { padding-left: 44px; }
    .cg-input::placeholder { color: #aaa38f; }
    .cg-input:focus, .cg-select:focus { border-color: var(--cg-gold); background-color: #fff; box-shadow: 0 0 0 4px rgba(217, 173, 69, .22); }
    .cg-select { padding-right: 40px; cursor: pointer; background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%238a6414' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E"); background-repeat: no-repeat; background-position: right 12px center; background-size: 18px; }
    .cg-filter-row { display: flex; flex-wrap: wrap; align-items: center; gap: 10px; }
    .cg-chips { display: flex; flex-wrap: wrap; gap: 8px; }
    .cg-chip { position: relative; display: block; }
    .cg-chip input { position: absolute; inset: 0; width: 100%; height: 100%; margin: 0; opacity: 0; cursor: pointer; }
    .cg-chip span { display: inline-flex; align-items: center; min-height: 44px; padding: 0 16px; border: 1.5px solid var(--cg-line); border-radius: 999px; background: #fff; color: #4a4538; font: 700 13px var(--kf-sans, system-ui, sans-serif); transition: .15s; }
    .cg-chip input:checked + span { border-color: var(--cg-ink); background: var(--cg-ink); color: var(--cg-gold-light); }
    .cg-chip input:focus-visible + span { outline: 2px solid var(--cg-gold); outline-offset: 2px; }
    .cg-select-wrap { flex: 1 1 170px; min-width: 150px; }
    .cg-seg { display: inline-flex; overflow: hidden; margin-left: auto; border: 1.5px solid var(--cg-line); border-radius: 15px; background: #fff; }
    .cg-seg button { display: grid; place-items: center; width: 46px; height: 44px; border: 0; background: transparent; color: var(--cg-muted); cursor: pointer; transition: .15s; }
    .cg-seg button[aria-pressed="true"] { background: var(--cg-ink); color: var(--cg-gold-light); }

    .cg-count { margin: 0 0 12px; font-size: 13px; font-weight: 600; color: var(--cg-muted); }

    /* Status */
    .cg-badge { display: inline-flex; align-items: center; gap: 6px; padding: 4px 10px 4px 9px; border-radius: 999px; font-size: 11px; font-weight: 800; line-height: 1.3; white-space: nowrap; }
    .cg-badge::before { content: ''; width: 6px; height: 6px; border-radius: 50%; background: currentColor; }
    .cg-badge.is-live { background: var(--cg-ink); color: var(--cg-gold-light); }
    .cg-badge.is-draft { background: #efe8d6; color: var(--cg-deep); }

    /* Galeri */
    .cg-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; }
    .cg-card { display: flex; flex-direction: column; overflow: hidden; border: 1px solid var(--cg-line); border-radius: 22px; background: #fff; box-shadow: 0 16px 32px -28px rgba(23, 20, 14, .6); transition: transform .2s, box-shadow .2s, border-color .2s; }
    .cg-thumb { position: relative; aspect-ratio: 4 / 5; overflow: hidden; background: var(--cg-ink); }
    .cg-thumb img { display: block; width: 100%; height: 100%; object-fit: cover; transition: transform .5s; }
    .cg-thumb .cg-badge { position: absolute; top: 10px; left: 10px; box-shadow: 0 4px 12px -4px rgba(0, 0, 0, .4); }
    .cg-thumb .cg-badge.is-draft { background: rgba(255, 255, 255, .94); }
    .cg-ph { position: absolute; inset: 0; display: grid; place-items: center; align-content: center; gap: 4px; text-align: center; background: radial-gradient(circle at 30% 20%, rgba(217, 173, 69, .22), transparent 60%), var(--cg-ink); color: var(--cg-gold); font: 600 20px var(--kf-serif, Georgia, serif); }
    .cg-ph small { font: 500 11.5px var(--kf-sans, system-ui, sans-serif); color: #8f8672; }
    .cg-card-body { flex: 1; padding: 12px 14px 10px; }
    .cg-cat { margin: 0; font-size: 11.5px; font-weight: 800; color: var(--cg-deep); }
    .cg-title { margin: 3px 0 0; overflow: hidden; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; font: 700 18px/1.2 var(--kf-serif, Georgia, serif); }
    .cg-meta { margin: 5px 0 0; font-size: 11.5px; color: var(--cg-muted); }
    .cg-price { margin: 10px 0 0; font-size: 14.5px; font-weight: 800; }
    .cg-price.is-empty { font-weight: 500; font-size: 12.5px; color: #a39d8c; }
    .cg-card-actions { display: flex; align-items: center; justify-content: space-between; padding: 6px 6px 8px 14px; border-top: 1px solid #f0e9d8; }
    .cg-edit { font-size: 13px; font-weight: 800; color: #6e4f0c !important; }

    .cg-iconbtn { display: grid; place-items: center; width: 42px; height: 42px; border: 0; border-radius: 13px; background: transparent; color: var(--cg-muted); cursor: pointer; transition: .15s; }
    .cg-iconbtn:hover { background: #f7f1e0; color: var(--cg-deep); }
    .cg-iconbtn.is-danger { color: var(--cg-danger); }
    .cg-iconbtn.is-danger:hover { background: #fdf0ee; }

    /* Daftar */
    .cg-list { display: none; gap: 10px; }
    .cg-row { display: flex; align-items: center; gap: 12px; padding: 10px 6px 10px 10px; border: 1px solid var(--cg-line); border-radius: 22px; background: #fff; box-shadow: 0 16px 32px -28px rgba(23, 20, 14, .6); }
    .cg-row-img { position: relative; flex: none; width: 68px; height: 68px; overflow: hidden; border-radius: 16px; background: var(--cg-ink); }
    .cg-row-img img { display: block; width: 100%; height: 100%; object-fit: cover; }
    .cg-row-img .cg-ph { font-size: 12px; }
    .cg-row-main { flex: 1; min-width: 0; }
    .cg-row-main h3 { margin: 0; overflow: hidden; font: 700 18px/1.2 var(--kf-serif, Georgia, serif); text-overflow: ellipsis; white-space: nowrap; }
    .cg-row-main .cg-meta { overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .cg-row-line { display: flex; align-items: center; flex-wrap: wrap; gap: 8px; margin-top: 7px; }
    .cg-row-line .cg-price { margin: 0; }
    .cg-row-actions { display: flex; flex: none; }

    #cg-wrap[data-view="list"] .cg-grid { display: none; }
    #cg-wrap[data-view="list"] .cg-list { display: grid; }
    #cg-results { transition: opacity .2s; }
    #cg-results.is-loading { opacity: .45; pointer-events: none; }

    /* Kosong */
    .cg-empty { padding: 44px 20px; border: 1.5px dashed #e2d3a8; border-radius: 24px; background: #fffaf0; text-align: center; }
    .cg-empty-mark { display: grid; place-items: center; width: 60px; height: 60px; margin: 0 auto 14px; border-radius: 20px; background: var(--cg-ink); color: var(--cg-gold-light); }
    .cg-empty-mark svg { width: 26px; height: 26px; }
    .cg-empty h3 { margin: 0; font: 700 24px/1.2 var(--kf-serif, Georgia, serif); }
    .cg-empty p { margin: 8px auto 18px; max-width: 340px; font-size: 14px; line-height: 1.5; color: var(--cg-muted); }
    .cg-btn { display: inline-flex; align-items: center; justify-content: center; gap: 8px; min-height: 48px; padding: 0 22px; border: 1.5px solid var(--cg-line); border-radius: 15px; background: #fff; color: var(--cg-ink) !important; font: 800 14px var(--kf-sans, system-ui, sans-serif); cursor: pointer; transition: .15s; }
    .cg-btn:active { transform: scale(.97); }
    .cg-btn.gold { border: 0; background: var(--cg-metal); color: #0b0a08 !important; }
    .cg-btn.danger { border: 0; background: var(--cg-danger); color: #fff !important; }

    /* Pagination */
    .cg-pager { margin-top: 20px; }
    .cg-pager svg { width: 18px; height: 18px; }
    .cg-pager p { font-size: 13px !important; color: var(--cg-muted) !important; }
    .cg-pager a, .cg-pager span[aria-disabled="true"] > span, .cg-pager span[aria-current="page"] > span { border-radius: 12px !important; border: 1px solid var(--cg-line) !important; background: #fff !important; color: var(--cg-ink) !important; box-shadow: none !important; margin-left: 4px !important; }
    .cg-pager a:hover { border-color: var(--cg-gold) !important; background: #fffaf0 !important; }
    .cg-pager span[aria-current="page"] > span { border-color: var(--cg-ink) !important; background: var(--cg-ink) !important; color: var(--cg-gold-light) !important; }
    .cg-pager span[aria-disabled="true"] > span { opacity: .5; }

    /* Dialog hapus */
    .cg-dialog { position: fixed; inset: 0; width: calc(100% - 32px); max-width: 400px; max-height: calc(100% - 32px); margin: auto; padding: 0; border: 0; border-radius: 26px; background: #fff; color: var(--cg-ink); box-shadow: 0 40px 80px -30px rgba(23, 20, 14, .65); }
    .cg-dialog::backdrop { background: rgba(23, 20, 14, .55); -webkit-backdrop-filter: blur(4px); backdrop-filter: blur(4px); }
    .cg-dialog[open] { animation: cg-pop .22s cubic-bezier(.2, .7, .2, 1) both; }
    .cg-dialog-body { padding: 26px 24px 22px; }
    .cg-dialog-ico { display: grid; place-items: center; width: 52px; height: 52px; margin-bottom: 14px; border-radius: 17px; background: #fdf0ee; color: var(--cg-danger); }
    .cg-dialog h3 { margin: 0; font: 700 26px/1.15 var(--kf-serif, Georgia, serif); }
    .cg-dialog p { margin: 8px 0 0; font-size: 14px; line-height: 1.55; color: var(--cg-muted); }
    .cg-dialog p strong { color: var(--cg-ink); }
    .cg-dialog-actions { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-top: 22px; }
    .cg-btn.is-busy { opacity: .7; pointer-events: none; }
    @keyframes cg-pop { from { opacity: 0; transform: translateY(10px) scale(.97); } to { opacity: 1; transform: none; } }

    .cg-page :focus-visible { outline: 2px solid var(--cg-gold); outline-offset: 2px; }

    @media (min-width: 640px) {
        .cg-filter { padding: 16px 20px; }
        .cg-grid { gap: 16px; }
        .cg-card-body { padding: 14px 16px 12px; }
        .cg-title { font-size: 20px; }
    }
    @media (min-width: 768px) {
        .cg-stats { grid-template-columns: repeat(4, minmax(0, 1fr)); }
        .cg-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); }
    }
    @media (min-width: 1100px) {
        .cg-grid { grid-template-columns: repeat(4, minmax(0, 1fr)); }
    }
    @media (hover: hover) {
        .cg-card:hover { transform: translateY(-3px); border-color: #dcc78c; box-shadow: 0 26px 40px -26px rgba(23, 20, 14, .55); }
        .cg-card:hover .cg-thumb img { transform: scale(1.04); }
    }
    @media (prefers-reduced-motion: reduce) {
        .cg-page * { transition: none !important; animation: none !important; }
    }
</style>

<div class="cg-page">
    <div class="cg-intro">
        <div>
            <p class="cg-crumb">Katalog / Produk</p>
            <p>Kelola produk fashion dan buku beserta kategori serta variasinya.</p>
        </div>
        <a href="{{ route('admin.catalog.create') }}" class="cg-new">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14M5 12h14" /></svg>
            Tambah
        </a>
    </div>

    <div class="cg-stats">
        <div class="cg-stat"><strong>{{ number_format($summary['all']) }}</strong><span>Semua produk</span></div>
        <div class="cg-stat"><strong>{{ number_format($summary['fashion']) }}</strong><span>Fashion</span></div>
        <div class="cg-stat"><strong>{{ number_format($summary['book']) }}</strong><span>Buku</span></div>
        <div class="cg-stat is-live"><strong>{{ number_format($summary['published']) }}</strong><span>Ditayangkan</span></div>
    </div>

    @if (session('success'))
        <div class="cg-alert" role="status">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12.500l4.500 4.500L19 7.500" /></svg>
            {{ session('success') }}
        </div>
    @endif

    {{-- Filter: diterapkan otomatis, tanpa muat ulang halaman --}}
    <form id="cg-filter" method="GET" action="{{ route('admin.catalog.index') }}" class="cg-filter" role="search">
        <div class="cg-search">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M21 21l-4.350-4.350M11 18a7 7 0 100-14 7 7 0 000 14z" /></svg>
            <input type="search" name="search" value="{{ request('search') }}" placeholder="Cari nama, kode, deskripsi..." class="cg-input" aria-label="Cari produk" autocomplete="off" enterkeyhint="search">
        </div>

        <div class="cg-filter-row">
            <div class="cg-chips" role="radiogroup" aria-label="Jenis produk">
                <label class="cg-chip"><input type="radio" name="type" value="" {{ request('type') ? '' : 'checked' }}><span>Semua</span></label>
                <label class="cg-chip"><input type="radio" name="type" value="fashion" {{ request('type') === 'fashion' ? 'checked' : '' }}><span>Fashion</span></label>
                <label class="cg-chip"><input type="radio" name="type" value="book" {{ request('type') === 'book' ? 'checked' : '' }}><span>Buku</span></label>
            </div>
        </div>

        <div class="cg-filter-row">
            <div class="cg-select-wrap">
                <select name="category" class="cg-select" aria-label="Kategori">
                    <option value="">Semua kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category }}" {{ request('category') === $category ? 'selected' : '' }}>{{ $category }}</option>
                    @endforeach
                </select>
            </div>
            <div class="cg-seg" role="group" aria-label="Tampilan">
                <button type="button" data-view-btn="grid" aria-pressed="true" aria-label="Tampilan galeri" title="Galeri">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1.500" /><rect x="14" y="3" width="7" height="7" rx="1.500" /><rect x="14" y="14" width="7" height="7" rx="1.500" /><rect x="3" y="14" width="7" height="7" rx="1.500" /></svg>
                </button>
                <button type="button" data-view-btn="list" aria-pressed="false" aria-label="Tampilan daftar" title="Daftar">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01" /></svg>
                </button>
            </div>
            <button type="submit" id="cg-apply" class="cg-btn">Terapkan</button>
        </div>
    </form>

    <section id="cg-wrap" data-view="grid" aria-live="polite">
        <div id="cg-results">
            @if ($products->count())
                @if (method_exists($products, 'total'))
                    <p class="cg-count">{{ number_format($products->total()) }} produk {{ $filtered ? 'cocok dengan filter' : 'di katalog' }}</p>
                @endif

                {{-- Galeri --}}
                <div class="cg-grid">
                    @foreach ($products as $product)
                        @php $typeLabel = $product->catalog_type === 'book' ? 'Buku' : 'Fashion'; @endphp
                        <article class="cg-card">
                            <div class="cg-thumb">
                                @if ($product->cover_image)
                                    <img src="{{ asset('storage/' . $product->cover_image) }}" alt="" loading="lazy">
                                @else
                                    <div class="cg-ph">{{ $typeLabel }}<small>Belum ada foto</small></div>
                                @endif
                                <span class="cg-badge {{ $product->is_published ? 'is-live' : 'is-draft' }}">{{ $product->is_published ? 'Tayang' : 'Draft' }}</span>
                            </div>
                            <div class="cg-card-body">
                                <p class="cg-cat">{{ $product->category ?: $typeLabel }}</p>
                                <h3 class="cg-title">{{ $product->name }}</h3>
                                <p class="cg-meta">{{ $product->product_code ?: 'Tanpa kode' }} · Urutan {{ $product->sort_order }}</p>
                                <p class="cg-meta">Modal: Rp {{ number_format($product->cost_price ?? 0, 0, ',', '.') }}</p>
                                @if ($product->price > 0)
                                    <p class="cg-price">Jual: Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                                @else
                                    <p class="cg-price is-empty">Harga jual belum ditentukan</p>
                                @endif
                            </div>
                            <div class="cg-card-actions">
                                <a href="{{ route('admin.catalog.edit', $product->id) }}" class="cg-edit">Edit produk</a>
                                <button type="button" class="cg-iconbtn is-danger" data-delete-url="{{ route('admin.catalog.destroy', $product->id) }}" data-name="{{ $product->name }}" aria-label="Hapus {{ $product->name }}">
                                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16M10 11v6M14 11v6M6 7l1 13h10l1-13M9 7V4h6v3" /></svg>
                                </button>
                            </div>
                        </article>
                    @endforeach
                </div>

                {{-- Daftar --}}
                <div class="cg-list">
                    @foreach ($products as $product)
                        @php $typeLabel = $product->catalog_type === 'book' ? 'Buku' : 'Fashion'; @endphp
                        <article class="cg-row">
                            <div class="cg-row-img">
                                @if ($product->cover_image)
                                    <img src="{{ asset('storage/' . $product->cover_image) }}" alt="" loading="lazy">
                                @else
                                    <div class="cg-ph">{{ $typeLabel }}</div>
                                @endif
                            </div>
                            <div class="cg-row-main">
                                <h3>{{ $product->name }}</h3>
                                <p class="cg-meta">{{ $product->category ?: $typeLabel }} · {{ $product->product_code ?: 'Tanpa kode' }} · Urutan {{ $product->sort_order }}</p>
                                <div class="cg-row-line">
                                    <span class="cg-meta">Modal: Rp {{ number_format($product->cost_price ?? 0, 0, ',', '.') }}</span>
                                    @if ($product->price > 0)
                                        <span class="cg-price">Jual: Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                                    @else
                                        <span class="cg-price is-empty">Jual belum ditentukan</span>
                                    @endif
                                    <span class="cg-badge {{ $product->is_published ? 'is-live' : 'is-draft' }}">{{ $product->is_published ? 'Tayang' : 'Draft' }}</span>
                                </div>
                            </div>
                            <div class="cg-row-actions">
                                <a href="{{ route('admin.catalog.edit', $product->id) }}" class="cg-iconbtn" aria-label="Edit {{ $product->name }}">
                                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 20h9M16.500 3.500a2.100 2.100 0 013 3L7 19l-4 1 1-4 12.500-12.500z" /></svg>
                                </a>
                                <button type="button" class="cg-iconbtn is-danger" data-delete-url="{{ route('admin.catalog.destroy', $product->id) }}" data-name="{{ $product->name }}" aria-label="Hapus {{ $product->name }}">
                                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16M10 11v6M14 11v6M6 7l1 13h10l1-13M9 7V4h6v3" /></svg>
                                </button>
                            </div>
                        </article>
                    @endforeach
                </div>
            @else
                <div class="cg-empty">
                    <div class="cg-empty-mark">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 7l-8-4-8 4m16 0v10l-8 4m8-14l-8 4m0 10L4 17V7m8 4v10" /></svg>
                    </div>
                    @if ($filtered)
                        <h3>Tidak ada produk yang cocok</h3>
                        <p>Coba ubah kata kunci atau longgarkan filter yang sedang dipakai.</p>
                        <a href="{{ route('admin.catalog.index') }}" class="cg-btn">Reset filter</a>
                    @else
                        <h3>Belum ada produk di katalog</h3>
                        <p>Tambahkan produk fashion atau buku untuk mulai mengisi etalase.</p>
                        <a href="{{ route('admin.catalog.create') }}" class="cg-btn gold">Tambah produk pertama</a>
                    @endif
                </div>
            @endif

            @if (method_exists($products, 'hasPages') && $products->hasPages())
                <nav class="cg-pager" aria-label="Halaman daftar produk">{{ $products->links() }}</nav>
            @endif
        </div>
    </section>

    {{-- Dialog hapus --}}
    <dialog id="cg-delete" class="cg-dialog" aria-labelledby="cg-delete-title">
        <form method="POST" id="cg-delete-form" action="">
            @csrf
            @method('DELETE')
            <div class="cg-dialog-body">
                <div class="cg-dialog-ico">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16M10 11v6M14 11v6M6 7l1 13h10l1-13M9 7V4h6v3" /></svg>
                </div>
                <h3 id="cg-delete-title">Hapus produk ini?</h3>
                <p><strong id="cg-delete-name">Produk</strong> akan dihapus dari katalog beserta variasinya. Tindakan ini tidak dapat dibatalkan.</p>
                <div class="cg-dialog-actions">
                    <button type="button" class="cg-btn" data-dialog-close>Batal</button>
                    <button type="submit" class="cg-btn danger" id="cg-delete-confirm">Ya, hapus</button>
                </div>
            </div>
        </form>
    </dialog>
</div>

<script>
    (function ()
    {
        const filterForm = document.getElementById('cg-filter');
        const results = document.getElementById('cg-results');
        const wrap = document.getElementById('cg-wrap');
        const applyButton = document.getElementById('cg-apply');
        const searchInput = filterForm.querySelector('input[name="search"]');
        let controller = null;
        let timer = null;

        // Filter berjalan otomatis, jadi tombol "Terapkan" disembunyikan
        applyButton.hidden = true;

        function buildUrl()
        {
            const params = new URLSearchParams();

            new FormData(filterForm).forEach(function (value, key)
            {
                if (value !== '') { params.append(key, value); }
            });

            const query = params.toString();

            return filterForm.getAttribute('action') + (query ? '?' + query : '');
        }

        function load(url, scrollToTop)
        {
            if (controller) { controller.abort(); }

            const current = controller = new AbortController();
            results.classList.add('is-loading');
            results.setAttribute('aria-busy', 'true');

            fetch(url, {
                headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'text/html' },
                credentials: 'same-origin',
                signal: current.signal
            })
                .then(function (response)
                {
                    if (!response.ok) { throw new Error('HTTP ' + response.status); }
                    return response.text();
                })
                .then(function (html)
                {
                    const doc = new DOMParser().parseFromString(html, 'text/html');
                    const next = doc.getElementById('cg-results');

                    if (!next) { throw new Error('Hasil tidak ditemukan'); }

                    results.innerHTML = next.innerHTML;
                    history.replaceState(null, '', url);

                    if (scrollToTop) { wrap.scrollIntoView({ behavior: 'smooth', block: 'start' }); }
                })
                .catch(function (error)
                {
                    if (error.name === 'AbortError') { return; }
                    let message = results.querySelector('[data-search-error]');

                    if (!message)
                    {
                        message = document.createElement('p');
                        message.setAttribute('data-search-error', '');
                        message.setAttribute('role', 'alert');
                        message.className = 'cg-count';
                        results.prepend(message);
                    }

                    message.textContent = 'Pencarian gagal dimuat. Periksa koneksi lalu coba lagi.';
                })
                .finally(function ()
                {
                    if (controller !== current) { return; }
                    results.classList.remove('is-loading');
                    results.removeAttribute('aria-busy');
                });
        }

        filterForm.addEventListener('submit', function (event)
        {
            event.preventDefault();
            load(buildUrl());
        });

        filterForm.addEventListener('change', function () { load(buildUrl()); });

        searchInput.addEventListener('input', function ()
        {
            clearTimeout(timer);
            timer = setTimeout(function () { load(buildUrl()); }, 350);
        });

        results.addEventListener('click', function (event)
        {
            const link = event.target.closest('.cg-pager a[href]');

            if (!link) { return; }

            event.preventDefault();
            load(link.href, true);
        });

        // Galeri / daftar (diingat di browser)
        const viewButtons = document.querySelectorAll('[data-view-btn]');

        function setView(view)
        {
            wrap.setAttribute('data-view', view);

            viewButtons.forEach(function (button)
            {
                button.setAttribute('aria-pressed', button.getAttribute('data-view-btn') === view ? 'true' : 'false');
            });

            try { localStorage.setItem('cg-catalog-view', view); } catch (e) {}
        }

        let savedView = null;
        try { savedView = localStorage.getItem('cg-catalog-view'); } catch (e) {}
        setView(savedView === 'list' ? 'list' : 'grid');

        viewButtons.forEach(function (button)
        {
            button.addEventListener('click', function () { setView(button.getAttribute('data-view-btn')); });
        });

        // Dialog hapus
        const dialog = document.getElementById('cg-delete');
        const deleteForm = document.getElementById('cg-delete-form');
        const deleteName = document.getElementById('cg-delete-name');
        const deleteConfirm = document.getElementById('cg-delete-confirm');

        document.addEventListener('click', function (event)
        {
            const trigger = event.target.closest('[data-delete-url]');

            if (!trigger) { return; }

            deleteForm.setAttribute('action', trigger.getAttribute('data-delete-url'));
            deleteName.textContent = trigger.getAttribute('data-name');
            deleteConfirm.classList.remove('is-busy');
            dialog.showModal();
        });

        dialog.addEventListener('click', function (event)
        {
            if (event.target === dialog || event.target.closest('[data-dialog-close]')) { dialog.close(); }
        });

        deleteForm.addEventListener('submit', function () { deleteConfirm.classList.add('is-busy'); });
        window.addEventListener('pageshow', function () { deleteConfirm.classList.remove('is-busy'); });
    })();
</script>
@endsection