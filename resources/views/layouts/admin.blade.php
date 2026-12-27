@php
    $kfUser = auth()->user();
    $kfInitial = mb_strtoupper(mb_substr($kfUser->name, 0, 1));

    // Urutan menu desktop dimulai dari Home, lalu menu operasional.
    $kfTabs = [
        [
            'label' => 'Home',
            'url' => route('dashboard'),
            'active' => request()->routeIs('dashboard'),
            'icon' => 'M3 10.5L12 3l9 7.5M5.5 9v11h13V9M9 20v-6h6v6',
        ],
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
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="kf-body text-gray-800 antialiased">
    <div id="kf-shell" class="kf-shell">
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

    <div id="kf-nav"></div>

    <script>
        window.kfData = {!! json_encode($kfData, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!};
    </script>
    <script src="{{ mix('js/app.js') }}"></script>
    @stack('scripts')
</body>
</html>
