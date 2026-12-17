@extends('layouts.admin')

@section('title', 'Data Ukuran')
@section('page-heading', 'Data Ukuran')

@php
    $typeLabels = ['baju' => 'Baju', 'celana_rok' => 'Celana / Rok', 'jilbab' => 'Jilbab', 'custom' => 'Custom'];
@endphp

@section('content')
<style>
    .mz-page { --mz-gold: var(--kf-gold, #d9ad45); --mz-gold-light: var(--kf-gold-light, #f7e2a0); --mz-deep: var(--kf-gold-deep, #8a6414); --mz-ink: #17140e; --mz-line: #e7dfcd; --mz-soft: #faf6ec; --mz-muted: #7b7566; --mz-metal: var(--kf-gold-metal, linear-gradient(135deg, #fbeab0 0%, #dcb04a 42%, #a87b1c 68%, #f1d27c 100%)); max-width: 64rem; margin: 0 auto 32px; color: var(--mz-ink); font-family: var(--kf-sans, system-ui, sans-serif); }
    .mz-page *, .mz-page *::before, .mz-page *::after { box-sizing: border-box; }
    .mz-page [hidden] { display: none !important; }
    .mz-page svg { width: 20px; height: 20px; flex: none; }

    .mz-intro { display: flex; align-items: flex-start; justify-content: space-between; gap: 12px; margin-bottom: 16px; }
    .mz-crumb { margin: 0; color: var(--mz-deep); font-size: 11px; font-weight: 800; letter-spacing: .18em; text-transform: uppercase; }
    .mz-lead { margin: 6px 0 0; color: var(--mz-muted); font-size: 14px; line-height: 1.5; }
    .mz-cta { display: inline-flex; align-items: center; justify-content: center; gap: 8px; flex: none; min-height: 50px; padding: 0 20px; border-radius: 16px; background: var(--mz-metal); color: #0b0a08; font: 800 14px var(--kf-sans, system-ui, sans-serif); text-decoration: none; box-shadow: 0 10px 22px -10px rgba(217,173,69,.75); transition: transform .12s; }
    .mz-cta:active { transform: scale(.96); }
    .mz-intro .mz-cta { display: none; }

    .mz-alert { margin-bottom: 16px; padding: 14px 16px; border: 1px solid #bfe0c1; border-radius: 16px; background: #eef8ee; color: #1f5a27; font-size: 14px; font-weight: 700; }

    /* Ringkasan */
    .mz-stats { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); margin-bottom: 16px; border: 1px solid rgba(217,173,69,.45); border-radius: 24px; background: radial-gradient(120% 140% at 100% 0%, rgba(217,173,69,.22), transparent 55%), #0f0d0a; box-shadow: 0 20px 36px -24px rgba(11,10,8,.8); }
    .mz-stat { min-width: 0; padding: 18px 12px; text-align: center; }
    .mz-stat + .mz-stat { border-left: 1px solid rgba(217,173,69,.22); }
    .mz-stat strong { display: block; overflow: hidden; color: var(--mz-gold-light); font: 700 28px/1.1 var(--kf-serif, Georgia, serif); text-overflow: ellipsis; white-space: nowrap; font-variant-numeric: tabular-nums; }
    .mz-stat span { display: block; margin-top: 6px; color: #a89f8a; font-size: 10.5px; font-weight: 700; line-height: 1.3; }

    /* Kartu daftar */
    .mz-card { border: 1px solid var(--mz-line); border-radius: 24px; background: #fff; box-shadow: 0 16px 32px -26px rgba(23,20,14,.55); }
    .mz-head { display: flex; align-items: baseline; justify-content: space-between; gap: 10px; padding: 18px 18px 12px; }
    .mz-head h3 { margin: 0; font: 700 23px/1.15 var(--kf-serif, Georgia, serif); }
    .mz-count { color: var(--mz-muted); font-size: 12px; font-weight: 700; white-space: nowrap; }

    .mz-search { display: flex; gap: 8px; padding: 0 18px 14px; }
    .mz-search-field { position: relative; flex: 1; min-width: 0; }
    .mz-search-field > svg { position: absolute; top: 50%; left: 14px; transform: translateY(-50%); color: var(--mz-deep); pointer-events: none; }
    .mz-search input { display: block; width: 100%; min-height: 52px; padding: 0 44px; border: 1.5px solid var(--mz-line); border-radius: 15px; outline: none; background: var(--mz-soft); color: var(--mz-ink); font: 500 16px var(--kf-sans, system-ui, sans-serif); -webkit-appearance: none; appearance: none; transition: border-color .2s, box-shadow .2s, background .2s; }
    .mz-search input::-webkit-search-cancel-button { display: none; }
    .mz-search input:focus { border-color: var(--mz-gold); background: #fff; box-shadow: 0 0 0 4px rgba(217,173,69,.22); }
    .mz-clear { position: absolute; top: 50%; right: 6px; display: grid; place-items: center; width: 40px; height: 40px; transform: translateY(-50%); border-radius: 12px; color: var(--mz-muted); }
    .mz-search button { flex: none; min-width: 72px; border: 0; border-radius: 15px; background: var(--mz-ink); color: var(--mz-gold-light); font: 800 14px var(--kf-sans, system-ui, sans-serif); cursor: pointer; }
    .mz-search button:active { transform: scale(.96); }
    .mz-found { display: flex; align-items: center; gap: 8px; margin: 0 18px 12px; color: var(--mz-muted); font-size: 13px; }
    .mz-found b { padding: 4px 10px; border-radius: 999px; background: #f4ecd6; color: var(--mz-deep); }
    .mz-found a { color: var(--mz-deep); font-weight: 800; }

    .mz-list { display: grid; gap: 10px; padding: 0 14px 14px; }
    .mz-row { display: flex; align-items: center; gap: 14px; min-height: 84px; padding: 14px; border: 1px solid #eee7d8; border-radius: 20px; background: #fffdf8; color: inherit; text-decoration: none; transition: border-color .2s, transform .12s, box-shadow .2s; }
    .mz-row:hover { border-color: var(--mz-gold); box-shadow: 0 12px 24px -18px rgba(138,100,20,.7); }
    .mz-row:active { transform: scale(.985); }
    .mz-avatar { display: grid; place-items: center; flex: none; width: 48px; height: 48px; border-radius: 16px; background: var(--mz-metal); color: #0b0a08; font-size: 17px; font-weight: 800; }
    .mz-info { flex: 1; min-width: 0; }
    .mz-info strong { display: block; overflow: hidden; font-size: 15px; font-weight: 800; text-overflow: ellipsis; white-space: nowrap; }
    .mz-meta { margin: 3px 0 0; color: var(--mz-muted); font-size: 12px; line-height: 1.5; }
    .mz-tags { display: flex; flex-wrap: wrap; gap: 6px; margin-top: 8px; }
    .mz-tag { padding: 4px 10px; border-radius: 999px; background: #f4ecd6; color: var(--mz-deep); font-size: 11px; font-weight: 800; }
    .mz-tag.dark { background: var(--mz-ink); color: var(--mz-gold-light); }
    .mz-edit { display: grid; place-items: center; flex: none; width: 40px; height: 40px; border: 1px solid var(--mz-line); border-radius: 13px; background: #fff; color: var(--mz-deep); }
    .mz-row:hover .mz-edit { border-color: var(--mz-gold); background: #fffaf0; }

    .mz-empty { display: grid; justify-items: center; gap: 6px; padding: 36px 20px 40px; text-align: center; color: var(--mz-muted); font-size: 13px; line-height: 1.6; }
    .mz-empty-ico { display: grid; place-items: center; width: 64px; height: 64px; margin-bottom: 6px; border-radius: 22px; background: var(--mz-ink); color: var(--mz-gold-light); }
    .mz-empty-ico svg { width: 28px; height: 28px; }
    .mz-empty strong { color: var(--mz-ink); font: 700 22px var(--kf-serif, Georgia, serif); }
    .mz-empty .mz-cta { margin-top: 12px; }
    .mz-pager { padding: 0 18px 18px; }

    /* Tombol mengambang di HP */
    .mz-fab { position: fixed; z-index: 35; right: max(16px, env(safe-area-inset-right, 0px)); bottom: calc(env(safe-area-inset-bottom, 0px) + 96px); box-shadow: 0 16px 30px -10px rgba(11,10,8,.6), 0 0 0 1px rgba(11,10,8,.15); }

    .mz-page :focus-visible { outline: 2px solid var(--mz-gold); outline-offset: 2px; }

    @media (min-width: 640px) {
        .mz-stat { padding: 22px 18px; }
        .mz-stat strong { font-size: 34px; }
        .mz-stat span { font-size: 12px; }
        .mz-list { padding: 0 18px 18px; }
        .mz-head, .mz-search { padding-left: 24px; padding-right: 24px; }
        .mz-found { margin-left: 24px; margin-right: 24px; }
    }
    @media (min-width: 1024px) {
        .mz-intro .mz-cta { display: inline-flex; }
        .mz-fab { display: none; }
    }
    @media (max-width: 360px) {
        .mz-stat strong { font-size: 22px; }
        .mz-stat span { font-size: 9.5px; }
    }
    @media (prefers-reduced-motion: reduce) { .mz-page * { transition: none !important; } }
</style>

<div class="mz-page" id="measurement-page">
    <div class="mz-intro">
        <div>
            <p class="mz-crumb">Tailoring / Measurement</p>
            <p class="mz-lead">Simpan ukuran pelanggan dan riwayat pengukuran untuk pesanan berikutnya.</p>
        </div>
        <a href="{{ route('tailoring.measurements.create') }}" class="mz-cta">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><path d="M12 5v14M5 12h14" /></svg>
            Catat Ukuran
        </a>
    </div>

    @if (session('success'))
        <div class="mz-alert" role="status">{{ session('success') }}</div>
    @endif

    <div class="mz-stats">
        <div class="mz-stat">
            <strong>{{ number_format($summary['total'], 0, ',', '.') }}</strong>
            <span>Catatan Ukuran</span>
        </div>
        <div class="mz-stat">
            <strong>{{ number_format($summary['customers'], 0, ',', '.') }}</strong>
            <span>Pelanggan Terukur</span>
        </div>
        <div class="mz-stat">
            <strong>{{ $summary['latest'] ? \Carbon\Carbon::parse($summary['latest'])->format('d/m/y') : '—' }}</strong>
            <span>Pengukuran Terakhir</span>
        </div>
    </div>

    <section class="mz-card">
        <div class="mz-head">
            <h3>Riwayat Pengukuran</h3>
            <span class="mz-count">{{ $measurements->total() }} catatan</span>
        </div>

        <form method="GET" action="{{ route('tailoring.measurements.index') }}" class="mz-search" role="search">
            <div class="mz-search-field">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M11 18a7 7 0 100-14 7 7 0 000 14zM21 21l-4.300-4.300" /></svg>
                <input type="search" name="q" value="{{ $search }}" placeholder="Cari nama pelanggan atau jenis ukuran" aria-label="Cari riwayat ukuran" enterkeyhint="search" autocomplete="off">
                @if ($search)
                    <a href="{{ route('tailoring.measurements.index') }}" class="mz-clear" aria-label="Hapus pencarian">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18" /></svg>
                    </a>
                @endif
            </div>
            <button type="submit">Cari</button>
        </form>

        @if ($search)
            <p class="mz-found">Hasil untuk <b>{{ $search }}</b> <a href="{{ route('tailoring.measurements.index') }}">Reset</a></p>
        @endif

        <div class="mz-list">
            @forelse ($measurements as $item)
                <a href="{{ route('tailoring.measurements.edit', $item->id) }}" class="mz-row" aria-label="Edit ukuran {{ $item->customer_name }}">
                    <span class="mz-avatar">{{ mb_strtoupper(mb_substr($item->customer_name, 0, 1)) }}</span>
                    <div class="mz-info">
                        <strong>{{ $item->customer_name }}</strong>
                        <p class="mz-meta">{{ $item->customer_phone ?: 'Nomor HP belum tersedia' }} · {{ \Carbon\Carbon::parse($item->measured_at)->format('d M Y') }}</p>
                        <div class="mz-tags">
                            <span class="mz-tag dark">{{ $typeLabels[$item->measurement_type] ?? 'Ukuran' }}</span>
                            @if ($item->size_label || $item->size_label_custom)
                                <span class="mz-tag">{{ $item->size_label_custom ?: $item->size_label }}</span>
                            @endif
                        </div>
                    </div>
                    <span class="mz-edit" aria-hidden="true">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 6l6 6-6 6" /></svg>
                    </span>
                </a>
            @empty
                <div class="mz-empty">
                    <span class="mz-empty-ico"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 17L17 3l4 4L7 21zM8 12l2 2M11 9l2 2M14 6l2 2" /></svg></span>
                    @if ($search)
                        <strong>Tidak ada hasil</strong>
                        Tidak ada ukuran yang cocok dengan "{{ $search }}". Coba nama lain atau hapus pencarian.
                        <a href="{{ route('tailoring.measurements.index') }}" class="mz-cta">Tampilkan semua</a>
                    @else
                        <strong>Belum ada data ukuran</strong>
                        Catat pengukuran pelanggan untuk mulai membangun riwayat ukuran.
                        <a href="{{ route('tailoring.measurements.create') }}" class="mz-cta">Catat Ukuran Pertama</a>
                    @endif
                </div>
            @endforelse
        </div>

        @if ($measurements->hasPages())
            <div class="mz-pager">{{ $measurements->appends(['q' => $search])->links() }}</div>
        @endif
    </section>

    <a href="{{ route('tailoring.measurements.create') }}" class="mz-cta mz-fab" aria-label="Catat ukuran baru">
        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><path d="M12 5v14M5 12h14" /></svg>
        Catat Ukuran
    </a>
</div>
<script>
    (function ()
    {
        const root = document.querySelector('#measurement-page');
        const formSelector = '.mz-search';
        const resultSelector = '.mz-card';
        const inputSelector = '.mz-search input[name=q]';
        let timer = null;
        let controller = null;

        if (!root)
        {
            return;
        }

        function buildUrl(form)
        {
            const params = new URLSearchParams(new FormData(form));
            const query = params.toString();

            return form.action + (query ? '?' + query : '');
        }

        function load(url, focusSearch)
        {
            if (controller)
            {
                controller.abort();
            }

            const current = controller = new AbortController();
            const result = root.querySelector(resultSelector);

            if (!result)
            {
                return;
            }

            result.setAttribute('aria-busy', 'true');

            fetch(url, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'text/html'
                },
                credentials: 'same-origin',
                signal: current.signal
            })
                .then(function (response)
                {
                    if (!response.ok)
                    {
                        throw new Error('HTTP ' + response.status);
                    }

                    return response.text();
                })
                .then(function (html)
                {
                    const documentResult = new DOMParser().parseFromString(html, 'text/html');
                    const nextResult = documentResult.querySelector(resultSelector);

                    if (!nextResult)
                    {
                        throw new Error('Bagian hasil pencarian tidak ditemukan.');
                    }

                    result.innerHTML = nextResult.innerHTML;
                    history.replaceState(null, '', url);

                    if (focusSearch)
                    {
                        const input = root.querySelector(inputSelector);

                        if (input)
                        {
                            input.focus();
                            input.setSelectionRange(input.value.length, input.value.length);
                        }
                    }
                })
                .catch(function (error)
                {
                    if (error.name === 'AbortError')
                    {
                        return;
                    }

                    let message = result.querySelector('[data-search-error]');

                    if (!message)
                    {
                        message = document.createElement('p');
                        message.setAttribute('data-search-error', '');
                        message.setAttribute('role', 'alert');
                        message.className = 'text-sm text-red-700 px-4 py-3';
                        result.prepend(message);
                    }

                    message.textContent = 'Pencarian gagal dimuat. Periksa koneksi lalu coba lagi.';
                })
                .finally(function ()
                {
                    if (controller === current)
                    {
                        result.removeAttribute('aria-busy');
                    }
                });
        }

        root.addEventListener('submit', function (event)
        {
            const form = event.target.closest(formSelector);

            if (!form)
            {
                return;
            }

            event.preventDefault();
            load(buildUrl(form), true);
        });

        root.addEventListener('input', function (event)
        {
            if (!event.target.matches(inputSelector))
            {
                return;
            }

            const form = event.target.closest(formSelector);

            if (!form)
            {
                return;
            }

            clearTimeout(timer);
            timer = setTimeout(function ()
            {
                load(buildUrl(form), true);
            }, 300);
        });

        root.addEventListener('click', function (event)
        {
            const link = event.target.closest(resultSelector + ' .pagination a[href], ' + resultSelector + ' nav a[href]');

            if (!link)
            {
                return;
            }

            event.preventDefault();
            load(link.href, false);
        });

        root.addEventListener('click', function (event)
        {
            const clearLink = event.target.closest(resultSelector + ' a.mz-clear, ' + resultSelector + ' a[href$="measurements"]');

            if (!clearLink)
            {
                return;
            }

            if (clearLink.closest(resultSelector))
            {
                event.preventDefault();
                load(clearLink.href, true);
            }
        });
    })();
</script>
@endsection
@endsection
