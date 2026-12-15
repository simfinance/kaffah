<template>
    <div>
        <aside class="kf-sidebar">
            <a class="kf-brand" :href="tabs[0].url">
                <span class="kf-logo">
                    <img :src="config.logoUrl" alt="Kaffah Hijab">
                </span>
                <span>
                    <strong>Kaffah<em>.</em></strong>
                    <small>STORE MANAGEMENT</small>
                </span>
            </a>

            <nav aria-label="Menu utama">
                <a
                    v-for="tab in tabs"
                    :key="tab.label"
                    :href="tab.url"
                    class="kf-side-link"
                    :class="{ 'is-active': tab.active }"
                >
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" :d="tab.icon"></path>
                    </svg>
                    {{ tab.label }}
                </a>

                <button
                    type="button"
                    class="kf-side-link"
                    :class="{ 'is-active': config.settingsActive }"
                    @click="show"
                >
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" :d="gear"></path>
                    </svg>
                    Setting
                </button>
            </nav>
        </aside>

        <nav class="kf-tabbar" aria-label="Menu utama">
            <a
                :href="homeTab.url"
                class="kf-tab"
                :class="{ 'is-active': homeTab.active }"
                :aria-current="homeTab.active ? 'page' : null"
                @click="haptic"
            >
                <span class="kf-tab-icon">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" :d="homeTab.icon"></path>
                    </svg>
                </span>
                Home
            </a>

            <a
                :href="orderTab.url"
                class="kf-tab"
                :class="{ 'is-active': orderTab.active }"
                :aria-current="orderTab.active ? 'page' : null"
                @click="haptic"
            >
                <span class="kf-tab-icon">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" :d="orderTab.icon"></path>
                    </svg>
                </span>
                Order
            </a>

            <a
                :href="tailoringTab.url"
                class="kf-tab kf-tab--featured"
                :class="{ 'is-active': tailoringTab.active }"
                :aria-current="tailoringTab.active ? 'page' : null"
                @click="haptic"
            >
                <span class="kf-tab-icon">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" :d="tailoringTab.icon"></path>
                    </svg>
                </span>
                Tailoring
            </a>

            <a
                :href="catalogTab.url"
                class="kf-tab"
                :class="{ 'is-active': catalogTab.active }"
                :aria-current="catalogTab.active ? 'page' : null"
                @click="haptic"
            >
                <span class="kf-tab-icon">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" :d="catalogTab.icon"></path>
                    </svg>
                </span>
                Katalog
            </a>

            <button
                type="button"
                class="kf-tab"
                :class="{ 'is-active': open || config.settingsActive }"
                aria-haspopup="dialog"
                :aria-expanded="open"
                @click="openSettings"
            >
                <span class="kf-tab-icon">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" :d="gear"></path>
                    </svg>
                </span>
                Setting
            </button>
        </nav>

        <transition name="kf-sheet">
            <div
                v-if="open"
                class="kf-backdrop"
                @click.self="hide"
                @keydown.esc="hide"
            >
                <section
                    ref="sheet"
                    class="kf-sheet"
                    role="dialog"
                    aria-modal="true"
                    aria-label="Setting"
                    tabindex="-1"
                >
                    <div
                        class="kf-grab"
                        @pointerdown="dragStart"
                        @pointerup="dragEnd"
                    >
                        <span></span>
                    </div>

                    <h2>Setting</h2>

                    <div class="kf-profile">
                        <span class="kf-avatar">{{ config.user.initial }}</span>
                        <div>
                            <strong>{{ config.user.name }}</strong>
                            <small>Administrator</small>
                        </div>
                    </div>

                    <a
                        v-if="config.settingsUrl"
                        class="kf-row"
                        :href="config.settingsUrl"
                    >
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" :d="gear"></path>
                        </svg>
                        Pengaturan toko
                    </a>

                    <a
                        class="kf-row"
                        :href="config.settingsUrl + '/telegram'"
                    >
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 4L10 14m11-10l-7 17-4-7-7-4 17-6z"></path>
                        </svg>
                        Integrasi Telegram
                    </a>

                    <form method="POST" :action="config.logoutUrl">
                        <input type="hidden" name="_token" :value="config.csrf">

                        <button type="submit" class="kf-row">
                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M10 17l5-5-5-5m5 5H3m9-9h7a2 2 0 012 2v14a2 2 0 01-2 2h-7"></path>
                            </svg>
                            Keluar
                        </button>
                    </form>

                    <button type="button" class="kf-row" @click="hide">
                        Tutup
                    </button>
                </section>
            </div>
        </transition>
    </div>
</template>

<script>
export default {
    name: 'AdminNavigation',

    props: {
        config: {
            type: Object,
            required: true
        }
    },

    data()
    {
        return {
            open: false,
            opener: null,
            startY: null,
            gear: 'M10.3 3h3.4l.5 2.4 1.6.9 2.3-.8 1.7 3-1.8 1.6v1.8l1.8 1.6-1.7 3-2.3-.8-1.6.9-.5 2.4h-3.4l-.5-2.4-1.6-.9-2.3.8-1.7-3L6 11.900V10.1L4.2 8.500l1.7-3 2.3.8 1.6-.9.5-2.4zM12 8.500a2.500 2.500 0 100 5 2.500 2.500 0 000-5z'
        };
    },

    computed: {
        tabs()
        {
            return this.config.tabs || [];
        },

        homeTab()
        {
            return this.tabs.find((tab) => tab.label === 'Home') || {};
        },

        tailoringTab()
        {
            return this.tabs.find((tab) => tab.label === 'Tailoring') || {};
        },

        orderTab()
        {
            return this.tabs.find((tab) => tab.label === 'Order') || {};
        },

        catalogTab()
        {
            return this.tabs.find((tab) => tab.label === 'Katalog') || {};
        }
    },

    methods: {
        async show(event)
        {
            this.opener = event ? event.currentTarget : null;
            this.open = true;
            document.body.style.overflow = 'hidden';

            await this.$nextTick();

            if (this.$refs.sheet)
            {
                this.$refs.sheet.focus();
            }
        },

        openSettings(event)
        {
            this.haptic();
            this.show(event);
        },

        hide()
        {
            this.open = false;
            document.body.style.overflow = '';

            if (this.opener)
            {
                this.opener.focus();
            }
        },

        dragStart(event)
        {
            this.startY = event.clientY;
            event.target.setPointerCapture(event.pointerId);
        },

        dragEnd(event)
        {
            if (this.startY !== null && event.clientY - this.startY > 50)
            {
                this.hide();
            }

            this.startY = null;
        },

        haptic()
        {
            if (navigator.vibrate)
            {
                navigator.vibrate(8);
            }
        }
    }
};
</script>
