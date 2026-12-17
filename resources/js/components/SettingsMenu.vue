<template>
<div class="kf-settings">
    <section class="kf-settings-intro">
        <div>
            <p class="kf-settings-eyebrow">KAFFAH STORE</p>
            <h2>Pengaturan Toko</h2>
            <p>Kelola data pendukung operasional toko dalam satu tempat.</p>
        </div>
        <img :src="logoUrl" alt="Kaffah Hijab">
    </section>

    <div class="kf-settings-heading">
        <div>
            <p>PREFERENSI TOKO</p>
            <h3>Menu Pengaturan</h3>
        </div>
        <span>02 MENU</span>
    </div>

    <div class="kf-settings-grid">
        <a :href="routes.banks" class="kf-settings-card">
            <div class="kf-settings-card-top">
                <span class="kf-settings-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M3 9h18L12 3 3 9zM5 10v8m4-8v8m6-8v8m4-8v8M3 20h18M2 22h20" />
                    </svg>
                </span>
                <span class="kf-settings-number">01</span>
            </div>
            <div class="kf-settings-copy">
                <span>PAYMENT</span>
                <h4>Rekening Bank</h4>
                <p>Kelola rekening tujuan transfer yang ditampilkan pada invoice.</p>
            </div>
            <div class="kf-settings-bottom">
                <span>Kelola Rekening</span>
                <b>↗</b>
            </div>
        </a>

        <a :href="routes.expeditions" class="kf-settings-card">
            <div class="kf-settings-card-top">
                <span class="kf-settings-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M3 6h11v11H3zM14 10h4l3 3v4h-7M7 20a2 2 0 100-4 2 2 0 000 4zm10 0a2 2 0 100-4 2 2 0 000 4z" />
                    </svg>
                </span>
                <span class="kf-settings-number">02</span>
            </div>
            <div class="kf-settings-copy">
                <span>DELIVERY</span>
                <h4>Ekspedisi</h4>
                <p>Atur daftar jasa pengiriman yang tersedia untuk order PO jahit.</p>
            </div>
            <div class="kf-settings-bottom">
                <span>Kelola Ekspedisi</span>
                <b>↗</b>
            </div>
        </a>
    </div>

    <p class="kf-settings-footnote"><span></span>Pengaturan yang tertata, operasional yang lebih mudah.</p>
</div>
</template>

<script>
export default {
    name: 'SettingsMenu',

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
