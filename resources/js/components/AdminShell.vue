<template>
    <div class="kf-shell">
        <div class="kf-main-col">
            <header class="kf-appbar">
                <span class="kf-logo">
                    <img :src="config.logoUrl" alt="Kaffah Hijab">
                </span>

                <div class="kf-heading">
                    <p class="kf-eyebrow">Kaffah Store</p>
                    <h1 class="kf-title">{{ pageHeading }}</h1>
                </div>

                <span class="kf-date">{{ currentDate }}</span>
                <span class="kf-avatar">{{ config.user.initial }}</span>
            </header>

            <main class="kf-content">
                <div class="kf-inner">
                    <slot></slot>
                </div>
            </main>
        </div>

        <admin-navigation :config="config"></admin-navigation>
    </div>
</template>

<script>
export default
{
    name: 'AdminShell',

    props: {
        config: {
            type: Object,
            required: true
        },
        pageHeading: {
            type: String,
            default: 'Dashboard'
        },
        currentDate: {
            type: String,
            required: true
        }
    }
};
</script>
