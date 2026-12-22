<template>
    <div class="mz-page">
        <div class="mz-intro">
            <div>
                <p class="mz-crumb">Tailoring / Measurement</p>
                <p class="mz-lead">Simpan ukuran pelanggan dan riwayat pengukuran untuk pesanan berikutnya.</p>
            </div>
            <a :href="routes.create" class="mz-cta">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><path d="M12 5v14M5 12h14" /></svg>
                Catat Ukuran
            </a>
        </div>

        <div v-if="success" class="mz-alert" role="status">{{ success }}</div>

        <div class="mz-stats">
            <div class="mz-stat"><strong>{{ formatNumber(summary.total) }}</strong><span>Catatan Ukuran</span></div>
            <div class="mz-stat"><strong>{{ formatNumber(summary.customers) }}</strong><span>Pelanggan Terukur</span></div>
            <div class="mz-stat"><strong>{{ summary.latest || '—' }}</strong><span>Pengukuran Terakhir</span></div>
        </div>

        <section class="mz-card">
            <div class="mz-head">
                <h3>Riwayat Pengukuran</h3>
                <span class="mz-count">{{ currentTotal }} catatan</span>
            </div>

            <form method="GET" :action="routes.index" class="mz-search" role="search" @submit.prevent="load(1)">
                <div class="mz-search-field">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M11 18a7 7 0 100-14 7 7 0 000 14zM21 21l-4.300-4.300" /></svg>
                    <input type="search" name="q" v-model="searchText" placeholder="Cari nama pelanggan atau jenis ukuran" aria-label="Cari riwayat ukuran" enterkeyhint="search" autocomplete="off">
                    <a v-if="searchText" href="#" class="mz-clear" aria-label="Hapus pencarian" @click.prevent="searchText = ''">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18" /></svg>
                    </a>
                </div>
                <button type="submit">Cari</button>
            </form>

            <p v-if="searchText" class="mz-found">Hasil untuk <b>{{ searchText }}</b> <a href="#" @click.prevent="searchText = ''">Reset</a></p>

            <div class="mz-list" :aria-busy="loading ? 'true' : 'false'">
                <a v-for="item in currentMeasurements" :key="item.id" :href="routes.edit.replace('__ID__', item.id)" class="mz-row" :aria-label="'Edit ukuran ' + item.customer_name">
                    <span class="mz-avatar">{{ initial(item.customer_name) }}</span>
                    <div class="mz-info">
                        <strong>{{ item.customer_name }}</strong>
                        <p class="mz-meta">{{ item.customer_phone || 'Nomor HP belum tersedia' }} · {{ item.measured_at }}</p>
                        <div class="mz-tags">
                            <span class="mz-tag dark">{{ item.type_label }}</span>
                            <span v-if="item.size_label" class="mz-tag">{{ item.size_label }}</span>
                        </div>
                    </div>
                    <span class="mz-edit" aria-hidden="true">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 6l6 6-6 6" /></svg>
                    </span>
                </a>

                <div v-if="!currentMeasurements.length" class="mz-empty">
                    <span class="mz-empty-ico"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 17L17 3l4 4L7 21zM8 12l2 2M11 9l2 2M14 6l2 2" /></svg></span>
                    <strong>{{ searchText ? 'Tidak ada hasil' : 'Belum ada data ukuran' }}</strong>
                    {{ searchText ? 'Tidak ada ukuran yang cocok. Coba nama lain atau hapus pencarian.' : 'Catat pengukuran pelanggan untuk mulai membangun riwayat ukuran.' }}
                    <a :href="routes.create" class="mz-cta">{{ searchText ? 'Tampilkan semua' : 'Catat Ukuran Pertama' }}</a>
                </div>
            </div>

            <div v-if="currentPagination" class="mz-pager" v-html="currentPagination" @click="handlePagination"></div>
            <p v-if="error" class="mz-alert">{{ error }}</p>
        </section>

        <a :href="routes.create" class="mz-cta mz-fab" aria-label="Catat ukuran baru">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><path d="M12 5v14M5 12h14" /></svg>
            Catat Ukuran
        </a>
    </div>
</template>

<script>
export default
{
    props: {
        summary: {
            type: Object,
            default: () => ({ total: 0, customers: 0, latest: '' })
        },
        measurements: {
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
            currentMeasurements: this.measurements.slice(),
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
                this.currentMeasurements = result.measurements || [];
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
