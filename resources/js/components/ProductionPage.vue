<template>
    <div class="sp-page">
        <div class="sp-intro">
            <div>
                <p class="sp-crumb">Kaffah Atelier / Production</p>
                <h2 class="sp-title">Pantau Pengerjaan Jahitan</h2>
                <p class="sp-desc">Perbarui tahap pengerjaan setiap PO hingga selesai.</p>
            </div>
            <a :href="routes.tailoring" class="sp-back" aria-label="Kembali ke Tailoring">
                <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M15 19l-7-7 7-7" />
                </svg>
            </a>
        </div>

        <div v-if="success" class="sp-alert ok" role="status">{{ success }}</div>
        <div v-if="errors.length" class="sp-alert bad" role="alert">{{ errors[0] }}</div>

        <div class="sp-stats">
            <div class="sp-stat"><span>Total PO</span><strong>{{ formatNumber(currentSummary.total) }}</strong></div>
            <div class="sp-stat"><span>Sedang dikerjakan</span><strong>{{ formatNumber(currentSummary.active) }}</strong></div>
            <div class="sp-stat"><span>Siap diambil</span><strong>{{ formatNumber(currentSummary.ready) }}</strong></div>
            <div class="sp-stat"><span>Selesai</span><strong>{{ formatNumber(currentSummary.completed) }}</strong></div>
        </div>

        <form method="GET" :action="routes.index" class="sp-card sp-filter" @submit.prevent="applyFilters">
            <div class="sp-field">
                <label for="q" class="sp-label">Cari PO / pelanggan</label>
                <input id="q" name="q" type="search" v-model="filters.q" placeholder="Nomor PO, nama, atau nomor HP" class="sp-input">
            </div>
            <div class="sp-field">
                <label for="status" class="sp-label">Filter status</label>
                <select id="status" name="status" v-model="filters.status" class="sp-select">
                    <option value="">Semua status</option>
                    <option v-for="status in statuses" :key="status" :value="status">{{ status }}</option>
                </select>
            </div>
            <div class="sp-actions">
                <button type="submit" class="sp-btn dark">Terapkan</button>
                <a :href="routes.index" class="sp-btn light" @click.prevent="resetFilters">Reset</a>
            </div>
        </form>

        <div id="sp-results" :aria-busy="loading ? 'true' : 'false'">
            <article v-for="order in currentOrders" :key="order.id" class="sp-card sp-order">
                <div class="sp-order-info">
                    <div class="sp-order-head">
                        <h3 class="sp-code">{{ order.order_code }}</h3>
                        <span class="sp-pill" :class="statusTone(order.status)">{{ order.status }}</span>
                    </div>
                    <p class="sp-name">{{ order.customer_name }}</p>
                    <p class="sp-phone">{{ order.customer_phone || 'Nomor HP belum tersedia' }}</p>
                    <div class="sp-meta">
                        <div><span>Order</span><strong>{{ order.order_date }}</strong></div>
                        <div><span>Target</span><strong>{{ order.due_date || 'Belum ditentukan' }}</strong></div>
                        <div><span>Jumlah</span><strong>{{ formatNumber(order.items_count) }} item</strong></div>
                    </div>
                </div>

                <form method="POST" :action="routes.update.replace('__ID__', order.id)" class="sp-update">
                    <input type="hidden" name="_token" :value="csrf">
                    <input type="hidden" name="_method" value="PUT">
                    <input type="hidden" name="q" :value="filters.q">
                    <input type="hidden" name="status_filter" :value="filters.status">
                    <div class="sp-field">
                        <label :for="'status-' + order.id" class="sp-label">Ubah status pengerjaan</label>
                        <select :id="'status-' + order.id" name="status" class="sp-select" :value="order.status">
                            <option v-for="status in statuses" :key="status" :value="status">{{ status }}</option>
                        </select>
                    </div>
                    <button type="submit" class="sp-btn gold">Simpan</button>
                </form>
            </article>

            <div v-if="!orders.length" class="sp-card sp-empty">
                <span class="sp-empty-icon">
                    <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M21 21l-5-5m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </span>
                <h3>{{ filters.q || filters.status ? 'PO tidak ditemukan' : 'Belum ada PO jahit' }}</h3>
                <p>{{ filters.q || filters.status ? 'Ubah kata kunci atau filter status, lalu coba lagi.' : 'Buat PO terlebih dahulu melalui menu PO Jahit.' }}</p>
                <a v-if="!filters.q && !filters.status" :href="routes.create" class="sp-btn gold">Buat PO Jahit</a>
                <button v-else type="button" class="sp-btn light" @click="resetFilters">Reset</button>
            </div>

            <div v-if="currentPagination" class="sp-pagination" v-html="currentPagination" @click="handlePagination"></div>
            <p v-if="loadError" class="sp-alert bad">{{ loadError }}</p>
        </div>
    </div>
</template>

<script>
export default
{
    props: {
        summary: {
            type: Object,
            default: () => ({ total: 0, active: 0, ready: 0, completed: 0 })
        },
        orders: {
            type: Array,
            default: () => []
        },
        statuses: {
            type: Array,
            default: () => []
        },
        search: {
            type: String,
            default: ''
        },
        selectedStatus: {
            type: String,
            default: ''
        },
        pagination: {
            type: String,
            default: ''
        },
        csrf: {
            type: String,
            required: true
        },
        success: {
            type: String,
            default: ''
        },
        errors: {
            type: Array,
            default: () => []
        },
        routes: {
            type: Object,
            required: true
        }
    },
    data()
    {
        return {
            filters: {
                q: this.search,
                status: this.selectedStatus
            },
            currentOrders: this.orders.slice(),
            currentSummary: Object.assign({}, this.summary),
            currentPagination: this.pagination,
            loading: false,
            loadError: '',
            timer: null,
            controller: null
        };
    },
    watch: {
        'filters.q'()
        {
            clearTimeout(this.timer);
            this.timer = setTimeout(this.applyFilters, 350);
        },
        'filters.status'()
        {
            this.applyFilters();
        }
    },
    methods: {
        formatNumber(value)
        {
            return new Intl.NumberFormat('id-ID').format(Number(value || 0));
        },
        statusTone(status)
        {
            if (status === 'Selesai') return 'is-done';
            if (status === 'Dibatalkan') return 'is-cancel';
            if (status === 'Siap Diambil') return 'is-ready';
            return 'is-progress';
        },
        buildUrl()
        {
            const params = new URLSearchParams();

            if (this.filters.q) params.set('q', this.filters.q);
            if (this.filters.status) params.set('status', this.filters.status);

            return this.routes.index + (params.toString() ? '?' + params.toString() : '');
        },
        async load(url)
        {
            if (this.controller) this.controller.abort();
            this.controller = new AbortController();
            this.loading = true;
            this.loadError = '';

            try
            {
                const response = await fetch(url, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    },
                    credentials: 'same-origin',
                    signal: this.controller.signal
                });

                if (!response.ok) throw new Error('HTTP ' + response.status);

                const data = await response.json();

                this.currentOrders = data.orders || [];
                this.currentSummary = data.summary || this.currentSummary;
                this.currentPagination = data.pagination || '';
                history.replaceState(null, '', url);
            }
            catch (error)
            {
                if (error.name !== 'AbortError')
                {
                    this.loadError = 'Pencarian gagal dimuat. Periksa koneksi lalu coba lagi.';
                }
            }
            finally
            {
                this.loading = false;
            }
        },
        applyFilters()
        {
            this.load(this.buildUrl());
        },
        resetFilters()
        {
            this.filters.q = '';
            this.filters.status = '';
            this.load(this.routes.index);
        },
        handlePagination(event)
        {
            const link = event.target.closest('a[href]');

            if (!link) return;

            event.preventDefault();
            this.load(link.href);
        }
    }
};
</script>
