@extends('layouts.admin')

@section('title', 'Data Ukuran')
@section('page-heading', 'Data Ukuran')

@section('content')
<style>
    .measurement-page {
        --po-gold: var(--kf-gold, #d9ad45);
        --po-gold-light: var(--kf-gold-light, #f7e2a0);
        --po-deep: var(--kf-gold-deep, #8a6414);
        --po-ink: #17140e;
        --po-line: #e7dfcd;
        --po-soft: #faf6ec;
        --po-muted: #7b7566;
        max-width: 64rem;
        margin: 0 auto;
        color: var(--po-ink);
        font-family: var(--kf-sans, system-ui, sans-serif);
    }

    .measurement-intro {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 18px;
    }

    .measurement-intro p {
        margin: 0;
        color: var(--po-deep);
        font-size: 11px;
        font-weight: 800;
        letter-spacing: .18em;
        text-transform: uppercase;
    }

    .measurement-intro p + p {
        margin-top: 6px;
        color: var(--po-muted);
        font-size: 14px;
        font-weight: 400;
        letter-spacing: 0;
        line-height: 1.5;
        text-transform: none;
    }

    .measurement-action {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 46px;
        padding: 0 16px;
        border-radius: 15px;
        background: var(--kf-gold-metal);
        color: #17140e;
        font-size: 13px;
        font-weight: 800;
        text-decoration: none;
        white-space: nowrap;
    }

    .measurement-stats {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 9px;
        margin-bottom: 16px;
    }

    .measurement-stat {
        min-width: 0;
        padding: 14px 12px;
        border: 1px solid var(--po-line);
        border-radius: 18px;
        background: #fff;
    }

    .measurement-stat strong {
        display: block;
        color: var(--po-ink);
        font: 700 24px/1.1 var(--kf-serif, Georgia, serif);
    }

    .measurement-stat span {
        display: block;
        margin-top: 5px;
        color: var(--po-muted);
        font-size: 10px;
        font-weight: 700;
    }

    .measurement-card {
        overflow: hidden;
        border: 1px solid var(--po-line);
        border-radius: 24px;
        background: #fff;
        box-shadow: 0 16px 32px -26px rgba(23, 20, 14, .55);
    }

    .measurement-card-head {
        padding: 18px 18px 14px;
    }

    .measurement-card-head h3 {
        margin: 0;
        color: var(--po-ink);
        font: 700 23px/1.15 var(--kf-serif, Georgia, serif);
    }

    .measurement-card-head p {
        margin: 3px 0 0;
        color: var(--po-muted);
        font-size: 12px;
    }

    .measurement-search {
        display: flex;
        gap: 8px;
        padding: 0 18px 18px;
    }

    .measurement-search input {
        width: 100%;
        min-height: 50px;
        padding: 0 14px;
        border: 1.5px solid var(--po-line);
        border-radius: 15px;
        outline: none;
        background: var(--po-soft);
        color: var(--po-ink);
        font: 500 15px var(--kf-sans, system-ui, sans-serif);
    }

    .measurement-search input:focus {
        border-color: var(--po-gold);
        background: #fff;
        box-shadow: 0 0 0 4px rgba(217, 173, 69, .22);
    }

    .measurement-search button {
        min-width: 54px;
        border: 0;
        border-radius: 15px;
        background: var(--po-ink);
        color: var(--po-gold-light);
        font-size: 13px;
        font-weight: 800;
    }

    .measurement-list {
        display: grid;
        gap: 10px;
        padding: 0 14px 14px;
    }

    .measurement-row {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 14px;
        border: 1px solid #eee7d8;
        border-radius: 18px;
        background: #fffdf8;
    }

    .measurement-avatar {
        display: grid;
        place-items: center;
        flex: none;
        width: 44px;
        height: 44px;
        border-radius: 15px;
        background: var(--kf-gold-metal);
        color: #17140e;
        font-weight: 800;
    }

    .measurement-info {
        flex: 1;
        min-width: 0;
    }

    .measurement-info strong {
        display: block;
        color: var(--po-ink);
        font-size: 14px;
        font-weight: 800;
    }

    .measurement-info p {
        margin: 3px 0 0;
        color: var(--po-muted);
        font-size: 11px;
        line-height: 1.5;
    }

    .measurement-tags {
        display: flex;
        flex-wrap: wrap;
        gap: 5px;
        margin-top: 8px;
    }

    .measurement-tag {
        padding: 4px 8px;
        border-radius: 999px;
        background: #f4ecd6;
        color: var(--po-deep);
        font-size: 10px;
        font-weight: 800;
    }

    .measurement-edit {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 34px;
        padding: 0 10px;
        border: 1px solid var(--po-line);
        border-radius: 11px;
        color: var(--po-deep);
        font-size: 11px;
        font-weight: 800;
        text-decoration: none;
    }

    .measurement-empty {
        padding: 34px 18px;
        text-align: center;
        color: var(--po-muted);
        font-size: 13px;
        line-height: 1.6;
    }

    .measurement-pagination {
        padding: 0 18px 18px;
    }

    @media (min-width: 640px) {
        .measurement-stats {
            gap: 14px;
        }

        .measurement-stat {
            padding: 18px;
        }

        .measurement-list {
            padding: 0 18px 18px;
        }
    }

    @media (max-width: 390px) {
        .measurement-intro {
            flex-direction: column;
        }

        .measurement-action {
            width: 100%;
        }

        .measurement-stats {
            gap: 6px;
        }

        .measurement-stat {
            padding: 12px 9px;
        }

        .measurement-stat strong {
            font-size: 20px;
        }

        .measurement-stat span {
            font-size: 9px;
        }

        .measurement-row {
            flex-wrap: wrap;
        }

        .measurement-edit {
            margin-left: 56px;
        }
    }
</style>

<div class="measurement-page">
    <div class="measurement-intro">
        <div>
            <p>Tailoring / Measurement</p>
            <p>Simpan ukuran pelanggan dan riwayat pengukuran untuk pesanan berikutnya.</p>
        </div>
        <a href="{{ route('tailoring.measurements.create') }}" class="measurement-action">＋ Catat Ukuran</a>
    </div>

    @if (session('success'))
        <div class="mb-4 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm font-semibold text-green-800" role="status">
            {{ session('success') }}
        </div>
    @endif

    <div class="measurement-stats">
        <div class="measurement-stat">
            <strong>{{ number_format($summary['total'], 0, ',', '.') }}</strong>
            <span>Catatan Ukuran</span>
        </div>
        <div class="measurement-stat">
            <strong>{{ number_format($summary['customers'], 0, ',', '.') }}</strong>
            <span>Pelanggan Terukur</span>
        </div>
        <div class="measurement-stat">
            <strong>{{ $summary['latest'] ? \Carbon\Carbon::parse($summary['latest'])->format('d/m/y') : '—' }}</strong>
            <span>Pengukuran Terakhir</span>
        </div>
    </div>

    <section class="measurement-card">
        <div class="measurement-card-head">
            <h3>Riwayat Pengukuran</h3>
            <p>{{ $measurements->total() }} catatan ditemukan</p>
        </div>

        <form method="GET" action="{{ route('tailoring.measurements.index') }}" class="measurement-search">
            <input type="search" name="q" value="{{ $search }}" placeholder="Cari nama pelanggan atau jenis ukuran..." aria-label="Cari riwayat ukuran">
            <button type="submit">Cari</button>
        </form>

        <div class="measurement-list">
            @forelse ($measurements as $item)
                @php
                    $typeLabels = ['baju' => 'Baju', 'celana_rok' => 'Celana / Rok', 'jilbab' => 'Jilbab', 'custom' => 'Custom'];
                @endphp
                <article class="measurement-row">
                    <span class="measurement-avatar">{{ mb_strtoupper(mb_substr($item->customer_name, 0, 1)) }}</span>
                    <div class="measurement-info">
                        <strong>{{ $item->customer_name }}</strong>
                        <p>{{ $item->customer_phone ?: 'Nomor HP belum tersedia' }} · {{ \Carbon\Carbon::parse($item->measured_at)->format('d M Y') }}</p>
                        <div class="measurement-tags">
                            <span class="measurement-tag">{{ $typeLabels[$item->measurement_type] ?? 'Ukuran' }}</span>
                            @if ($item->size_label || $item->size_label_custom)
                                <span class="measurement-tag">{{ $item->size_label_custom ?: $item->size_label }}</span>
                            @endif
                        </div>
                    </div>
                    <a href="{{ route('tailoring.measurements.edit', $item->id) }}" class="measurement-edit">Edit</a>
                </article>
            @empty
                <div class="measurement-empty">
                    <strong class="block mb-1 text-gray-800">Belum ada data ukuran</strong>
                    Catat pengukuran pelanggan untuk mulai membangun riwayat ukuran.
                </div>
            @endforelse
        </div>

        @if ($measurements->hasPages())
            <div class="measurement-pagination">{{ $measurements->links() }}</div>
        @endif
    </section>
</div>
@endsection
