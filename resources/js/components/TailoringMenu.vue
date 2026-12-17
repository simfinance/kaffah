<template>
<div class="kf-tailoring">
    <section class="kf-tailoring-intro">
        <div>
            <p class="kf-tailoring-eyebrow">KAFFAH ATELIER</p>
            <h2>Ruang Kerja Tailoring</h2>
            <p class="kf-tailoring-description">Kelola setiap detail layanan jahit dengan lebih rapi, personal, dan terarah.</p>
        </div>
        <div class="kf-tailoring-seal">
            <img :src="logoUrl" alt="Kaffah Hijab">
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
        <a :href="routes.po" class="kf-tailoring-card kf-tailoring-card--order">
            <div class="kf-tailoring-card-top">
                <span class="kf-tailoring-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 4l6 4 6-4 3 5-4 2v9H7v-9L3 9l3-5zm3 16v-5h6v5M9 9l3 2 3-2" />
                    </svg>
                </span>
                <span class="kf-tailoring-number">01</span>
            </div>
            <div class="kf-tailoring-card-copy">
                <span class="kf-tailoring-label">TAILORING ORDER</span>
                <h4>PO Jahit</h4>
                <p>Kelola pesanan, spesifikasi jahitan, dan target penyelesaian.</p>
            </div>
            <div class="kf-tailoring-card-bottom">
                <span class="kf-tailoring-status kf-tailoring-status--ready">Buat PO Jahit</span>
                <span class="kf-tailoring-arrow" aria-hidden="true">↗</span>
            </div>
        </a>

        <a :href="routes.customers" class="kf-tailoring-card kf-tailoring-card--order">
            <div class="kf-tailoring-card-top">
                <span class="kf-tailoring-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 19h5v-1.2a3.8 3.8 0 00-5.2-3.55M16 19H8m8 0v-1.2a4 4 0 00-8 0V19m8-10a4 4 0 11-8 0 4 4 0 018 0zm5 2.2a3 3 0 10-3-3" />
                    </svg>
                </span>
                <span class="kf-tailoring-number">02</span>
            </div>
            <div class="kf-tailoring-card-copy">
                <span class="kf-tailoring-label">CUSTOMER</span>
                <h4>Data Pelanggan</h4>
                <p>Kelola identitas, nomor HP, alamat, dan jumlah PO setiap pelanggan.</p>
            </div>
            <div class="kf-tailoring-card-bottom">
                <span class="kf-tailoring-status kf-tailoring-status--ready">Kelola Pelanggan</span>
                <span class="kf-tailoring-arrow" aria-hidden="true">↗</span>
            </div>
        </a>

        <a :href="routes.measurements" class="kf-tailoring-card kf-tailoring-card--order">
            <div class="kf-tailoring-card-top">
                <span class="kf-tailoring-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 7.5h16M7 4v3.5m10-3.5v3.5M6 7.5h12l1 12H5l1-12zm3 4h6m-6 3h6" />
                    </svg>
                </span>
                <span class="kf-tailoring-number">03</span>
            </div>
            <div class="kf-tailoring-card-copy">
                <span class="kf-tailoring-label">MEASUREMENT</span>
                <h4>Data Ukuran</h4>
                <p>Catat ukuran badan dan simpan riwayat pengukuran pelanggan.</p>
            </div>
            <div class="kf-tailoring-card-bottom">
                <span class="kf-tailoring-status kf-tailoring-status--ready">Kelola Ukuran</span>
                <span class="kf-tailoring-arrow" aria-hidden="true">↗</span>
            </div>
        </a>

        <a :href="routes.production" class="kf-tailoring-card kf-tailoring-card--order">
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
                <span class="kf-tailoring-status kf-tailoring-status--ready">Pantau Pengerjaan</span>
                <span class="kf-tailoring-arrow" aria-hidden="true">↗</span>
            </div>
        </a>
    </div>

    <p class="kf-tailoring-footnote">
        <span></span>
        Setiap proses jahit, satu ruang kerja yang tertata.
    </p>
</div>
</template>

<script>
export default {
    name: 'TailoringMenu',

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
