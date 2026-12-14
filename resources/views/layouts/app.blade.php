<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Kaffah Store')</title>
    <link rel="stylesheet" href="{{ mix('css/app.css') }}">
</head>
<body class="min-h-screen bg-gray-50 text-gray-800 antialiased">
    <div id="app">
        <header class="bg-white border-b border-gray-100">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="h-16 flex items-center justify-between">
                    <a href="{{ route('home') }}" class="flex items-center space-x-2">
                        <span class="w-9 h-9 rounded-xl bg-yellow-400 flex items-center justify-center font-bold text-gray-900">K</span>
                        <span class="font-bold text-xl tracking-tight">Kaffah<span class="text-yellow-600">.</span></span>
                    </a>
                    <nav class="hidden md:flex items-center space-x-8 text-sm font-medium">
                        <a href="{{ route('home') }}" class="hover:text-yellow-700">Beranda</a>
                        <a href="{{ route('catalog.fashion') }}" class="hover:text-yellow-700">Katalog</a>
                        <a href="{{ route('catalog.books') }}" class="hover:text-yellow-700">Etalase Buku</a>
                    </nav>
                    <div class="flex items-center space-x-3">
                        @auth
                            <a href="{{ route('dashboard') }}" class="text-sm font-semibold hover:text-yellow-700">Dashboard</a>
                        @else
                            <a href="{{ route('login') }}" class="text-sm font-semibold hover:text-yellow-700">Masuk</a>
                        @endauth
                    </div>
                </div>
            </div>
        </header>

        <main>
            @yield('content')
        </main>

        <footer class="mt-16 border-t border-gray-200 bg-white">
            <div class="max-w-7xl mx-auto px-4 py-8 text-sm text-gray-500">
                © {{ date('Y') }} Kaffah Store. Dibuat dengan sepenuh hati.
            </div>
        </footer>
    </div>
    <script src="{{ mix('js/app.js') }}"></script>
</body>
</html>
