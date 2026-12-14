<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Masuk - Kaffah Store')</title>
    <link rel="stylesheet" href="{{ mix('css/app.css') }}">
</head>
<body class="min-h-screen bg-gray-50 text-gray-800 antialiased">
    <div id="app" class="min-h-screen flex">
        <div class="hidden lg:flex lg:w-1/2 bg-gray-900 relative overflow-hidden">
            <div class="absolute inset-0 bg-gradient-to-br from-yellow-400 via-yellow-500 to-yellow-600 opacity-95"></div>
            <div class="relative z-10 flex flex-col justify-between w-full p-12 xl:p-16 text-gray-900">
                <a href="{{ route('home') }}" class="inline-flex items-center space-x-3">
                    <span class="w-12 h-12 rounded-2xl bg-gray-900 text-yellow-400 flex items-center justify-center text-2xl font-extrabold">K</span>
                    <span class="text-2xl font-extrabold tracking-tight">Kaffah Store</span>
                </a>

                <div class="max-w-lg">
                    <p class="text-sm font-extrabold tracking-widest uppercase">Selamat datang</p>
                    <h1 class="mt-5 text-5xl xl:text-6xl font-extrabold leading-tight">Kelola usaha dengan lebih mudah.</h1>
                    <p class="mt-6 text-lg text-gray-800 leading-relaxed">Satu ruang untuk mengelola layanan jahit, pesanan, dan katalog Kaffah Store.</p>
                </div>

                <p class="text-sm font-medium text-gray-800">© {{ date('Y') }} Kaffah Store</p>
            </div>
        </div>

        <main class="flex-1 flex items-center justify-center px-5 py-12 sm:px-8">
            <div class="w-full max-w-md">
                <div class="lg:hidden mb-10 text-center">
                    <a href="{{ route('home') }}" class="inline-flex items-center space-x-3">
                        <span class="w-11 h-11 rounded-2xl bg-yellow-400 text-gray-900 flex items-center justify-center text-xl font-extrabold">K</span>
                        <span class="text-xl font-extrabold tracking-tight text-gray-900">Kaffah Store</span>
                    </a>
                </div>

                @yield('content')

                <p class="mt-10 text-center text-xs text-gray-400">© {{ date('Y') }} Kaffah Store. Hak cipta dilindungi.</p>
            </div>
        </main>
    </div>
    <script src="{{ mix('js/app.js') }}"></script>
</body>
</html>
