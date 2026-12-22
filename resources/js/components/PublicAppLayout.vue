<template>
    <div class="min-h-screen bg-gray-50 text-gray-800 antialiased">
        <header class="bg-white border-b border-gray-100">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="h-16 flex items-center justify-between">
                    <a :href="routes.home" class="flex items-center space-x-2">
                        <span class="w-9 h-9 rounded-xl bg-yellow-400 flex items-center justify-center font-bold text-gray-900">K</span>
                        <span class="font-bold text-xl tracking-tight">Kaffah<span class="text-yellow-600">.</span></span>
                    </a>
                    <nav class="hidden md:flex items-center space-x-8 text-sm font-medium">
                        <a :href="routes.home" class="hover:text-yellow-700">Beranda</a>
                        <a :href="routes.fashion" class="hover:text-yellow-700">Katalog</a>
                        <a :href="routes.books" class="hover:text-yellow-700">Etalase Buku</a>
                    </nav>
                    <div class="flex items-center space-x-3">
                        <a v-if="authenticated" :href="routes.dashboard" class="text-sm font-semibold hover:text-yellow-700">Dashboard</a>
                        <a v-else :href="routes.login" class="text-sm font-semibold hover:text-yellow-700">Masuk</a>
                    </div>
                </div>
            </div>
        </header>

        <main>
            <slot></slot>
        </main>

        <footer class="mt-16 border-t border-gray-200 bg-white">
            <div class="max-w-7xl mx-auto px-4 py-8 text-sm text-gray-500">
                © {{ year }} Kaffah Store. Dibuat dengan sepenuh hati.
            </div>
        </footer>
    </div>
</template>

<script>
export default
{
    props: {
        routes: {
            type: Object,
            required: true
        },
        authenticated: {
            type: Boolean,
            default: false
        },
        year: {
            type: Number,
            default: () => new Date().getFullYear()
        }
    }
};
</script>
