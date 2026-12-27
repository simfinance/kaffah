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

<style>
    .kf-settings {
        color: #242018;
    }

    .kf-settings-intro {
        display: flex;
        align-items: center;
        justify-content: space-between;
        min-height: 170px;
        gap: 18px;
        overflow: hidden;
        padding: 28px 30px;
        border: 1px solid rgba(217, 173, 69, .32);
        border-radius: 24px;
        background: radial-gradient(circle at 88% 18%, rgba(217, 173, 69, .18), transparent 30%), linear-gradient(120deg, #17140f, #242018);
        color: #f7f3ea;
    }

    .kf-settings-eyebrow {
        margin: 0;
        color: #d9ad45;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .25em;
    }

    .kf-settings-intro h2 {
        margin: 9px 0 6px;
        font-family: var(--kf-serif);
        font-size: clamp(30px, 5vw, 40px);
        font-weight: 700;
    }

    .kf-settings-intro p:last-child {
        margin: 0;
        color: #c4bcaa;
        font-size: 13px;
        line-height: 1.7;
    }

    .kf-settings-intro img {
        width: 150px;
        max-width: 30%;
        height: auto;
        object-fit: contain;
    }

    .kf-settings-heading {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        margin: 32px 2px 16px;
    }

    .kf-settings-heading p {
        margin: 0;
        color: #9a762b;
        font-size: 9px;
        font-weight: 800;
        letter-spacing: .2em;
    }

    .kf-settings-heading h3 {
        margin: 5px 0 0;
        font-family: var(--kf-serif);
        font-size: 27px;
        font-weight: 700;
    }

    .kf-settings-heading > span {
        padding: 7px 11px;
        border: 1px solid rgba(138, 100, 20, .2);
        border-radius: 20px;
        color: #80611f;
        font-size: 9px;
        font-weight: 800;
        letter-spacing: .1em;
    }

    .kf-settings-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
    }

    .kf-settings-card {
        display: flex;
        min-width: 0;
        min-height: 230px;
        flex-direction: column;
        justify-content: space-between;
        padding: 20px;
        border: 1px solid rgba(181, 139, 48, .5);
        border-radius: 20px;
        background: radial-gradient(circle at 100% 0%, rgba(217, 173, 69, .2), transparent 40%), linear-gradient(145deg, #f8f0d9, #eee2c2);
        color: inherit;
        text-decoration: none;
        transition: transform .2s ease, box-shadow .2s ease;
    }

    .kf-settings-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 16px 30px rgba(74, 55, 17, .13);
    }

    .kf-settings-card-top,
    .kf-settings-bottom {
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .kf-settings-icon {
        display: grid;
        place-items: center;
        width: 50px;
        height: 50px;
        border-radius: 16px;
        background: linear-gradient(145deg, #d9ad45, #98701e);
        color: #211b10;
    }

    .kf-settings-icon svg {
        width: 25px;
        height: 25px;
    }

    .kf-settings-number {
        color: #9a762b;
        font-family: var(--kf-serif);
        font-size: 21px;
        font-weight: 700;
    }

    .kf-settings-copy {
        margin: 18px 0;
    }

    .kf-settings-copy > span {
        color: #9a762b;
        font-size: 8px;
        font-weight: 800;
        letter-spacing: .2em;
    }

    .kf-settings-copy h4 {
        margin: 6px 0;
        font-family: var(--kf-serif);
        font-size: 24px;
        font-weight: 700;
    }

    .kf-settings-copy p {
        margin: 0;
        color: #817b6e;
        font-size: 11px;
        line-height: 1.65;
    }

    .kf-settings-bottom {
        color: #8a6414;
        font-size: 10px;
        font-weight: 800;
    }

    .kf-settings-bottom b {
        display: grid;
        place-items: center;
        width: 28px;
        height: 28px;
        border: 1px solid rgba(138, 100, 20, .2);
        border-radius: 50%;
        font-size: 14px;
    }

    .kf-settings-footnote {
        display: flex;
        align-items: center;
        gap: 9px;
        margin: 22px 2px 0;
        color: #99917f;
        font-family: var(--kf-serif);
        font-size: 15px;
        font-style: italic;
    }

    .kf-settings-footnote span {
        width: 20px;
        height: 1px;
        background: #c69a3b;
    }

    @media (max-width: 520px) {
        .kf-settings-intro {
            min-height: 150px;
            padding: 22px 18px;
        }

        .kf-settings-intro img {
            width: 105px;
        }

        .kf-settings-grid {
            gap: 10px;
        }

        .kf-settings-card {
            min-height: 220px;
            padding: 14px;
        }

        .kf-settings-copy h4 {
            font-size: 20px;
        }

        .kf-settings-copy p {
            font-size: 10px;
        }
    }
</style>
