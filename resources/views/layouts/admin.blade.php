<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - Kaffah Store</title>
    <link rel="stylesheet" href="{{ mix('css/app.css') }}">
</head>
<body class="min-h-screen bg-gray-50 text-gray-800 antialiased">
    <div id="app" class="min-h-screen">
        <div class="min-h-screen lg:flex">
            <aside class="hidden lg:flex lg:flex-col lg:w-64 bg-gray-900 text-white">
                <div class="h-20 flex items-center px-6 border-b border-gray-800">
                    <a href="{{ route('dashboard') }}" class="flex items-center">
                        <span class="w-11 h-11 rounded-xl bg-white flex items-center justify-center overflow-hidden">
                            <img src="{{ asset('images/kaffah_hijab.png') }}" alt="Kaffah Hijab" class="w-full h-full object-contain">
                        </span>
                        <span class="ml-3">
                            <span class="block text-lg font-bold tracking-wide">Kaffah<span class="text-yellow-400">.</span></span>
                            <span class="block text-xs text-gray-400 tracking-wider">STORE MANAGEMENT</span>
                        </span>
                    </a>
                </div>

                <div class="px-4 py-6">
                    <p class="px-3 mb-3 text-xs font-bold uppercase tracking-widest text-gray-500">Menu utama</p>
                    <nav class="space-y-2">
                        <a href="{{ route('tailoring.index') }}" class="flex items-center px-3 py-3 rounded-xl text-sm font-semibold transition {{ request()->routeIs('tailoring.*') ? 'bg-yellow-400 text-gray-900 shadow-lg' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                            <svg class="w-5 h-5 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 4l6 4 6-4 3 5-4 2v9H7v-9L3 9l3-5zM9 20v-5h6v5" />
                            </svg>
                            <span>Tailoring</span>
                        </a>
                        <a href="{{ route('orders.index') }}" class="flex items-center px-3 py-3 rounded-xl text-sm font-semibold transition {{ request()->routeIs('orders.*') ? 'bg-yellow-400 text-gray-900 shadow-lg' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                            <svg class="w-5 h-5 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M7 4h10l2 3v13H5V7l2-3zM8 10h8M8 14h8M8 18h4" />
                            </svg>
                            <span>Order</span>
                        </a>
                        <a href="{{ route('admin.catalog.index') }}" class="flex items-center px-3 py-3 rounded-xl text-sm font-semibold transition {{ request()->routeIs('admin.catalog.*') ? 'bg-yellow-400 text-gray-900 shadow-lg' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                            <svg class="w-5 h-5 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 5h7v6H4zM13 5h7v6h-7zM4 13h7v6H4zM13 13h7v6h-7z" />
                            </svg>
                            <span>Katalog</span>
                        </a>
                    </nav>
                </div>

                <div class="mt-auto p-4 border-t border-gray-800">
                    <div class="flex items-center px-3 py-3">
                        <div class="w-10 h-10 rounded-full bg-yellow-400 text-gray-900 flex items-center justify-center font-bold">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>
                        <div class="ml-3 min-w-0">
                            <p class="text-sm font-semibold text-white truncate">{{ auth()->user()->name }}</p>
                            <p class="text-xs text-gray-400">Administrator</p>
                        </div>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full flex items-center px-3 py-2 rounded-lg text-sm text-gray-400 hover:bg-gray-800 hover:text-white transition">
                            <svg class="w-4 h-4 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M10 17l5-5-5-5m5 5H3m9-9h7a2 2 0 012 2v14a2 2 0 01-2 2h-7" />
                            </svg>
                            Keluar
                        </button>
                    </form>
                </div>
            </aside>

            <div class="flex-1 min-w-0">
                <header class="h-16 lg:h-20 bg-white border-b border-gray-200 flex items-center justify-between px-4 sm:px-6 lg:px-10">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-widest text-yellow-700">Kaffah Store</p>
                        <h1 class="text-lg font-bold text-gray-900">@yield('page-heading', 'Dashboard')</h1>
                    </div>
                    <div class="flex items-center">
                        <span class="hidden sm:block text-sm text-gray-500 mr-4">{{ now()->format('d/m/Y') }}</span>
                        <div class="w-9 h-9 rounded-full bg-yellow-100 text-yellow-800 flex items-center justify-center font-bold">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>
                    </div>
                </header>

                <main class="px-4 py-6 sm:px-6 lg:px-10 lg:py-9 pb-24 lg:pb-10">
                    <div class="max-w-7xl mx-auto">
                        @yield('content')
                    </div>
                </main>
            </div>
        </div>

        <nav class="lg:hidden fixed bottom-0 inset-x-0 z-40 bg-white border-t border-gray-200 px-2 pt-2 pb-safe">
            <div class="grid grid-cols-3 gap-1">
                <a href="{{ route('tailoring.index') }}" class="flex flex-col items-center justify-center py-2 rounded-xl text-xs font-semibold {{ request()->routeIs('tailoring.*') ? 'text-yellow-700 bg-yellow-50' : 'text-gray-500' }}">
                    <svg class="w-5 h-5 mb-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 4l6 4 6-4 3 5-4 2v9H7v-9L3 9l3-5zM9 20v-5h6v5" />
                    </svg>
                    Tailoring
                </a>
                <a href="{{ route('orders.index') }}" class="flex flex-col items-center justify-center py-2 rounded-xl text-xs font-semibold {{ request()->routeIs('orders.*') ? 'text-yellow-700 bg-yellow-50' : 'text-gray-500' }}">
                    <svg class="w-5 h-5 mb-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 4h10l2 3v13H5V7l2-3zM8 10h8M8 14h8" />
                    </svg>
                    Order
                </a>
                <a href="{{ route('admin.catalog.index') }}" class="flex flex-col items-center justify-center py-2 rounded-xl text-xs font-semibold {{ request()->routeIs('admin.catalog.*') ? 'text-yellow-700 bg-yellow-50' : 'text-gray-500' }}">
                    <svg class="w-5 h-5 mb-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 5h7v6H4zM13 5h7v6h-7zM4 13h7v6H4zM13 13h7v6h-7z" />
                    </svg>
                    Katalog
                </a>
            </div>
        </nav>
    </div>
    <script src="{{ mix('js/app.js') }}"></script>
    @stack('scripts')
</body>
</html>
