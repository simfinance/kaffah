@extends('layouts.admin')

@section('title', 'Data Pelanggan')
@section('page-heading', 'Data Pelanggan')

@section('content')
<style>
    .customer-page {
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

    .customer-page *,
    .customer-page *::before,
    .customer-page *::after {
        box-sizing: border-box;
    }

    .customer-intro {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 18px;
    }

    .customer-crumb {
        margin: 0;
        color: var(--po-deep);
        font-size: 11px;
        font-weight: 800;
        letter-spacing: .18em;
        text-transform: uppercase;
    }

    .customer-intro p:last-child {
        margin: 6px 0 0;
        color: var(--po-muted);
        font-size: 14px;
        line-height: 1.5;
    }

    .customer-action {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 46px;
        padding: 0 16px;
        border: 0;
        border-radius: 15px;
        background: var(--kf-gold-metal);
        color: #17140e;
        font-size: 13px;
        font-weight: 800;
        text-decoration: none;
        white-space: nowrap;
        box-shadow: 0 8px 20px -8px rgba(217, 173, 69, .7);
    }

    .customer-action svg {
        width: 18px;
        height: 18px;
    }

    .customer-alert {
        margin-bottom: 16px;
        padding: 14px 16px;
        border-radius: 16px;
        font-size: 13px;
        line-height: 1.5;
    }

    .customer-alert.ok {
        border: 1px solid #bfe0c1;
        background: #eef8ee;
        color: #1f5a27;
        font-weight: 700;
    }

    .customer-alert.bad {
        border: 1px solid #f0c3bd;
        background: #fdf0ee;
        color: #8e2a20;
    }

    .customer-stats {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 9px;
        margin-bottom: 16px;
    }

    .customer-stat {
        min-width: 0;
        padding: 14px 12px;
        border: 1px solid var(--po-line);
        border-radius: 18px;
        background: #fff;
        box-shadow: 0 12px 24px -24px rgba(23, 20, 14, .55);
    }

    .customer-stat strong {
        display: block;
        color: var(--po-ink);
        font: 700 26px/1.1 var(--kf-serif, Georgia, serif);
        font-variant-numeric: tabular-nums;
    }

    .customer-stat span {
        display: block;
        margin-top: 5px;
        color: var(--po-muted);
        font-size: 10px;
        font-weight: 700;
        line-height: 1.35;
    }

    .customer-card {
        margin-bottom: 16px;
        overflow: hidden;
        border: 1px solid var(--po-line);
        border-radius: 24px;
        background: #fff;
        box-shadow: 0 16px 32px -26px rgba(23, 20, 14, .55);
    }

    .customer-card-head {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 18px 18px 14px;
    }

    .customer-badge {
        display: grid;
        place-items: center;
        flex: none;
        width: 42px;
        height: 42px;
        border-radius: 14px;
        background: var(--po-ink);
        color: var(--po-gold-light);
    }

    .customer-badge svg {
        width: 21px;
        height: 21px;
    }

    .customer-card-head h3 {
        margin: 0;
        color: var(--po-ink);
        font: 700 23px/1.15 var(--kf-serif, Georgia, serif);
    }

    .customer-card-head p {
        margin: 3px 0 0;
        color: var(--po-muted);
        font-size: 12px;
    }

    .customer-search {
        display: flex;
        gap: 8px;
        padding: 0 18px 18px;
    }

    .customer-input {
        display: block;
        width: 100%;
        min-height: 50px;
        padding: 0 14px;
        border: 1.5px solid var(--po-line);
        border-radius: 15px;
        outline: none;
        background: var(--po-soft);
        color: var(--po-ink);
        font: 500 15px var(--kf-sans, system-ui, sans-serif);
        transition: border-color .2s, box-shadow .2s, background .2s;
    }

    .customer-input:focus {
        border-color: var(--po-gold);
        background: #fff;
        box-shadow: 0 0 0 4px rgba(217, 173, 69, .22);
    }

    .customer-search button {
        flex: none;
        min-width: 52px;
        min-height: 50px;
        border: 0;
        border-radius: 15px;
        background: var(--po-ink);
        color: var(--po-gold-light);
        font-size: 13px;
        font-weight: 800;
    }

    .customer-list {
        display: grid;
        gap: 10px;
        padding: 0 14px 14px;
    }

    .customer-row {
        display: flex;
        align-items: center;
        gap: 12px;
        min-width: 0;
        padding: 13px;
        border: 1px solid #eee7d8;
        border-radius: 18px;
        background: #fffdf8;
    }

    .customer-avatar {
        display: grid;
        place-items: center;
        flex: none;
        width: 44px;
        height: 44px;
        border-radius: 15px;
        background: var(--kf-gold-metal);
        color: #17140e;
        font-size: 16px;
        font-weight: 800;
    }

    .customer-info {
        flex: 1;
        min-width: 0;
    }

    .customer-info strong {
        display: block;
        overflow: hidden;
        color: var(--po-ink);
        font-size: 14px;
        font-weight: 800;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .customer-info span {
        display: block;
        overflow: hidden;
        margin-top: 3px;
        color: var(--po-muted);
        font-size: 11px;
        line-height: 1.45;
        text-overflow: ellipsis;
    }

    .customer-meta {
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        gap: 5px;
        flex: none;
    }

    .customer-count {
        padding: 4px 8px;
        border-radius: 999px;
        background: #f4ecd6;
        color: var(--po-deep);
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
    }

    .customer-edit {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 34px;
        padding: 0 10px;
        border: 1px solid var(--po-line);
        border-radius: 11px;
        background: #fff;
        color: var(--po-deep);
        font-size: 11px;
        font-weight: 800;
        text-decoration: none;
    }

    .customer-empty {
        padding: 34px 18px;
        text-align: center;
        color: var(--po-muted);
        font-size: 13px;
        line-height: 1.6;
    }

    .customer-pagination {
        padding: 0 18px 18px;
    }

    .customer-page :focus-visible {
        outline: 2px solid var(--po-gold);
        outline-offset: 2px;
    }

    @media (min-width: 640px) {
        .customer-stats {
            gap: 14px;
        }

        .customer-stat {
            padding: 18px;
        }

        .customer-list {
            padding: 0 18px 18px;
        }

        .customer-row {
            padding: 15px 17px;
        }
    }

    @media (max-width: 390px) {
        .customer-intro {
            flex-direction: column;
        }

        .customer-action {
            width: 100%;
        }

        .customer-stats {
            gap: 6px;
        }

        .customer-stat {
            padding: 12px 9px;
        }

        .customer-stat strong {
            font-size: 22px;
        }

        .customer-stat span {
            font-size: 9px;
        }

        .customer-row {
            align-items: flex-start;
            flex-wrap: wrap;
        }

        .customer-meta {
            width: 100%;
            flex-direction: row;
            justify-content: flex-end;
        }
    }
</style>

<div class="customer-page" id="customer-page">
    <div class="customer-intro">
        <div>
            <p class="customer-crumb">Tailoring / Customer</p>
            <p>Kelola identitas dan kontak pelanggan layanan jahit Kaffah.</p>
        </div>
        <a href="{{ route('tailoring.customers.create') }}" class="customer-action">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m-7-7h14" />
            </svg>
            Tambah Pelanggan
        </a>
    </div>

    @if (session('success'))
        <div class="customer-alert ok" role="status">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="customer-alert bad" role="alert">
            <strong>Periksa kembali data pelanggan.</strong>
            <ul class="mt-2 pl-5 list-disc">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="customer-stats">
        <div class="customer-stat">
            <strong>{{ number_format($summary['total'], 0, ',', '.') }}</strong>
            <span>Total Pelanggan</span>
        </div>
        <div class="customer-stat">
            <strong>{{ number_format($summary['with_phone'], 0, ',', '.') }}</strong>
            <span>Memiliki Nomor HP</span>
        </div>
        <div class="customer-stat">
            <strong>{{ number_format($summary['with_orders'], 0, ',', '.') }}</strong>
            <span>Pernah Order Jahit</span>
        </div>
    </div>

    <section class="customer-card">
        <div class="customer-card-head">
            <span class="customer-badge">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                    <circle cx="10.8" cy="10.8" r="6.8" />
                    <path stroke-linecap="round" d="M16 16l5 5" />
                </svg>
            </span>
            <div>
                <h3>Daftar Pelanggan</h3>
                <p>{{ $customers->total() }} pelanggan ditemukan</p>
            </div>
        </div>

        <form method="GET" action="{{ route('tailoring.customers.index') }}" class="customer-search">
            <input
                type="search"
                name="q"
                value="{{ $search }}"
                class="customer-input"
                placeholder="Cari nama, nomor HP, atau alamat..."
                aria-label="Cari pelanggan"
            >
            <button type="submit">Cari</button>
        </form>

        <div class="customer-list">
            @forelse ($customers as $customer)
                <article class="customer-row">
                    <span class="customer-avatar">{{ mb_strtoupper(mb_substr($customer->name, 0, 1)) }}</span>
                    <div class="customer-info">
                        <strong>{{ $customer->name }}</strong>
                        <span>{{ $customer->phone ?: 'Nomor HP belum tersedia' }}</span>
                        <span>{{ $customer->address ?: 'Alamat belum tersedia' }}</span>
                        @if ($customer->last_order_date)
                            <span>Order terakhir: {{ \Carbon\Carbon::parse($customer->last_order_date)->format('d/m/Y') }}</span>
                        @endif
                    </div>
                    <div class="customer-meta">
                        <span class="customer-count">{{ $customer->orders_count }} PO Jahit</span>
                        <a href="{{ route('tailoring.customers.edit', $customer->id) }}" class="customer-edit">Edit Data</a>
                    </div>
                </article>
            @empty
                <div class="customer-empty">
                    <strong class="block mb-1 text-gray-800">Pelanggan belum ditemukan</strong>
                    Coba ubah kata kunci pencarian atau tambahkan pelanggan baru.
                </div>
            @endforelse
        </div>

        @if ($customers->hasPages())
            <div class="customer-pagination">
                {{ $customers->links() }}
            </div>
        @endif
    </section>
</div>
<script>
    (function ()
    {
        const root = document.querySelector('#customer-page');
        const formSelector = '.customer-search';
        const resultSelector = '.customer-card';
        const inputSelector = '.customer-search input[name=q]';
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
