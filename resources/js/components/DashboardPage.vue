<template>
<div class="flex flex-col sm:flex-row sm:items-end sm:justify-between mb-8">
    <div>
        <p class="text-sm font-semibold text-yellow-700">Ringkasan usaha</p>
        <h2 class="mt-1 text-2xl sm:text-3xl font-extrabold text-gray-900">Selamat datang, {{ userName }}</h2>
        <p class="mt-2 text-sm text-gray-500">Berikut ringkasan aktivitas Kaffah Store.</p>
    </div>
    <p class="mt-4 sm:mt-0 text-sm text-gray-400">Semoga hari Anda menyenangkan.</p>
</div>

<div class="grid grid-cols-2 xl:grid-cols-4 gap-4">
    <div class="bg-white rounded-2xl border border-gray-200 p-5 shadow-sm">
        <div class="flex items-center justify-between">
            <p class="text-sm text-gray-500">Jahitan aktif</p>
            <span class="w-9 h-9 rounded-xl bg-yellow-50 text-yellow-700 flex items-center justify-center">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 4l6 4 6-4 3 5-4 2v9H7v-9L3 9l3-5z" />
                </svg>
            </span>
        </div>
        <p class="mt-3 text-3xl font-extrabold text-gray-900">{{ formatNumber(summary.tailoring_active) }}</p>
        <a :href="routes.tailoring" class="inline-flex mt-3 text-xs font-semibold text-yellow-700">Buka Tailoring →</a>
    </div>

    <div class="bg-white rounded-2xl border border-gray-200 p-5 shadow-sm">
        <div class="flex items-center justify-between">
            <p class="text-sm text-gray-500">Pesanan hari ini</p>
            <span class="w-9 h-9 rounded-xl bg-blue-50 text-blue-700 flex items-center justify-center">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 4h10l2 3v13H5V7l2-3zM8 10h8M8 14h8" />
                </svg>
            </span>
        </div>
        <p class="mt-3 text-3xl font-extrabold text-gray-900">{{ formatNumber(summary.orders_today) }}</p>
        <a :href="routes.orders" class="inline-flex mt-3 text-xs font-semibold text-yellow-700">Buka Order →</a>
    </div>

    <div class="bg-white rounded-2xl border border-gray-200 p-5 shadow-sm">
        <div class="flex items-center justify-between">
            <p class="text-sm text-gray-500">Produk fashion</p>
            <span class="w-9 h-9 rounded-xl bg-purple-50 text-purple-700 flex items-center justify-center">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 4l6 4 6-4 3 5-4 2v9H7v-9L3 9l3-5z" />
                </svg>
            </span>
        </div>
        <p class="mt-3 text-3xl font-extrabold text-gray-900">{{ formatNumber(summary.fashion_products) }}</p>
        <a :href="routes.catalog" class="inline-flex mt-3 text-xs font-semibold text-yellow-700">Buka Katalog →</a>
    </div>

    <div class="bg-white rounded-2xl border border-gray-200 p-5 shadow-sm">
        <div class="flex items-center justify-between">
            <p class="text-sm text-gray-500">Buku di etalase</p>
            <span class="w-9 h-9 rounded-xl bg-green-50 text-green-700 flex items-center justify-center">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 4h12a2 2 0 012 2v14H7a2 2 0 01-2-2V4zm0 0v14a2 2 0 002 2M9 8h6M9 12h6" />
                </svg>
            </span>
        </div>
        <p class="mt-3 text-3xl font-extrabold text-gray-900">{{ formatNumber(summary.book_products) }}</p>
        <a :href="routes.books" target="_blank" class="inline-flex mt-3 text-xs font-semibold text-yellow-700">Lihat etalase publik →</a>
    </div>
</div>

<div class="grid grid-cols-1 xl:grid-cols-2 gap-5 mt-6">
    <section class="bg-white rounded-2xl border border-gray-200 p-5 sm:p-6 shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h3 class="font-bold text-gray-900">Pesanan terbaru</h3>
                <p class="mt-1 text-xs text-gray-400">Aktivitas transaksi terakhir</p>
            </div>
            <a :href="routes.orders" class="text-xs font-semibold text-yellow-700">Lihat Order</a>
        </div>
        <template v-if="latestOrders.length">
            <div v-for="order in latestOrders" :key="order.id" class="py-3 border-t border-gray-100 flex items-center justify-between">
            <div class="py-3 border-t border-gray-100 flex items-center justify-between">
                <div class="min-w-0">
                    <p class="font-semibold text-sm text-gray-800">{{ order.order_number }}</p>
                    <p class="mt-1 text-xs text-gray-500 truncate">{{ order.customer_name || 'Pelanggan umum' }}</p>
                </div>
                <p class="ml-3 text-sm font-bold text-gray-900 whitespace-no-wrap">Rp {{ formatNumber(order.total_amount) }}</p>
            </div>
        </div>
        </template>
        <p v-else class="py-8 text-sm text-center text-gray-400">Belum ada pesanan.</p>
    </section>

    <section class="bg-white rounded-2xl border border-gray-200 p-5 sm:p-6 shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h3 class="font-bold text-gray-900">Pesanan jahit terbaru</h3>
                <p class="mt-1 text-xs text-gray-400">Pantau status pengerjaan</p>
            </div>
            <a :href="routes.tailoring" class="text-xs font-semibold text-yellow-700">Lihat Tailoring</a>
        </div>
        <template v-if="latestTailoring.length">
            <div v-for="order in latestTailoring" :key="order.id" class="py-3 border-t border-gray-100 flex items-center justify-between">
            <div class="py-3 border-t border-gray-100 flex items-center justify-between">
                <div class="min-w-0">
                    <p class="font-semibold text-sm text-gray-800">{{ order.order_number }}</p>
                    <p class="mt-1 text-xs text-gray-500 truncate">{{ order.customer_name }}</p>
                </div>
                <span class="ml-3 text-xs rounded-full bg-yellow-50 text-yellow-800 px-3 py-1 whitespace-no-wrap">{{ order.status.replace(/_/g, ' ') }}</span>
            </div>
        </div>
        </template>
        <p v-else class="py-8 text-sm text-center text-gray-400">Belum ada pesanan jahit.</p>
    </section>
</div>
</template>

<script>
export default {
    name: 'DashboardPage',

    props: {
        userName: {
            type: String,
            required: true
        },
        summary: {
            type: Object,
            required: true
        },
        latestOrders: {
            type: Array,
            default: () => []
        },
        latestTailoring: {
            type: Array,
            default: () => []
        },
        routes: {
            type: Object,
            required: true
        }
    },

    methods: {
        formatNumber(value)
        {
            return new Intl.NumberFormat('id-ID').format(Number(value) || 0);
        }
    }
};
</script>
