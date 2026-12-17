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
