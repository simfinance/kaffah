<template>
<div class="kf-order">
    <section class="kf-order-intro">
        <div>
            <p class="kf-order-eyebrow">KAFFAH STORE</p>
            <h2>Pusat Order</h2>
            <p>Kelola pesanan buku, PO jahit, dan invoice dalam satu ruang kerja.</p>
        </div>
        <div class="kf-order-seal">
            <img :src="logoUrl" alt="Kaffah Hijab">
        </div>
    </section>

    <div class="kf-order-section-heading">
        <div>
            <p class="kf-order-overline">WORKSPACE</p>
            <h3>Menu Order</h3>
        </div>
        <span class="kf-order-count">04 MENU</span>
    </div>

    <div class="kf-order-grid">
        <a :href="routes.books" class="kf-order-card kf-order-card--active">
            <div class="kf-order-card-top">
                <span class="kf-order-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 5.5A2.5 2.5 0 016.5 3H20v16H6.5A2.5 2.5 0 014 16.5v-11zM4 16.5A2.5 2.5 0 016.5 14H20M8 7h8M8 10h6" />
                    </svg>
                </span>
                <span class="kf-order-number">01</span>
            </div>
            <div class="kf-order-card-copy">
                <span class="kf-order-label">BOOK ORDER</span>
                <h4>Order Buku</h4>
                <p>Pilih buku dari katalog, tentukan jumlah, lalu checkout pesanan.</p>
            </div>
            <div class="kf-order-card-bottom">
                <span class="kf-order-status">Mulai Order Buku</span>
                <span class="kf-order-arrow" aria-hidden="true">↗</span>
            </div>
        </a>

        <a :href="routes.tailoring" class="kf-order-card kf-order-card--active">
            <div class="kf-order-card-top">
                <span class="kf-order-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 4l6 4 6-4 3 5-4 2v9H7v-9L3 9l3-5zm3 16v-5h6v5M9 9l3 2 3-2" />
                    </svg>
                </span>
                <span class="kf-order-number">02</span>
            </div>
            <div class="kf-order-card-copy">
                <span class="kf-order-label">TAILORING ORDER</span>
                <h4>Order PO Jahit</h4>
                <p>Lanjutkan input pesanan jahit melalui form PO Jahit yang sudah tersedia.</p>
            </div>
            <div class="kf-order-card-bottom">
                <span class="kf-order-status">Buka Form PO Jahit</span>
                <span class="kf-order-arrow" aria-hidden="true">↗</span>
            </div>
        </a>

        <a :href="routes.customers" class="kf-order-card kf-order-card--active">
            <div class="kf-order-card-top">
                <span class="kf-order-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 20v-1.5a4.5 4.5 0 00-4.5-4.5h-3A4.5 4.5 0 004 18.5V20m6-10a4 4 0 100-8 4 4 0 000 8zm8-5v6m-3-3h6" />
                    </svg>
                </span>
                <span class="kf-order-number">03</span>
            </div>
            <div class="kf-order-card-copy">
                <span class="kf-order-label">CUSTOMER DATABASE</span>
                <h4>Customer</h4>
                <p>Kelola data pelanggan yang digunakan bersama oleh order buku dan PO jahit.</p>
            </div>
            <div class="kf-order-card-bottom">
                <span class="kf-order-status">Kelola Customer</span>
                <span class="kf-order-arrow" aria-hidden="true">↗</span>
            </div>
        </a>

        <a :href="routes.invoices" class="kf-order-card kf-order-card--active">
            <div class="kf-order-card-top">
                <span class="kf-order-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 3h8l4 4v14H5V3h2zm8 0v5h5M8 12h8M8 16h8" />
                    </svg>
                </span>
                <span class="kf-order-number">04</span>
            </div>
            <div class="kf-order-card-copy">
                <span class="kf-order-label">INVOICE CENTER</span>
                <h4>Invoice</h4>
                <p>Lihat kembali transaksi buku dan unduh invoice untuk pelanggan.</p>
            </div>
            <div class="kf-order-card-bottom">
                <span class="kf-order-status">Lihat Invoice</span>
                <span class="kf-order-arrow" aria-hidden="true">↗</span>
            </div>
        </a>
    </div>

    <p class="kf-order-footnote">
        <span></span>
        Satu pusat untuk seluruh pesanan Kaffah Store.
    </p>
</div>
</template>

<script>
export default {
    name: 'OrderMenu',

    props: {
        routes: {
            type: Object,
            required: true
        },
        logoUrl: {
            type: String,
            required: true
        }
    }
};
</script>

<style>
    .kf-order {
        color: #242018;
    }

    .kf-order-intro {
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

    .kf-order-intro::after {
        position: absolute;
        right: 100px;
        bottom: -115px;
        width: 260px;
        height: 260px;
        border: 1px solid rgba(247, 226, 160, .12);
        border-radius: 50%;
        content: "";
    }

    .kf-order-eyebrow,
    .kf-order-overline {
        margin: 0;
        color: #d9ad45;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .28em;
    }

    .kf-order-intro h2 {
        margin: 10px 0 7px;
        color: #f7f3ea;
        font-family: var(--kf-serif);
        font-size: clamp(30px, 5vw, 42px);
        font-weight: 700;
        line-height: 1.05;
    }

    .kf-order-intro p:last-child {
        max-width: 440px;
        margin: 0;
        color: #c4bcaa;
        font-size: 13px;
        line-height: 1.8;
    }

    .kf-order-seal {
        position: relative;
        z-index: 1;
        display: block;
        flex: none;
        width: 220px;
        max-width: 34%;
        margin-left: 24px;
    }

    .kf-order-seal img {
        display: block;
        width: 100%;
        height: auto;
        object-fit: contain;
    }

    .kf-order-section-heading {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        margin: 34px 2px 17px;
    }

    .kf-order-section-heading h3 {
        margin: 5px 0 0;
        color: #29251d;
        font-family: var(--kf-serif);
        font-size: 28px;
        font-weight: 700;
    }

    .kf-order-count {
        padding: 7px 11px;
        border: 1px solid rgba(138, 100, 20, .2);
        border-radius: 20px;
        color: #80611f;
        font-size: 9px;
        font-weight: 800;
        letter-spacing: .12em;
    }

    .kf-order-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px;
    }

    .kf-order-card {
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

    .kf-order-card::after {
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

    .kf-order-card-top,
    .kf-order-card-bottom {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .kf-order-icon {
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

    .kf-order-icon svg {
        width: 25px;
        height: 25px;
    }

    .kf-order-number {
        color: #b7aa8d;
        font-family: var(--kf-serif);
        font-size: 21px;
        font-weight: 700;
    }

    .kf-order-card-copy {
        position: relative;
        z-index: 1;
        margin: 17px 0 16px;
    }

    .kf-order-label {
        color: #9a762b;
        font-size: 8px;
        font-weight: 800;
        letter-spacing: .2em;
    }

    .kf-order-card h4 {
        margin: 6px 0 5px;
        color: #29251d;
        font-family: var(--kf-serif);
        font-size: 23px;
        font-weight: 700;
        line-height: 1.1;
    }

    .kf-order-card-copy p {
        margin: 0;
        color: #817b6e;
        font-size: 11px;
        line-height: 1.65;
    }

    .kf-order-status {
        color: #8a6414;
        font-size: 9px;
        font-weight: 700;
        letter-spacing: .04em;
    }

    .kf-order-arrow {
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

    .kf-order-card--active {
        border-color: rgba(181, 139, 48, .5);
        background:
            radial-gradient(circle at 100% 0%, rgba(217, 173, 69, .2), transparent 40%),
            linear-gradient(145deg, #f8f0d9 0%, #eee2c2 100%);
    }

    .kf-order-card--active .kf-order-icon {
        background: linear-gradient(145deg, #d9ad45, #98701e);
        color: #211b10;
    }

    .kf-order-card--active:hover {
        transform: translateY(-4px);
        border-color: #c79a35;
        box-shadow: 0 16px 30px rgba(74, 55, 17, .13);
    }

    .kf-order-card--active:hover .kf-order-arrow {
        transform: translate(2px, -2px);
        background: #292319;
        color: #f7e2a0;
    }

    .kf-order-footnote {
        display: flex;
        align-items: center;
        gap: 9px;
        margin: 23px 2px 0;
        color: #99917f;
        font-size: 11px;
    }

    .kf-order-footnote span {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: #d9ad45;
        box-shadow: 0 0 0 4px rgba(217, 173, 69, .15);
    }

    @media (min-width: 900px) {
        .kf-order-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
    }

    @media (max-width: 560px) {
        .kf-order-intro {
            min-height: 160px;
            padding: 23px 20px;
        }

        .kf-order-seal {
            width: 104px;
            max-width: 28%;
            margin-left: 10px;
        }

        .kf-order-grid {
            gap: 10px;
        }

        .kf-order-card {
            min-height: 218px;
            padding: 14px;
        }

        .kf-order-card h4 {
            font-size: 20px;
        }
    }
</style>
