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

<style>
    .sp-page
    {
        --sp-gold: var(--kf-gold, #d9ad45);
        --sp-gold-light: var(--kf-gold-light, #f7e2a0);
        --sp-deep: var(--kf-gold-deep, #8a6414);
        --sp-ink: #17140e;
        --sp-line: #e7dfcd;
        --sp-soft: #faf6ec;
        --sp-muted: #7b7566;
        --sp-metal: var(--kf-gold-metal, linear-gradient(135deg, #fbeab0 0%, #dcb04a 42%, #a87b1c 68%, #f1d27c 100%));
        max-width: 64rem;
        margin: 0 auto;
        font-family: var(--kf-sans, system-ui, sans-serif);
        color: var(--sp-ink);
    }

    .sp-page *,
    .sp-page *::before,
    .sp-page *::after
    {
        box-sizing: border-box;
    }

    .sp-page svg
    {
        width: 20px;
        height: 20px;
        flex: none;
    }

    .sp-intro
    {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 16px;
    }

    .sp-crumb
    {
        margin: 0;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: .18em;
        text-transform: uppercase;
        color: var(--sp-deep);
    }

    .sp-title
    {
        margin: 6px 0 0;
        font: 700 25px/1.15 var(--kf-serif, Georgia, serif);
    }

    .sp-desc
    {
        margin: 6px 0 0;
        font-size: 14px;
        line-height: 1.5;
        color: var(--sp-muted);
    }

    .sp-back
    {
        flex: none;
        display: grid;
        place-items: center;
        width: 46px;
        height: 46px;
        border: 1px solid var(--sp-line);
        border-radius: 15px;
        background: #fff;
        color: var(--sp-ink);
    }

    .sp-back:hover
    {
        border-color: var(--sp-gold);
    }

    .sp-alert
    {
        margin-bottom: 16px;
        padding: 14px 16px;
        border-radius: 16px;
        font-size: 14px;
        line-height: 1.5;
    }

    .sp-alert.ok
    {
        border: 1px solid #bfe0c1;
        background: #eef8ee;
        color: #1f5a27;
        font-weight: 700;
    }

    .sp-alert.bad
    {
        border: 1px solid #f0c3bd;
        background: #fdf0ee;
        color: #8e2a20;
    }

    .sp-stats
    {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px;
        margin-bottom: 16px;
    }

    .sp-stat
    {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        min-height: 78px;
        padding: 12px 16px;
        border: 1px solid var(--sp-line);
        border-radius: 18px;
        background: #fff;
    }

    .sp-stat span
    {
        font-size: 12px;
        font-weight: 700;
        line-height: 1.35;
        color: var(--sp-muted);
    }

    .sp-stat strong
    {
        font: 700 28px/1 var(--kf-serif, Georgia, serif);
    }

    .sp-card
    {
        margin-bottom: 16px;
        border: 1px solid var(--sp-line);
        border-radius: 24px;
        background: #fff;
        box-shadow: 0 16px 32px -26px rgba(23, 20, 14, .55);
    }

    .sp-filter
    {
        display: grid;
        grid-template-columns: minmax(0, 1fr);
        gap: 16px;
        padding: 18px;
    }

    .sp-field
    {
        display: grid;
        gap: 7px;
        min-width: 0;
    }

    .sp-label
    {
        font-size: 13px;
        font-weight: 700;
        color: #3b362b;
    }

    .sp-input,
    .sp-select
    {
        display: block;
        width: 100%;
        min-height: 52px;
        padding: 0 14px;
        border: 1.5px solid var(--sp-line);
        border-radius: 15px;
        background-color: var(--sp-soft);
        color: var(--sp-ink);
        font: 500 16px var(--kf-sans, system-ui, sans-serif);
        outline: none;
        -webkit-appearance: none;
        appearance: none;
    }

    .sp-select
    {
        padding-right: 40px;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%238a6414' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 12px center;
        background-size: 18px;
    }

    .sp-input:focus,
    .sp-select:focus
    {
        border-color: var(--sp-gold);
        background-color: #fff;
        box-shadow: 0 0 0 4px rgba(217, 173, 69, .22);
    }

    .sp-actions
    {
        display: flex;
        gap: 8px;
    }

    .sp-btn
    {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 52px;
        padding: 0 22px;
        border: 1.5px solid transparent;
        border-radius: 15px;
        font: 800 14px var(--kf-sans, system-ui, sans-serif);
        text-decoration: none;
        cursor: pointer;
    }

    .sp-btn.dark
    {
        flex: 1;
        background: var(--sp-ink);
        color: var(--sp-gold-light);
    }

    .sp-btn.light
    {
        border-color: var(--sp-line);
        background: #fff;
        color: #4a4538;
    }

    .sp-btn.gold
    {
        background: var(--sp-metal);
        color: #0b0a08;
    }

    .sp-order
    {
        overflow: hidden;
    }

    .sp-order-info
    {
        padding: 18px;
    }

    .sp-order-head
    {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
    }

    .sp-code
    {
        margin: 0;
        font: 700 21px/1.2 var(--kf-serif, Georgia, serif);
        overflow-wrap: anywhere;
    }

    .sp-pill
    {
        padding: 5px 12px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 800;
    }

    .sp-pill.is-progress
    {
        background: #f4ecd6;
        color: var(--sp-deep);
    }

    .sp-pill.is-ready
    {
        background: #e8f0fc;
        color: #1d4f99;
    }

    .sp-pill.is-done
    {
        background: #e8f5e8;
        color: #1f6a2b;
    }

    .sp-pill.is-cancel
    {
        background: #fdf0ee;
        color: #8e2a20;
    }

    .sp-name
    {
        margin: 12px 0 0;
        font-size: 15px;
        font-weight: 700;
    }

    .sp-phone
    {
        margin: 3px 0 0;
        font-size: 12.5px;
        color: var(--sp-muted);
    }

    .sp-meta
    {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 10px;
        margin-top: 14px;
        padding-top: 12px;
        border-top: 1px dashed var(--sp-line);
    }

    .sp-meta span
    {
        display: block;
        font-size: 11px;
        color: var(--sp-muted);
    }

    .sp-meta strong
    {
        display: block;
        margin-top: 3px;
        font-size: 12.5px;
    }

    .sp-update
    {
        display: grid;
        grid-template-columns: minmax(0, 1fr) auto;
        align-items: end;
        gap: 8px;
        padding: 14px 18px 18px;
        border-top: 1px solid var(--sp-line);
        background: #fffdf8;
    }

    .sp-empty
    {
        padding: 36px 20px;
        text-align: center;
    }

    .sp-empty-icon
    {
        display: grid;
        place-items: center;
        width: 56px;
        height: 56px;
        margin: 0 auto;
        border-radius: 18px;
        background: var(--sp-ink);
        color: var(--sp-gold-light);
    }

    .sp-empty h3
    {
        margin: 16px 0 0;
        font: 700 21px/1.2 var(--kf-serif, Georgia, serif);
    }

    .sp-empty p
    {
        margin: 6px 0 18px;
        font-size: 13px;
        line-height: 1.5;
        color: var(--sp-muted);
    }

    .sp-page :focus-visible
    {
        outline: 2px solid var(--sp-gold);
        outline-offset: 2px;
    }

    @media (min-width: 768px)
    {
        .sp-stats
        {
            grid-template-columns: repeat(4, minmax(0, 1fr));
        }

        .sp-filter
        {
            grid-template-columns: minmax(0, 1fr) 15rem auto;
            align-items: end;
            padding: 20px 26px;
        }

        .sp-order-info,
        .sp-update
        {
            padding-left: 26px;
            padding-right: 26px;
        }
    }
</style>
