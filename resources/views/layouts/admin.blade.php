@php
    $kfUser = auth()->user();
    $kfInitial = mb_strtoupper(mb_substr($kfUser->name, 0, 1));

    // Ikon Tailoring, Order, dan Katalog sama persis dengan versi sebelumnya.
    $kfTabs = [
        [
            'label' => 'Tailoring',
            'url' => route('tailoring.index'),
            'active' => request()->routeIs('tailoring.*'),
            'icon' => 'M6 4l6 4 6-4 3 5-4 2v9H7v-9L3 9l3-5zM9 20v-5h6v5',
        ],
        [
            'label' => 'Order',
            'url' => route('orders.index'),
            'active' => request()->routeIs('orders.*'),
            'icon' => 'M7 4h10l2 3v13H5V7l2-3zM8 10h8M8 14h8',
        ],
        [
            'label' => 'Katalog',
            'url' => route('admin.catalog.index'),
            'active' => request()->routeIs('admin.catalog.*'),
            'icon' => 'M4 5h7v6H4zM13 5h7v6h-7zM4 13h7v6H4zM13 13h7v6h-7z',
        ],
    ];

    $kfData = [
        'tabs' => $kfTabs,
        'user' => ['name' => $kfUser->name, 'initial' => $kfInitial],
        'logoUrl' => asset('images/kaffah_hijab.png'),
        'csrf' => csrf_token(),
        'logoutUrl' => route('logout'),
        // Otomatis terisi begitu route "settings.index" dibuat.
        'settingsUrl' => \Illuminate\Support\Facades\Route::has('settings.index') ? route('settings.index') : null,
        'settingsActive' => request()->routeIs('settings.*'),
    ];
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#0b0a08">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <title>@yield('title', 'Dashboard') - Kaffah Store</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Manrope:wght@400;500;600;700;800&display=swap">
    <link rel="stylesheet" href="{{ mix('css/app.css') }}">
    <style>
        :root {
            --kf-black: #0b0a08;
            --kf-black-soft: #1a1712;
            --kf-gold: #d9ad45;
            --kf-gold-light: #f7e2a0;
            --kf-gold-deep: #8a6414;
            --kf-ivory: #f7f3ea;
            --kf-muted: #9d9582;
            --kf-gold-metal: linear-gradient(135deg, #fbeab0 0%, #dcb04a 42%, #a87b1c 68%, #f1d27c 100%);
            --kf-serif: 'Cormorant Garamond', Georgia, serif;
            --kf-sans: 'Manrope', system-ui, -apple-system, sans-serif;
            --kf-safe-top: env(safe-area-inset-top, 0px);
            --kf-safe-bottom: env(safe-area-inset-bottom, 0px);
        }

        /* ---------- Dasar (HP) ---------- */
        [class^="kf-"], [class^="kf-"] * { box-sizing: border-box; }
        html { background: var(--kf-black); }
        body.kf-body {
            margin: 0;
            min-height: 100vh;
            background: var(--kf-ivory);
            font-family: var(--kf-sans);
            -webkit-tap-highlight-color: transparent;
            overscroll-behavior-y: none;
        }
        .kf-shell { min-height: 100vh; }
        .kf-main-col { min-width: 0; }

        .kf-appbar {
            position: sticky;
            top: 0;
            z-index: 30;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: calc(var(--kf-safe-top) + 14px) 18px 38px;
            color: #fff;
            background:
                radial-gradient(120% 140% at 100% 0%, rgba(217,173,69,.28), transparent 55%),
                var(--kf-black);
        }
        .kf-logo {
            flex: none;
            width: 46px;
            height: 46px;
            padding: 2px;
            border-radius: 15px;
            background: var(--kf-gold-metal);
        }
        .kf-logo img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: contain;
            border-radius: 13px;
            background: #fff;
        }
        .kf-heading { flex: 1; min-width: 0; }
        .kf-eyebrow {
            margin: 0;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: .26em;
            text-transform: uppercase;
            color: var(--kf-gold);
        }
        .kf-title {
            margin: 0;
            overflow: hidden;
            white-space: nowrap;
            text-overflow: ellipsis;
            font-family: var(--kf-serif);
            font-size: 26px;
            font-weight: 700;
            line-height: 1.15;
            color: #fff;
        }
        .kf-date { display: none; font-size: 13px; color: var(--kf-muted); }
        .kf-avatar {
            flex: none;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: var(--kf-gold-metal);
            color: var(--kf-black);
            font-weight: 800;
        }

        /* Lembar konten yang menumpang di atas app bar */
        .kf-content {
            position: relative;
            z-index: 31;
            margin-top: -22px;
            min-height: calc(100vh - 80px);
            padding: 24px 16px calc(var(--kf-safe-bottom) + 112px);
            border-radius: 26px 26px 0 0;
            background: var(--kf-ivory);
            box-shadow: 0 -1px 0 rgba(217,173,69,.7);
        }
        .kf-inner { max-width: 80rem; margin: 0 auto; animation: kf-rise .42s cubic-bezier(.2,.8,.2,1) backwards; }
        @keyframes kf-rise { from { opacity: 0; transform: translateY(14px); } }

        /* ---------- Navigasi bawah ---------- */
        .kf-tabbar {
            position: fixed;
            z-index: 40;
            left: 12px;
            right: 12px;
            bottom: calc(var(--kf-safe-bottom) + 10px);
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            max-width: 520px;
            margin: 0 auto;
            padding: 8px 6px;
            border: 1px solid rgba(217,173,69,.38);
            border-radius: 26px;
            background: rgba(14,12,9,.95);
            -webkit-backdrop-filter: blur(18px);
            backdrop-filter: blur(18px);
            box-shadow: 0 18px 36px -12px rgba(11,10,8,.6);
        }
        .kf-tab {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 4px;
            min-height: 54px;
            padding: 0;
            border: 0;
            background: none;
            cursor: pointer;
            font: 600 11px/1.2 var(--kf-sans);
            color: var(--kf-muted);
            text-decoration: none;
            transition: color .2s, transform .12s;
        }
        .kf-tab:active { transform: scale(.93); }
        .kf-tab-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 48px;
            height: 32px;
            border-radius: 16px;
            transition: background .25s, box-shadow .25s;
        }
        .kf-tab svg { width: 22px; height: 22px; }
        .kf-tab.is-active { color: var(--kf-gold-light); }
        .kf-tab.is-active .kf-tab-icon {
            background: var(--kf-gold-metal);
            color: var(--kf-black);
            box-shadow: 0 4px 14px -2px rgba(217,173,69,.55);
        }

        /* ---------- Bottom sheet Setting ---------- */
        .kf-backdrop {
            position: fixed;
            inset: 0;
            z-index: 60;
            display: flex;
            align-items: flex-end;
            justify-content: center;
            background: rgba(5,4,3,.66);
        }
        .kf-sheet {
            width: 100%;
            max-width: 520px;
            max-height: 88vh;
            overflow-y: auto;
            padding: 0 20px calc(var(--kf-safe-bottom) + 20px);
            border-top: 1px solid rgba(217,173,69,.6);
            border-radius: 30px 30px 0 0;
            background: linear-gradient(180deg, var(--kf-black-soft), var(--kf-black));
            color: #fff;
            font-family: var(--kf-sans);
            outline: none;
        }
        .kf-grab { display: flex; justify-content: center; padding: 12px 0 18px; touch-action: none; }
        .kf-grab span { width: 44px; height: 5px; border-radius: 3px; background: rgba(247,226,160,.35); }
        .kf-sheet h2 { margin: 0 0 16px; font: 700 26px var(--kf-serif); color: var(--kf-gold-light); }
        .kf-profile { display: flex; align-items: center; gap: 14px; margin-bottom: 16px; }
        .kf-profile div:last-child { min-width: 0; }
        .kf-profile strong { display: block; overflow: hidden; white-space: nowrap; text-overflow: ellipsis; }
        .kf-profile small { color: var(--kf-muted); }
        .kf-row {
            display: flex;
            align-items: center;
            gap: 12px;
            width: 100%;
            min-height: 54px;
            margin-bottom: 10px;
            padding: 0 16px;
            border: 1px solid rgba(217,173,69,.25);
            border-radius: 16px;
            background: rgba(255,255,255,.04);
            cursor: pointer;
            font: 600 14px var(--kf-sans);
            color: #fff;
            text-decoration: none;
        }
        .kf-row:hover { color: var(--kf-gold-light); }
        .kf-row svg { width: 20px; height: 20px; color: var(--kf-gold); }

        .kf-sheet-enter-active, .kf-sheet-leave-active { transition: opacity .28s; }
        .kf-sheet-enter-active .kf-sheet, .kf-sheet-leave-active .kf-sheet { transition: transform .32s cubic-bezier(.2,.8,.2,1); }
        .kf-sheet-enter-from, .kf-sheet-leave-to { opacity: 0; }
        .kf-sheet-enter-from .kf-sheet, .kf-sheet-leave-to .kf-sheet { transform: translateY(100%); }

        .kf-sidebar { display: none; }
        .kf-tab:focus-visible, .kf-row:focus-visible, .kf-side-link:focus-visible {
            outline: 2px solid var(--kf-gold);
            outline-offset: 2px;
        }

        /* ---------- Desktop ---------- */
        @media (min-width: 1024px) {
            body.kf-body { padding-left: 16rem; }
            .kf-tabbar { display: none; }
            .kf-appbar { padding: 22px 40px 44px; }
            .kf-logo { display: none; }
            .kf-title { font-size: 32px; }
            .kf-date { display: block; }
            .kf-content { padding: 36px 40px 40px; }
            .kf-backdrop { align-items: center; }
            .kf-sheet { max-width: 420px; border-radius: 30px; border: 1px solid rgba(217,173,69,.45); }
            .kf-sidebar {
                position: fixed;
                inset: 0 auto 0 0;
                z-index: 35;
                display: flex;
                flex-direction: column;
                width: 16rem;
                padding: 24px 16px;
                border-right: 1px solid rgba(217,173,69,.3);
                background: var(--kf-black);
                color: #fff;
            }
            .kf-brand { display: flex; align-items: center; gap: 12px; padding: 0 8px 24px; text-decoration: none; color: #fff; }
            .kf-brand .kf-logo { display: block; }
            .kf-brand strong { display: block; font: 700 24px var(--kf-serif); }
            .kf-brand em { font-style: normal; color: var(--kf-gold); }
            .kf-brand small { font-size: 10px; letter-spacing: .2em; color: var(--kf-muted); }
            .kf-side-link {
                display: flex;
                align-items: center;
                gap: 12px;
                width: 100%;
                margin-bottom: 8px;
                padding: 13px 14px;
                border: 0;
                border-radius: 14px;
                background: none;
                cursor: pointer;
                font: 600 14px var(--kf-sans);
                text-align: left;
                text-decoration: none;
                color: #cfc8b8;
            }
            .kf-side-link:hover { background: var(--kf-black-soft); color: #fff; }
            .kf-side-link svg { width: 20px; height: 20px; }
            .kf-side-link.is-active { background: var(--kf-gold-metal); color: var(--kf-black); }
        }

        @media (prefers-reduced-motion: reduce) {
            .kf-inner { animation: none; }
            .kf-tab, .kf-sheet, .kf-backdrop { transition: none !important; }
        }
    </style>
</head>
<body class="kf-body text-gray-800 antialiased">
    <div id="app" class="kf-shell">
        <div class="kf-main-col">
            <header class="kf-appbar">
                <span class="kf-logo">
                    <img src="{{ asset('images/kaffah_hijab.png') }}" alt="Kaffah Hijab">
                </span>
                <div class="kf-heading">
                    <p class="kf-eyebrow">Kaffah Store</p>
                    <h1 class="kf-title">@yield('page-heading', 'Dashboard')</h1>
                </div>
                <span class="kf-date">{{ now()->format('d/m/Y') }}</span>
                <span class="kf-avatar">{{ $kfInitial }}</span>
            </header>

            <main class="kf-content">
                <div class="kf-inner">
                    @yield('content')
                </div>
            </main>
        </div>
    </div>

    {{-- Navigasi Vue dipasang di luar #app agar tidak bentrok dengan js/app.js --}}
    <div id="kf-nav"></div>

    <script src="{{ mix('js/app.js') }}"></script>
    @stack('scripts')

    <script>window.kfData = {!! json_encode($kfData, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!};</script>
    @verbatim
    <script type="module">
        import { createApp, ref, nextTick } from 'https://unpkg.com/vue@3.5.13/dist/vue.esm-browser.prod.js';

        createApp({
            setup() {
                const data = window.kfData;
                const open = ref(false);
                const sheet = ref(null);
                let opener = null;
                let startY = null;

                const gear = 'M10.3 3h3.4l.5 2.4 1.6.9 2.3-.8 1.7 3-1.8 1.6v1.8l1.8 1.6-1.7 3-2.3-.8-1.6.9-.5 2.4h-3.4l-.5-2.4-1.6-.9-2.3.8-1.7-3L6 11.900V10.1L4.2 8.500l1.7-3 2.3.8 1.6-.9.5-2.4zM12 8.500a2.500 2.500 0 100 5 2.500 2.500 0 000-5z';

                async function show(event) {
                    opener = event.currentTarget;
                    open.value = true;
                    document.body.style.overflow = 'hidden';
                    await nextTick();
                    sheet.value.focus();
                }

                function hide() {
                    open.value = false;
                    document.body.style.overflow = '';
                    if (opener) opener.focus();
                }

                // Geser pegangan ke bawah untuk menutup, seperti aplikasi native.
                const dragStart = (e) => { startY = e.clientY; e.target.setPointerCapture(e.pointerId); };
                const dragEnd = (e) => {
                    if (startY !== null && e.clientY - startY > 50) hide();
                    startY = null;
                };

                const haptic = () => { if (navigator.vibrate) navigator.vibrate(8); };

                return { ...data, open, sheet, gear, show, hide, dragStart, dragEnd, haptic };
            },
            template: `
                <aside class="kf-sidebar">
                    <a class="kf-brand" :href="tabs[0].url">
                        <span class="kf-logo"><img :src="logoUrl" alt="Kaffah Hijab"></span>
                        <span><strong>Kaffah<em>.</em></strong><small>STORE MANAGEMENT</small></span>
                    </a>
                    <nav aria-label="Menu utama">
                        <a v-for="tab in tabs" :key="tab.label" :href="tab.url"
                           class="kf-side-link" :class="{ 'is-active': tab.active }">
                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" :d="tab.icon" />
                            </svg>
                            {{ tab.label }}
                        </a>
                        <button type="button" class="kf-side-link" :class="{ 'is-active': settingsActive }" @click="show">
                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" :d="gear" />
                            </svg>
                            Setting
                        </button>
                    </nav>
                </aside>

                <nav class="kf-tabbar" aria-label="Menu utama">
                    <a v-for="tab in tabs" :key="tab.label" :href="tab.url"
                       class="kf-tab" :class="{ 'is-active': tab.active && !open }"
                       :aria-current="tab.active ? 'page' : null" @click="haptic">
                        <span class="kf-tab-icon">
                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" :d="tab.icon" />
                            </svg>
                        </span>
                        {{ tab.label }}
                    </a>
                    <button type="button" class="kf-tab" :class="{ 'is-active': open || settingsActive }"
                            aria-haspopup="dialog" :aria-expanded="open" @click="haptic(); show($event)">
                        <span class="kf-tab-icon">
                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" :d="gear" />
                            </svg>
                        </span>
                        Setting
                    </button>
                </nav>

                <Transition name="kf-sheet">
                    <div v-if="open" class="kf-backdrop" @click.self="hide" @keydown.esc="hide">
                        <section ref="sheet" class="kf-sheet" role="dialog" aria-modal="true" aria-label="Setting" tabindex="-1">
                            <div class="kf-grab" @pointerdown="dragStart" @pointerup="dragEnd"><span></span></div>
                            <h2>Setting</h2>
                            <div class="kf-profile">
                                <span class="kf-avatar">{{ user.initial }}</span>
                                <div><strong>{{ user.name }}</strong><small>Administrator</small></div>
                            </div>
                            <a v-if="settingsUrl" class="kf-row" :href="settingsUrl">
                                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" :d="gear" />
                                </svg>
                                Pengaturan toko
                            </a>
                            <form method="POST" :action="logoutUrl">
                                <input type="hidden" name="_token" :value="csrf">
                                <button type="submit" class="kf-row">
                                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 17l5-5-5-5m5 5H3m9-9h7a2 2 0 012 2v14a2 2 0 01-2 2h-7" />
                                    </svg>
                                    Keluar
                                </button>
                            </form>
                            <button type="button" class="kf-row" @click="hide">Tutup</button>
                        </section>
                    </div>
                </Transition>
            `,
        }).mount('#kf-nav');
    </script>
    @endverbatim
</body>
</html>