<template>
    <div class="customer-page">
        <div class="customer-intro">
            <div>
                <p class="customer-crumb">Tailoring / Customer</p>
                <p>Kelola identitas dan kontak pelanggan layanan jahit Kaffah.</p>
            </div>
            <a :href="routes.create" class="customer-action">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m-7-7h14" />
                </svg>
                Tambah Pelanggan
            </a>
        </div>

        <div v-if="success" class="customer-alert ok" role="status">{{ success }}</div>

        <div class="customer-stats">
            <div class="customer-stat"><strong>{{ formatNumber(summary.total) }}</strong><span>Total Pelanggan</span></div>
            <div class="customer-stat"><strong>{{ formatNumber(summary.with_phone) }}</strong><span>Memiliki Nomor HP</span></div>
            <div class="customer-stat"><strong>{{ formatNumber(summary.with_orders) }}</strong><span>Pernah Order Jahit</span></div>
        </div>

        <section class="customer-card">
            <div class="customer-card-head">
                <span class="customer-badge">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                        <circle cx="10.8" cy="10.8" r="6.8" />
                        <path stroke-linecap="round" d="M16 16l5 5" />
                    </svg>
                </span>
                <div>
                    <h3>Daftar Pelanggan</h3>
                    <p>{{ currentTotal }} pelanggan ditemukan</p>
                </div>
            </div>

            <form method="GET" :action="routes.index" class="customer-search" @submit.prevent="load(1)">
                <input type="search" name="q" v-model="searchText" class="customer-input" placeholder="Cari nama, nomor HP, atau alamat..." aria-label="Cari pelanggan">
                <button type="submit">Cari</button>
            </form>

            <div class="customer-list" :aria-busy="loading ? 'true' : 'false'">
                <article v-for="customer in customers" :key="customer.id" class="customer-row">
                    <span class="customer-avatar">{{ initial(customer.name) }}</span>
                    <div class="customer-info">
                        <strong>{{ customer.name }}</strong>
                        <span>{{ customer.phone || 'Nomor HP belum tersedia' }}</span>
                        <span>{{ customer.address || 'Alamat belum tersedia' }}</span>
                        <span v-if="customer.last_order_date">Order terakhir: {{ customer.last_order_date }}</span>
                    </div>
                    <div class="customer-meta">
                        <span class="customer-count">{{ customer.orders_count }} PO Jahit</span>
                        <a :href="routes.edit.replace('__ID__', customer.id)" class="customer-edit">Edit Data</a>
                    </div>
                </article>

                <div v-if="!customers.length" class="customer-empty">
                    <strong class="block mb-1 text-gray-800">Pelanggan belum ditemukan</strong>
                    Coba ubah kata kunci pencarian atau tambahkan pelanggan baru.
                </div>
            </div>

            <div v-if="pagination" class="customer-pagination" v-html="pagination" @click="handlePagination"></div>
            <p v-if="error" class="customer-alert bad">{{ error }}</p>
        </section>
    </div>
</template>

<script>
export default
{
    props: {
        summary: {
            type: Object,
            default: () => ({ total: 0, with_phone: 0, with_orders: 0 })
        },
        customers: {
            type: Array,
            default: () => []
        },
        total: {
            type: Number,
            default: 0
        },
        search: {
            type: String,
            default: ''
        },
        pagination: {
            type: String,
            default: ''
        },
        success: {
            type: String,
            default: ''
        },
        routes: {
            type: Object,
            required: true
        }
    },
    data()
    {
        return {
            searchText: this.search,
            currentCustomers: this.customers.slice(),
            currentTotal: this.total,
            currentPagination: this.pagination,
            loading: false,
            error: '',
            timer: null,
            controller: null
        };
    },
    watch: {
        searchText()
        {
            clearTimeout(this.timer);
            this.timer = setTimeout(() => this.load(1), 300);
        }
    },
    methods: {
        formatNumber(value)
        {
            return new Intl.NumberFormat('id-ID').format(Number(value || 0));
        },
        initial(name)
        {
            return (name || '?').trim().charAt(0).toUpperCase();
        },
        async load(page)
        {
            if (this.controller) this.controller.abort();
            this.controller = new AbortController();
            this.loading = true;
            this.error = '';

            const params = new URLSearchParams();
            if (this.searchText) params.set('q', this.searchText);
            if (page > 1) params.set('page', page);

            try
            {
                const response = await fetch(this.routes.index + (params.toString() ? '?' + params.toString() : ''), {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    },
                    credentials: 'same-origin',
                    signal: this.controller.signal
                });

                if (!response.ok) throw new Error('HTTP ' + response.status);

                const result = await response.json();
                this.currentCustomers = result.customers || [];
                this.currentTotal = Number(result.total || 0);
                this.currentPagination = result.pagination || '';
                history.replaceState(null, '', this.routes.index + (params.toString() ? '?' + params.toString() : ''));
            }
            catch (error)
            {
                if (error.name !== 'AbortError') this.error = 'Pencarian gagal dimuat. Periksa koneksi lalu coba lagi.';
            }
            finally
            {
                this.loading = false;
            }
        },
        handlePagination(event)
        {
            const link = event.target.closest('a[href]');
            if (!link) return;
            event.preventDefault();
            const url = new URL(link.href);
            this.load(Number(url.searchParams.get('page') || 1));
        }
    }
};
</script>
