@extends('layouts.admin')

@section('title', 'Tailoring')
@section('page-heading', 'Tailoring')

@section('content')
<div class="kf-tailoring">
    <section class="kf-tailoring-intro">
        <div>
            <p class="kf-tailoring-eyebrow">KAFFAH ATELIER</p>
            <h2>Ruang Kerja Tailoring</h2>
            <p class="kf-tailoring-description">Kelola setiap detail layanan jahit dengan lebih rapi, personal, dan terarah.</p>
        </div>
        <div class="kf-tailoring-seal" aria-hidden="true">
            <span>THE</span>
            <strong lang="ar" dir="rtl">ك</strong>
            <span>ATELIER</span>
        </div>
    </section>

    <div class="kf-tailoring-section-heading">
        <div>
            <p class="kf-tailoring-overline">WORKSPACE</p>
            <h3>Menu Tailoring</h3>
        </div>
        <span class="kf-tailoring-count">05 MENU</span>
    </div>

    <div class="kf-tailoring-grid">
        <div class="kf-tailoring-card kf-tailoring-card--soon">
            <div class="kf-tailoring-card-top">
                <span class="kf-tailoring-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 19h5v-1.2a3.8 3.8 0 00-5.2-3.55M16 19H8m8 0v-1.2a4 4 0 00-8 0V19m8-10a4 4 0 11-8 0 4 4 0 018 0zm5 2.2a3 3 0 10-3-3" />
                    </svg>
                </span>
                <span class="kf-tailoring-number">01</span>
            </div>
            <div class="kf-tailoring-card-copy">
                <span class="kf-tailoring-label">CUSTOMER</span>
                <h4>Data Pelanggan</h4>
                <p>Kenali pelanggan dan simpan riwayat layanan jahit mereka.</p>
            </div>
            <div class="kf-tailoring-card-bottom">
                <span class="kf-tailoring-status">Segera hadir</span>
                <span class="kf-tailoring-arrow" aria-hidden="true">↗</span>
            </div>
        </div>

        <div class="kf-tailoring-card kf-tailoring-card--soon">
            <div class="kf-tailoring-card-top">
                <span class="kf-tailoring-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 7.5h16M7 4v3.5m10-3.5v3.5M6 7.5h12l1 12H5l1-12zm3 4h6m-6 3h6" />
                    </svg>
                </span>
                <span class="kf-tailoring-number">02</span>
            </div>
            <div class="kf-tailoring-card-copy">
                <span class="kf-tailoring-label">MEASUREMENT</span>
                <h4>Data Ukuran</h4>
                <p>Catat ukuran badan dan simpan riwayat pengukuran pelanggan.</p>
            </div>
            <div class="kf-tailoring-card-bottom">
                <span class="kf-tailoring-status">Segera hadir</span>
                <span class="kf-tailoring-arrow" aria-hidden="true">↗</span>
            </div>
        </div>

        <div class="kf-tailoring-card kf-tailoring-card--soon">
            <div class="kf-tailoring-card-top">
                <span class="kf-tailoring-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 4l6 4 6-4 3 5-4 2v9H7v-9L3 9l3-5zm3 16v-5h6v5M9 9l3 2 3-2" />
                    </svg>
                </span>
                <span class="kf-tailoring-number">03</span>
            </div>
            <div class="kf-tailoring-card-copy">
                <span class="kf-tailoring-label">TAILORING ORDER</span>
                <h4>PO Jahit</h4>
                <p>Kelola pesanan, spesifikasi jahitan, dan target penyelesaian.</p>
            </div>
            <div class="kf-tailoring-card-bottom">
                <span class="kf-tailoring-status">Segera hadir</span>
                <span class="kf-tailoring-arrow" aria-hidden="true">↗</span>
            </div>
        </div>

        <div class="kf-tailoring-card kf-tailoring-card--soon">
            <div class="kf-tailoring-card-top">
                <span class="kf-tailoring-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 18.5V5.5m0 13h16M7.5 15l3-3.5 2.8 2 4.7-6" />
                        <circle cx="18" cy="7.5" r="2" />
                    </svg>
                </span>
                <span class="kf-tailoring-number">04</span>
            </div>
            <div class="kf-tailoring-card-copy">
                <span class="kf-tailoring-label">PRODUCTION</span>
                <h4>Status Pengerjaan</h4>
                <p>Pantau progres setiap pesanan hingga selesai dan diserahkan.</p>
            </div>
            <div class="kf-tailoring-card-bottom">
                <span class="kf-tailoring-status">Segera hadir</span>
                <span class="kf-tailoring-arrow" aria-hidden="true">↗</span>
            </div>
        </div>

        <a href="{{ route('orders.index') }}" class="kf-tailoring-card kf-tailoring-card--order">
            <div class="kf-tailoring-card-top">
                <span class="kf-tailoring-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 3.5h8l4 4V20H5V3.5h2zm7 0v5h5M8 12h8m-8 3.5h8" />
                    </svg>
                </span>
                <span class="kf-tailoring-number">05</span>
            </div>
            <div class="kf-tailoring-card-copy">
                <span class="kf-tailoring-label">TRANSACTION</span>
                <h4>Integrasi Order</h4>
                <p>Lanjutkan ke pusat transaksi untuk pembayaran dan invoice.</p>
            </div>
            <div class="kf-tailoring-card-bottom">
                <span class="kf-tailoring-status kf-tailoring-status--ready">Buka Order</span>
                <span class="kf-tailoring-arrow" aria-hidden="true">↗</span>
            </div>
        </a>
    </div>

    <p class="kf-tailoring-footnote">
        <span></span>
        Setiap proses jahit, satu ruang kerja yang tertata.
    </p>
</div>

<style>
    .kf-tailoring {
        color: #242018;
    }

    .kf-tailoring-intro {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: space-between;
        min-height: 190px;
        overflow: hidden;
        padding: 30px 32px;
        border: 1px solid rgba(217, 173, 69, .32);
        border-radius: 24px;
        background:
            radial-gradient(circle at 88% 18%, rgba(217, 173, 69, .18), transparent 30%),
            linear-gradient(120deg, #17140f 0%, #242018 100%);
        box-shadow: 0 16px 36px rgba(28, 23, 14, .12);
    }

    .kf-tailoring-intro::after {
        position: absolute;
        right: 100px;
        bottom: -115px;
        width: 260px;
        height: 260px;
        border: 1px solid rgba(247, 226, 160, .12);
        border-radius: 50%;
        content: "";
    }

    .kf-tailoring-eyebrow,
    .kf-tailoring-overline {
        margin: 0;
        color: #d9ad45;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .28em;
    }

    .kf-tailoring-intro h2 {
        margin: 10px 0 7px;
        color: #f7f3ea;
        font-family: var(--kf-serif);
        font-size: clamp(30px, 5vw, 42px);
        font-weight: 700;
        line-height: 1.05;
    }

    .kf-tailoring-description {
        max-width: 440px;
        margin: 0;
        color: #c4bcaa;
        font-size: 13px;
        line-height: 1.8;
    }

    .kf-tailoring-seal {
        position: relative;
        z-index: 1;
        display: flex;
        flex: none;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        width: 104px;
        height: 104px;
        margin-left: 20px;
        border: 1px solid rgba(217, 173, 69, .65);
        border-radius: 50%;
        color: #e6c777;
        box-shadow: inset 0 0 0 5px rgba(217, 173, 69, .07);
    }

    .kf-tailoring-seal strong {
        font-family: 'Noto Naskh Arabic', serif;
        font-size: 54px;
        font-weight: 700;
        line-height: 1;
    }

    .kf-tailoring-seal span {
        font-size: 7px;
        font-weight: 800;
        letter-spacing: .25em;
    }

    .kf-tailoring-section-heading {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        margin: 34px 2px 17px;
    }

    .kf-tailoring-section-heading h3 {
        margin: 5px 0 0;
        color: #29251d;
        font-family: var(--kf-serif);
        font-size: 28px;
        font-weight: 700;
    }

    .kf-tailoring-count {
        padding: 7px 11px;
        border: 1px solid rgba(138, 100, 20, .2);
        border-radius: 20px;
        color: #80611f;
        font-size: 9px;
        font-weight: 800;
        letter-spacing: .12em;
    }

    .kf-tailoring-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px;
    }

    .kf-tailoring-card {
        position: relative;
        display: flex;
        min-width: 0;
        min-height: 224px;
        flex-direction: column;
        justify-content: space-between;
        overflow: hidden;
        padding: 18px;
        border: 1px solid #e9e1d1;
        border-radius: 20px;
        background: linear-gradient(145deg, #fffefa 0%, #f5f0e5 100%);
        box-shadow: 0 8px 22px rgba(45, 37, 22, .045);
        color: inherit;
        text-decoration: none;
        transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease;
    }

    .kf-tailoring-card::after {
        position: absolute;
        right: -35px;
        bottom: -48px;
        width: 112px;
        height: 112px;
        border: 1px solid rgba(181, 139, 48, .1);
        border-radius: 50%;
        content: "";
        pointer-events: none;
    }

    .kf-tailoring-card-top,
    .kf-tailoring-card-bottom {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .kf-tailoring-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 50px;
        height: 50px;
        border: 1px solid rgba(217, 173, 69, .38);
        border-radius: 16px;
        background: linear-gradient(145deg, #28231a, #15120d);
        color: #f1d27c;
        box-shadow: 0 7px 16px rgba(24, 20, 13, .13);
    }

    .kf-tailoring-icon svg {
        width: 25px;
        height: 25px;
    }

    .kf-tailoring-number {
        color: #b7aa8d;
        font-family: var(--kf-serif);
        font-size: 21px;
        font-weight: 700;
    }

    .kf-tailoring-card-copy {
        position: relative;
        z-index: 1;
        margin: 17px 0 16px;
    }

    .kf-tailoring-label {
        color: #9a762b;
        font-size: 8px;
        font-weight: 800;
        letter-spacing: .2em;
    }

    .kf-tailoring-card h4 {
        margin: 6px 0 5px;
        color: #29251d;
        font-family: var(--kf-serif);
        font-size: 23px;
        font-weight: 700;
        line-height: 1.1;
    }

    .kf-tailoring-card-copy p {
        margin: 0;
        color: #817b6e;
        font-size: 11px;
        line-height: 1.65;
    }

    .kf-tailoring-status {
        color: #9b8d70;
        font-size: 9px;
        font-weight: 700;
        letter-spacing: .04em;
    }

    .kf-tailoring-status--ready {
        color: #8a6414;
    }

    .kf-tailoring-arrow {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 27px;
        height: 27px;
        border: 1px solid rgba(138, 100, 20, .2);
        border-radius: 50%;
        color: #8a6414;
        font-size: 14px;
        transition: transform .25s ease, background .25s ease, color .25s ease;
    }

    .kf-tailoring-card--order {
        border-color: rgba(181, 139, 48, .5);
        background:
            radial-gradient(circle at 100% 0%, rgba(217, 173, 69, .2), transparent 40%),
            linear-gradient(145deg, #f8f0d9 0%, #eee2c2 100%);
    }

    .kf-tailoring-card--order .kf-tailoring-icon {
        background: linear-gradient(145deg, #d9ad45, #98701e);
        color: #211b10;
    }

    .kf-tailoring-card--order .kf-tailoring-number {
        color: #9a762b;
    }

    .kf-tailoring-card--soon {
        cursor: default;
    }

    .kf-tailoring-card--order:hover {
        transform: translateY(-4px);
        border-color: #c79a35;
        box-shadow: 0 16px 30px rgba(74, 55, 17, .13);
    }

    .kf-tailoring-card--order:hover .kf-tailoring-arrow {
        transform: translate(2px, -2px);
        background: #292319;
        color: #f7e2a0;
    }

    .kf-tailoring-footnote {
        display: flex;
        align-items: center;
        gap: 9px;
        margin: 23px 2px 0;
        color: #99917f;
        font-family: var(--kf-serif);
        font-size: 16px;
        font-style: italic;
    }

    .kf-tailoring-footnote span {
        width: 20px;
        height: 1px;
        background: #c69a3b;
    }

    @media (min-width: 640px) {
        .kf-tailoring-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }

        .kf-tailoring-card {
            min-height: 238px;
            padding: 22px;
        }
    }

    @media (min-width: 1200px) {
        .kf-tailoring-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
    }

    @media (max-width: 420px) {
        .kf-tailoring-intro {
            min-height: 170px;
            padding: 24px 20px;
        }

        .kf-tailoring-seal {
            width: 72px;
            height: 72px;
            margin-left: 10px;
        }

        .kf-tailoring-seal strong {
            font-size: 42px;
        }

        .kf-tailoring-seal span {
            font-size: 6px;
        }

        .kf-tailoring-card {
            min-height: 216px;
            padding: 14px;
        }

        .kf-tailoring-card h4 {
            font-size: 20px;
        }

        .kf-tailoring-card-copy p {
            font-size: 10px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .kf-tailoring-card,
        .kf-tailoring-arrow {
            transition: none;
        }
    }
</style>
@endsection
