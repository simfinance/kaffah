<template>
    <div class="po-page">
        <div class="po-intro">
            <div>
                <p class="po-crumb">Tailoring / Purchase Order</p>
                <p>Catat customer, spesifikasi jahitan, dan rincian pesanan dalam satu formulir.</p>
            </div>
            <a :href="routes.tailoring" class="po-back" aria-label="Kembali ke Tailoring">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 19l-7-7 7-7" /></svg>
            </a>
        </div>

        <nav class="po-steps" aria-label="Langkah pengisian">
            <a href="#po-sec-1" :class="['po-step', activeStep === 1 ? 'is-on' : '']" @click.prevent="goTo('po-sec-1')"><b>1</b>Customer</a>
            <a href="#po-sec-2" :class="['po-step', activeStep === 2 ? 'is-on' : '']" @click.prevent="goTo('po-sec-2')"><b>2</b>Pesanan</a>
            <a href="#po-sec-3" :class="['po-step', activeStep === 3 ? 'is-on' : '']" @click.prevent="goTo('po-sec-3')"><b>3</b>Kirim</a>
        </nav>

        <div v-if="success" class="po-alert ok" role="status">{{ success }}</div>
        <div v-if="errors.length" class="po-alert bad" role="alert">
            <strong>Periksa kembali data yang diinput.</strong>
            <ul><li v-for="(error, index) in errors" :key="index">{{ error }}</li></ul>
        </div>

        <form :action="routes.store" method="POST" id="kf-po-form" novalidate @submit="submit">
            <input type="hidden" name="_token" :value="csrf">

            <section class="po-card" id="po-sec-1">
                <div class="po-card-head">
                    <span class="po-badge"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM4 21a8 8 0 0116 0" /></svg></span>
                    <div><h3>Data Customer</h3><p>Cari customer lama atau masukkan customer baru.</p></div>
                </div>
                <div class="po-card-body">
                    <div class="po-grid c2">
                        <div class="po-field span2">
                            <label for="customer-search" class="po-label split">
                                <span>Nama Customer <span class="po-req">*</span></span>
                                <span class="po-tag" v-if="form.customer_id">Terdaftar</span>
                            </label>
                            <div class="po-wrap">
                                <input id="customer-search" v-model="form.customer_name" name="customer_name" type="text" class="po-input" autocomplete="off" enterkeyhint="next" placeholder="Ketik nama atau nomor HP customer..." required @input="searchCustomers">
                                <input type="hidden" name="customer_id" :value="form.customer_id">
                                <div id="customer-suggestions" class="po-sugg" role="listbox" v-if="suggestionsVisible">
                                    <div v-if="searching" class="po-sugg-note">Mencari customer...</div>
                                    <div v-else-if="!suggestions.length" class="po-sugg-note">Customer belum ditemukan. Data akan dibuat sebagai customer baru.</div>
                                    <button v-for="customer in suggestions" :key="customer.id" type="button" role="option" @click="selectCustomer(customer)">
                                        <span class="po-sugg-av">{{ (customer.name || '?').trim().charAt(0).toUpperCase() }}</span>
                                        <span><span class="po-sugg-name">{{ customer.name }}</span><span class="po-sugg-sub">{{ customer.phone || 'Nomor HP belum tersedia' }}</span></span>
                                    </button>
                                </div>
                            </div>
                            <p id="customer-hint" class="po-help">{{ form.customer_id ? 'Customer terdaftar dipilih. Data customer tidak akan dibuat ulang.' : 'Ketik minimal 2 karakter untuk mencari customer yang sudah terdaftar. Jika tidak ditemukan, data akan dibuat baru saat PO disimpan.' }}</p>
                        </div>

                        <div class="po-field">
                            <label for="customer-phone" class="po-label">Nomor HP</label>
                            <input id="customer-phone" v-model="form.customer_phone" name="customer_phone" type="tel" inputmode="tel" maxlength="30" class="po-input" placeholder="08xxxxxxxxxx" enterkeyhint="next">
                        </div>
                        <div class="po-field">
                            <label for="order-date" class="po-label"><span>Tanggal Pesanan <span class="po-req">*</span></span></label>
                            <input id="order-date" v-model="form.order_date" name="order_date" type="date" class="po-input" required>
                        </div>
                        <div class="po-field">
                            <label for="customer-address" class="po-label">Alamat Customer</label>
                            <textarea id="customer-address" v-model="form.customer_address" name="customer_address" rows="2" class="po-textarea" placeholder="Alamat customer"></textarea>
                        </div>
                        <div class="po-field">
                            <label for="due-date" class="po-label">Target Selesai</label>
                            <input id="due-date" v-model="form.due_date" name="due_date" type="date" class="po-input">
                            <div class="po-quick" aria-label="Pintasan target selesai">
                                <button type="button" @click="setDueDate(7)">+7 hari</button>
                                <button type="button" @click="setDueDate(14)">+14 hari</button>
                                <button type="button" @click="setDueDate(30)">+30 hari</button>
                            </div>
                            <p class="po-help" id="due-text">{{ dueText }}</p>
                        </div>
                    </div>
                </div>
            </section>

            <section class="po-card" id="po-sec-2">
                <div class="po-card-head">
                    <span class="po-badge"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 4l6 4 6-4 3 5-4 2v9H7v-9L3 9l3-5zM9 20v-5h6v5" /></svg></span>
                    <div><h3>Detail Pesanan</h3><p>Tambahkan item jahitan beserta bahan, harga, kuantitas, dan keterangan.</p></div>
                </div>
                <div class="po-card-body">
                    <div id="po-items" class="po-items">
                        <article v-for="(item, index) in items" :key="item.key" class="po-item" :class="{ 'is-collapsed': item.collapsed }">
                            <div class="po-item-head">
                                <button type="button" class="po-toggle" :aria-expanded="item.collapsed ? 'false' : 'true'" @click="item.collapsed = !item.collapsed">
                                    <span class="po-num po-item-index">{{ String(index + 1).padStart(2, '0') }}</span>
                                    <span class="po-item-text">
                                        <span class="po-item-title">{{ item.product || 'Item pesanan baru' }}</span>
                                        <small>Subtotal <b class="po-head-sub">{{ money(itemSubtotal(item)) }}</b></small>
                                    </span>
                                    <svg class="po-chev" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 9l6 6 6-6" /></svg>
                                </button>
                                <button v-if="items.length > 1" type="button" class="po-remove" aria-label="Hapus item" @click="removeItem(index)">
                                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 7h16M10 11v6M14 11v6M6 7l1 13h10l1-13M9 7V4h6v3" /></svg>
                                </button>
                            </div>

                            <div class="po-item-body">
                                <div class="po-grid item">
                                    <div class="po-field w2">
                                        <label class="po-label">Nama Produk / Jahitan <span class="po-req">*</span></label>
                                        <input v-model="item.product" :name="'items[' + index + '][product]'" type="text" required class="po-input po-product" placeholder="Contoh: Gamis custom" enterkeyhint="next">
                                    </div>
                                    <div class="po-field w2">
                                        <label class="po-label">Bahan</label>
                                        <input v-model="item.material" :name="'items[' + index + '][material]'" type="text" class="po-input" placeholder="Contoh: Woolpeach" enterkeyhint="next">
                                    </div>
                                    <div class="po-field w2">
                                        <label class="po-label">Harga Satuan <span class="po-req">*</span></label>
                                        <div class="po-affix pre"><span>Rp</span><input v-model.number="item.price" :name="'items[' + index + '][price]'" type="number" inputmode="numeric" min="0" step="1" required class="po-input po-price"></div>
                                    </div>
                                    <div class="po-field">
                                        <label class="po-label">Kuantitas <span class="po-req">*</span></label>
                                        <div class="po-qtybox">
                                            <button type="button" aria-label="Kurangi jumlah" @click="item.qty = Math.max(1, Number(item.qty) - 1)">−</button>
                                            <input v-model.number="item.qty" :name="'items[' + index + '][qty]'" type="number" inputmode="numeric" min="1" step="1" required class="po-input po-qty" aria-label="Kuantitas">
                                            <button type="button" aria-label="Tambah jumlah" @click="item.qty = Math.max(1, Number(item.qty) + 1)">＋</button>
                                        </div>
                                    </div>
                                    <div class="po-field">
                                        <label class="po-label">Diskon</label>
                                        <div class="po-affix pre"><span>Rp</span><input v-model.number="item.discount" :name="'items[' + index + '][discount]'" type="number" inputmode="numeric" min="0" step="1" class="po-input po-discount"></div>
                                    </div>
                                    <div class="po-field w4">
                                        <label class="po-label">Keterangan</label>
                                        <input v-model="item.description" :name="'items[' + index + '][description]'" type="text" class="po-input" placeholder="Ukuran, model, detail jahitan, dan catatan lain" enterkeyhint="next">
                                    </div>
                                </div>

                                <details class="po-measure" open>
                                    <summary>
                                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 17L17 3l4 4L7 21zM8 12l2 2M11 9l2 2M14 6l2 2" /></svg>
                                        Informasi Ukuran
                                        <svg class="po-chev" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 9l6 6 6-6" /></svg>
                                    </summary>
                                    <div class="po-measure-body">
                                        <p class="po-help">Pilih jenis produk agar kolom ukuran umum ditampilkan. Semua ukuran menggunakan satuan cm.</p>
                                        <div class="po-field">
                                            <span class="po-label">Jenis Ukuran</span>
                                            <div class="po-chips">
                                                <label v-for="option in measurementTypes" :key="option.value" class="po-chip"><input v-model="item.measurement_type" type="radio" :name="'items[' + index + '][measurement_type]'" :value="option.value"><span>{{ option.label }}</span></label>
                                            </div>
                                        </div>
                                        <div class="po-field">
                                            <span class="po-label">Label Ukuran</span>
                                            <div class="po-chips">
                                                <label class="po-chip"><input v-model="item.size_label" type="radio" :name="'items[' + index + '][size_label]'" value=""><span>Tanpa label</span></label>
                                                <label v-for="size in sizeLabels" :key="size" class="po-chip"><input v-model="item.size_label" type="radio" :name="'items[' + index + '][size_label]'" :value="size"><span>{{ size }}</span></label>
                                            </div>
                                        </div>
                                        <div class="po-field">
                                            <label class="po-label">Label Ukuran Custom</label>
                                            <input v-model="item.size_label_custom" :name="'items[' + index + '][size_label_custom]'" type="text" class="po-input" placeholder="Contoh: All Size, ukuran khusus customer" enterkeyhint="next">
                                        </div>
                                        <div class="po-mfields po-measurement-fields">
                                            <div v-for="field in measurementFields(item.measurement_type)" :key="field[0]" class="po-field">
                                                <label class="po-label">{{ field[1] }}</label>
                                                <div class="po-affix suf"><input v-model="item.measurements[field[0]]" :name="'items[' + index + '][measurements][' + field[0] + ']'" type="number" min="0" max="9999" step="0.1" inputmode="decimal" class="po-input" placeholder="0"><span>cm</span></div>
                                            </div>
                                        </div>
                                        <p class="po-help po-custom-note" v-if="item.measurement_type === 'custom'">Jenis custom tidak punya kolom bawaan. Tulis ukurannya pada kolom di bawah.</p>
                                        <div class="po-field">
                                            <label class="po-label">Ukuran Tambahan / Custom</label>
                                            <textarea v-model="item.custom_measurements" :name="'items[' + index + '][custom_measurements]'" rows="2" class="po-textarea" placeholder="Satu ukuran per baris, contoh: Lingkar pergelangan: 18 cm"></textarea>
                                            <p class="po-help">Isi jika ada ukuran khusus yang tidak tersedia pada kolom di atas.</p>
                                        </div>
                                    </div>
                                </details>

                                <div class="po-foot"><span>Subtotal item</span><strong class="po-subtotal">{{ money(itemSubtotal(item)) }}</strong></div>
                            </div>
                        </article>
                    </div>

                    <button type="button" id="po-add-item" class="po-add" @click="addItem">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M12 5v14M5 12h14" /></svg>
                        Tambah Item Pesanan
                    </button>
                </div>
            </section>

            <details class="po-card" id="po-sec-3" :open="shippingOpen">
                <summary>
                    <div class="po-card-head">
                        <span class="po-badge"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 6h11v10H3zM14 9h4l3 3v4h-7M7 19a1.500 1.500 0 100-3 1.500 1.500 0 000 3zM17 19a1.500 1.500 0 100-3 1.500 1.500 0 000 3z" /></svg></span>
                        <div><h3>Informasi Pengiriman</h3><p>Opsional, isi bila pesanan dikirim.</p></div>
                        <span class="po-pill">Opsional</span>
                        <svg class="po-chev" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 9l6 6 6-6" /></svg>
                    </div>
                </summary>
                <div class="po-card-body">
                    <div class="po-grid c2">
                        <div class="po-field">
                            <label for="expedition" class="po-label">Ekspedisi</label>
                            <select id="expedition" v-model="form.expedition" name="expedition" class="po-select js-expedition-select">
                                <option value="">Tidak menggunakan ekspedisi</option>
                                <option v-for="expedition in expeditions" :key="expedition" :value="expedition">{{ expedition }}</option>
                            </select>
                        </div>
                        <div class="po-field">
                            <label for="shipping-cost" class="po-label">Ongkos Kirim (input manual)</label>
                            <div class="po-affix pre"><span>Rp</span><input id="shipping-cost" v-model.number="form.shipping_cost" name="shipping_cost" type="number" inputmode="numeric" min="0" step="1" class="po-input"></div>
                        </div>
                        <div class="po-field span2">
                            <label for="shipping-address" class="po-label">Alamat Kirim</label>
                            <textarea id="shipping-address" v-model="form.shipping_address" name="shipping_address" rows="2" class="po-textarea" placeholder="Kosongkan jika sama dengan alamat customer"></textarea>
                        </div>
                    </div>
                </div>
            </details>

            <div class="po-bar">
                <div class="po-bar-total">
                    <span>Estimasi total</span>
                    <strong id="po-grand-total">{{ money(grandTotal) }}</strong>
                    <small id="po-bar-detail">{{ items.length }} item, ongkir {{ money(form.shipping_cost) }}</small>
                </div>
                <button type="submit" class="po-save" id="po-submit" :disabled="saving">
                    <span class="po-save-text">{{ saving ? 'Menyimpan...' : 'Simpan PO' }}</span>
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6" /></svg>
                </button>
            </div>
        </form>
    </div>
</template>

<script>
export default {
    props: {
        expeditions: { type: Array, default: () => [] },
        routes: { type: Object, required: true },
        csrf: { type: String, required: true },
        old: { type: Object, default: () => ({}) },
        errors: { type: Array, default: () => [] },
        success: { type: String, default: '' }
    },
    data()
    {
        const old = this.old || {};
        const oldItems = Array.isArray(old.items) && old.items.length ? old.items : [{}];
        const today = new Date();
        const localToday = [today.getFullYear(), String(today.getMonth() + 1).padStart(2, '0'), String(today.getDate()).padStart(2, '0')].join('-');

        return {
            form: {
                customer_name: old.customer_name || '',
                customer_id: old.customer_id || '',
                customer_phone: old.customer_phone || '',
                customer_address: old.customer_address || '',
                order_date: old.order_date || localToday,
                due_date: old.due_date || '',
                expedition: old.expedition || '',
                shipping_cost: Number(old.shipping_cost || 0),
                shipping_address: old.shipping_address || ''
            },
            items: oldItems.map((item, index) => ({
                key: 'po-item-' + index,
                product: item.product || '',
                material: item.material || '',
                price: Number(item.price || 0),
                qty: Number(item.qty || 1),
                discount: Number(item.discount || 0),
                description: item.description || '',
                measurement_type: item.measurement_type || 'baju',
                size_label: item.size_label || '',
                size_label_custom: item.size_label_custom || '',
                measurements: item.measurements || {},
                custom_measurements: item.custom_measurements || '',
                collapsed: false
            })),
            measurementTypes: [
                { value: 'baju', label: 'Baju / Gamis / Tunik' },
                { value: 'celana_rok', label: 'Celana / Rok' },
                { value: 'jilbab', label: 'Jilbab / Khimar' },
                { value: 'custom', label: 'Custom / Lainnya' }
            ],
            sizeLabels: ['XS', 'S', 'M', 'L', 'XL', 'XXL', 'XXXL'],
            suggestions: [],
            suggestionsVisible: false,
            searching: false,
            searchTimer: null,
            searchToken: 0,
            saving: false,
            shippingOpen: Boolean(old.expedition || old.shipping_address || old.shipping_cost),
            activeStep: 1
        };
    },
    computed: {
        grandTotal()
        {
            return this.items.reduce((total, item) => total + this.itemSubtotal(item), 0) + (Number(this.form.shipping_cost) || 0);
        },
        dueText()
        {
            if (!this.form.due_date)
            {
                return 'Tanggal target penyelesaian jahitan.';
            }

            const date = new Date(this.form.due_date + 'T00:00:00');
            return 'Selesai ' + date.toLocaleDateString('id-ID', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' });
        }
    },
    beforeDestroy()
    {
        clearTimeout(this.searchTimer);
    },
    methods: {
        money(value)
        {
            return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(Number(value) || 0);
        },
        itemSubtotal(item)
        {
            return Math.max(0, (Number(item.price) * Number(item.qty)) - Number(item.discount || 0));
        },
        measurementFields(type)
        {
            const fields = {
                baju: [['lingkar_dada', 'Lingkar Dada'], ['lingkar_pinggang', 'Lingkar Pinggang'], ['lingkar_pinggul', 'Lingkar Pinggul'], ['lebar_bahu', 'Lebar Bahu'], ['panjang_baju', 'Panjang Baju'], ['panjang_lengan', 'Panjang Lengan'], ['lingkar_lengan', 'Lingkar Lengan']],
                celana_rok: [['lingkar_pinggang', 'Lingkar Pinggang'], ['lingkar_pinggul', 'Lingkar Pinggul'], ['panjang_celana_rok', 'Panjang Celana / Rok'], ['lingkar_paha', 'Lingkar Paha'], ['lingkar_bawah_celana', 'Lingkar Bawah Celana'], ['tinggi_pesak', 'Tinggi Pesak (Celana)']],
                jilbab: [['lingkar_wajah', 'Lingkar Wajah'], ['panjang_depan', 'Panjang Depan'], ['panjang_belakang', 'Panjang Belakang'], ['lebar_jilbab', 'Lebar Jilbab']],
                custom: []
            };

            return fields[type] || [];
        },
        searchCustomers()
        {
            this.form.customer_id = '';
            this.suggestionsVisible = false;
            clearTimeout(this.searchTimer);
            const query = this.form.customer_name.trim();
            const token = ++this.searchToken;

            if (query.length < 2)
            {
                return;
            }

            this.searching = true;
            this.suggestionsVisible = true;
            this.searchTimer = setTimeout(async () => {
                try
                {
                    const response = await fetch(this.routes.customerSuggestions + '?q=' + encodeURIComponent(query), {
                        headers: { 'Accept': 'application/json' },
                        credentials: 'same-origin'
                    });

                    if (!response.ok)
                    {
                        throw new Error('Pencarian customer gagal.');
                    }

                    const customers = await response.json();

                    if (token !== this.searchToken)
                    {
                        return;
                    }

                    this.suggestions = customers;
                    this.searching = false;
                }
                catch (error)
                {
                    if (token === this.searchToken)
                    {
                        this.searching = false;
                        this.suggestions = [];
                    }
                }
            }, 250);
        },
        selectCustomer(customer)
        {
            this.form.customer_id = customer.id;
            this.form.customer_name = customer.name;
            this.form.customer_phone = customer.phone || '';
            this.form.customer_address = customer.address || '';
            this.suggestionsVisible = false;
            this.suggestions = [];
            document.getElementById('order-date').focus({ preventScroll: true });
        },
        addItem()
        {
            this.items.forEach(item => {
                if (item.product.trim())
                {
                    item.collapsed = true;
                }
            });

            this.items.push({
                key: 'po-item-' + Date.now(),
                product: '',
                material: '',
                price: 0,
                qty: 1,
                discount: 0,
                description: '',
                measurement_type: 'baju',
                size_label: '',
                size_label_custom: '',
                measurements: {},
                custom_measurements: '',
                collapsed: false
            });

            this.$nextTick(() => {
                const item = this.items[this.items.length - 1];
                const element = this.$el.querySelectorAll('.po-item');
                element[element.length - 1].scrollIntoView({ behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth', block: 'start' });
            });
        },
        async removeItem(index)
        {
            const item = this.items[index];

            if (item.product.trim() && window.Swal)
            {
                const result = await window.Swal.fire({
                    icon: 'warning',
                    title: 'Hapus item pesanan?',
                    text: 'Item ini akan dihapus dari PO.',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, hapus',
                    cancelButtonText: 'Batal',
                    reverseButtons: true,
                    heightAuto: false
                });

                if (!result.isConfirmed)
                {
                    return;
                }
            }

            this.items.splice(index, 1);
        },
        setDueDate(days)
        {
            const date = this.form.order_date ? new Date(this.form.order_date + 'T00:00:00') : new Date();
            date.setDate(date.getDate() + days);
            this.form.due_date = [date.getFullYear(), String(date.getMonth() + 1).padStart(2, '0'), String(date.getDate()).padStart(2, '0')].join('-');
        },
        goTo(id)
        {
            const target = document.getElementById(id);

            if (target)
            {
                target.scrollIntoView({ behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth', block: 'start' });
            }
        },
        submit(event)
        {
            if (!this.form.customer_name.trim() || !this.items.length)
            {
                event.preventDefault();
                if (window.Swal)
                {
                    window.Swal.fire({
                        icon: 'warning',
                        title: 'Data belum lengkap',
                        text: !this.form.customer_name.trim() ? 'Nama customer wajib diisi atau dipilih.' : 'Tambahkan minimal satu detail pesanan.',
                        confirmButtonText: 'Mengerti',
                        heightAuto: false
                    });
                }

                return;
            }

            if (!event.target.checkValidity())
            {
                event.preventDefault();
                event.target.reportValidity();
                return;
            }

            this.saving = true;
        }
    }
};
</script>

<style>

    .po-page { --po-gold: var(--kf-gold, #d9ad45); --po-gold-light: var(--kf-gold-light, #f7e2a0); --po-deep: var(--kf-gold-deep, #8a6414); --po-ink: #17140e; --po-line: #e7dfcd; --po-soft: #faf6ec; --po-muted: #7b7566; --po-danger: #b4322a; --po-metal: var(--kf-gold-metal, linear-gradient(135deg, #fbeab0 0%, #dcb04a 42%, #a87b1c 68%, #f1d27c 100%)); max-width: 64rem; margin: 0 auto; font-family: var(--kf-sans, system-ui, sans-serif); color: var(--po-ink); }
    .po-page *, .po-page *::before, .po-page *::after { box-sizing: border-box; }
    .po-page [hidden] { display: none !important; }
    .po-page svg { width: 20px; height: 20px; flex: none; }

    /* Pengantar */
    .po-intro { display: flex; align-items: flex-start; justify-content: space-between; gap: 12px; margin-bottom: 16px; }
    .po-crumb { margin: 0; font-size: 11px; font-weight: 800; letter-spacing: .18em; text-transform: uppercase; color: var(--po-deep); }
    .po-intro p:last-child { margin: 6px 0 0; font-size: 14px; line-height: 1.5; color: var(--po-muted); }
    .po-back { flex: none; display: grid; place-items: center; width: 46px; height: 46px; border: 1px solid var(--po-line); border-radius: 15px; background: #fff; color: var(--po-ink); transition: border-color .2s, transform .12s; }
    .po-back:hover { border-color: var(--po-gold); }
    .po-back:active { transform: scale(.94); }

    /* Langkah */
    .po-steps { display: grid; grid-template-columns: repeat(3, 1fr); gap: 8px; margin-bottom: 16px; }
    .po-step { display: flex; align-items: center; justify-content: center; gap: 8px; min-height: 46px; padding: 0 6px; border: 1px solid var(--po-line); border-radius: 15px; background: #fff; font-size: 12px; font-weight: 700; color: var(--po-muted); text-decoration: none; transition: .2s; }
    .po-step b { display: grid; place-items: center; flex: none; width: 22px; height: 22px; border-radius: 50%; background: #efe8d6; color: var(--po-deep); font-size: 11px; }
    .po-step.is-on { border-color: var(--po-gold); background: #fffaf0; color: var(--po-ink); }
    .po-step.is-on b { background: var(--po-metal); color: #0b0a08; }

    /* Notifikasi */
    .po-alert { margin-bottom: 16px; padding: 14px 16px; border-radius: 16px; font-size: 14px; line-height: 1.5; }
    .po-alert.ok { border: 1px solid #bfe0c1; background: #eef8ee; color: #1f5a27; font-weight: 700; }
    .po-alert.bad { border: 1px solid #f0c3bd; background: #fdf0ee; color: #8e2a20; }
    .po-alert ul { margin: 8px 0 0; padding-left: 18px; }

    /* Kartu bagian */
    .po-card { margin-bottom: 16px; border: 1px solid var(--po-line); border-radius: 24px; background: #fff; box-shadow: 0 16px 32px -26px rgba(23,20,14,.55); scroll-margin-top: 96px; }
    .po-card-head { display: flex; align-items: center; gap: 12px; padding: 18px 18px 8px; }
    .po-badge { display: grid; place-items: center; flex: none; width: 42px; height: 42px; border-radius: 14px; background: var(--po-ink); color: var(--po-gold-light); }
    .po-card-head h3 { margin: 0; font: 700 23px/1.15 var(--kf-serif, Georgia, serif); }
    .po-card-head p { margin: 3px 0 0; font-size: 12.5px; line-height: 1.4; color: var(--po-muted); }
    .po-card-body { display: grid; gap: 18px; padding: 14px 18px 20px; }
    details.po-card > summary { list-style: none; cursor: pointer; }
    details.po-card > summary::-webkit-details-marker { display: none; }
    details.po-card > summary .po-card-head { padding-bottom: 18px; }
    details.po-card[open] > summary .po-card-head { padding-bottom: 8px; }
    .po-pill { margin-left: auto; padding: 4px 10px; border-radius: 999px; background: #f4ecd6; color: var(--po-deep); font-size: 11px; font-weight: 800; letter-spacing: .04em; }
    details > summary .po-chev { transition: transform .2s; color: var(--po-muted); }
    details[open] > summary .po-chev { transform: rotate(180deg); }

    /* Form */
    .po-grid { display: grid; gap: 18px; }
    .po-grid.c2 { grid-template-columns: 1fr; }
    .po-grid.item { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px; }
    .po-grid .w2 { grid-column: 1 / -1; }
    .po-grid .w4 { grid-column: 1 / -1; }
    .po-field { display: grid; gap: 7px; min-width: 0; align-content: start; }
    .po-label { display: flex; align-items: center; gap: 4px; font-size: 13px; font-weight: 700; color: #3b362b; }
    .po-req { color: var(--po-danger); }
    .po-label.split { justify-content: space-between; }
    .po-input, .po-select, .po-textarea { display: block; width: 100%; min-height: 52px; padding: 0 14px; border: 1.5px solid var(--po-line); border-radius: 15px; background: var(--po-soft); color: var(--po-ink); font: 500 16px var(--kf-sans, system-ui, sans-serif); outline: none; transition: border-color .2s, box-shadow .2s, background .2s; -webkit-appearance: none; appearance: none; }
    .po-textarea { padding: 13px 14px; min-height: 88px; line-height: 1.45; resize: vertical; }
    .po-input::placeholder, .po-textarea::placeholder { color: #aaa38f; }
    .po-input:focus, .po-select:focus, .po-textarea:focus { border-color: var(--po-gold); background: #fff; box-shadow: 0 0 0 4px rgba(217,173,69,.22); }
    .po-input:user-invalid { border-color: #c9473b; }
    .po-select { padding-right: 40px; background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%238a6414' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E"); background-repeat: no-repeat; background-position: right 12px center; background-size: 18px; }
    .po-page .select2-container { width: 100% !important; }
    .po-page .select2-container--default .select2-selection--single { display: flex; align-items: center; min-height: 52px; border: 1.5px solid var(--po-line); border-radius: 15px; background: var(--po-soft); }
    .po-page .select2-container--default .select2-selection--single .select2-selection__rendered { padding-left: 14px; color: var(--po-ink); font-size: 15px; }
    .po-page .select2-container--default .select2-selection--single .select2-selection__arrow { top: 12px; right: 10px; }
    .po-page .select2-container--default.select2-container--open .select2-selection--single { border-color: var(--po-gold); box-shadow: 0 0 0 4px rgba(217,173,69,.22); }
    .po-page .select2-dropdown { overflow: hidden; border: 1px solid var(--po-line); border-radius: 12px; }
    .po-page .select2-search--dropdown .select2-search__field { padding: 9px 10px; border: 1px solid var(--po-line); border-radius: 8px; outline: none; }
    .po-input[type=number] { -moz-appearance: textfield; }
    .po-input[type=number]::-webkit-outer-spin-button, .po-input[type=number]::-webkit-inner-spin-button { -webkit-appearance: none; margin: 0; }
    .po-help { margin: 0; font-size: 12px; line-height: 1.5; color: var(--po-muted); }
    .po-err { margin: 0; font-size: 12px; font-weight: 700; color: var(--po-danger); }
    .po-affix { position: relative; }
    .po-affix > span { position: absolute; top: 50%; transform: translateY(-50%); font-size: 13px; font-weight: 800; color: var(--po-deep); pointer-events: none; }
    .po-affix.pre > span { left: 14px; }
    .po-affix.pre .po-input { padding-left: 42px; }
    .po-affix.suf > span { right: 14px; }
    .po-affix.suf .po-input { padding-right: 44px; }
    .po-tag { padding: 3px 9px; border-radius: 999px; background: #e8f5e8; color: #1f6a2b; font-size: 11px; font-weight: 800; }

    /* Pencarian customer */
    .po-wrap { position: relative; }
    .po-sugg { position: absolute; z-index: 30; left: 0; right: 0; top: calc(100% + 6px); max-height: 272px; overflow-y: auto; border: 1px solid var(--po-line); border-radius: 18px; background: #fff; box-shadow: 0 26px 44px -20px rgba(23,20,14,.5); }
    .po-sugg button { display: flex; align-items: center; gap: 12px; width: 100%; min-height: 60px; padding: 8px 14px; border: 0; border-bottom: 1px solid #f3edde; background: #fff; text-align: left; cursor: pointer; font-family: inherit; }
    .po-sugg button:last-child { border-bottom: 0; }
    .po-sugg button:hover, .po-sugg button:focus-visible { background: #fff8e4; outline: none; }
    .po-sugg-av { display: grid; place-items: center; flex: none; width: 38px; height: 38px; border-radius: 50%; background: var(--po-metal); font-size: 14px; font-weight: 800; color: #0b0a08; }
    .po-sugg-name { display: block; font-size: 14px; font-weight: 700; color: var(--po-ink); }
    .po-sugg-sub { display: block; margin-top: 2px; font-size: 12px; color: var(--po-muted); }
    .po-sugg-note { padding: 14px; font-size: 13px; line-height: 1.5; color: var(--po-muted); }

    /* Pintasan tanggal */
    .po-quick { display: flex; flex-wrap: wrap; gap: 8px; }
    .po-quick button { min-height: 40px; padding: 0 14px; border: 1.5px solid var(--po-line); border-radius: 999px; background: #fff; color: #4a4538; font: 700 12.5px var(--kf-sans, system-ui, sans-serif); cursor: pointer; transition: .15s; }
    .po-quick button:hover { border-color: var(--po-gold); background: #fffaf0; }
    .po-quick button:active { transform: scale(.95); }

    /* Chip pilihan */
    .po-chips { display: flex; flex-wrap: wrap; gap: 8px; }
    .po-chip { position: relative; display: block; }
    .po-chip input { position: absolute; inset: 0; width: 100%; height: 100%; margin: 0; opacity: 0; cursor: pointer; }
    .po-chip span { display: inline-flex; align-items: center; min-height: 44px; padding: 0 16px; border: 1.5px solid var(--po-line); border-radius: 999px; background: #fff; color: #4a4538; font: 700 13px var(--kf-sans, system-ui, sans-serif); transition: .15s; }
    .po-chip input:checked + span { border-color: var(--po-ink); background: var(--po-ink); color: var(--po-gold-light); }
    .po-chip input:focus-visible + span { outline: 2px solid var(--po-gold); outline-offset: 2px; }

    /* Item pesanan */
    .po-items { display: grid; gap: 14px; }
    .po-item { overflow: hidden; border: 1.5px solid var(--po-line); border-radius: 22px; background: #fffdf8; }
    .po-item-head { display: flex; align-items: center; gap: 4px; padding: 4px 8px 4px 6px; }
    .po-toggle { display: flex; align-items: center; flex: 1; gap: 12px; min-width: 0; min-height: 62px; padding: 6px 8px; border: 0; background: none; text-align: left; font-family: inherit; color: inherit; cursor: pointer; }
    .po-num { display: grid; place-items: center; flex: none; width: 36px; height: 36px; border-radius: 12px; background: var(--po-metal); color: #0b0a08; font-size: 13px; font-weight: 800; }
    .po-item-text { flex: 1; min-width: 0; }
    .po-item-title { display: block; overflow: hidden; font-size: 15px; font-weight: 700; text-overflow: ellipsis; white-space: nowrap; }
    .po-item-text small { display: block; margin-top: 2px; font-size: 12px; color: var(--po-muted); }
    .po-item-text small b { color: var(--po-ink); }
    .po-toggle .po-chev { color: var(--po-muted); transition: transform .2s; }
    .po-item.is-collapsed .po-toggle .po-chev { transform: rotate(-90deg); }
    .po-remove { display: grid; place-items: center; flex: none; width: 46px; height: 46px; border: 0; border-radius: 14px; background: transparent; color: var(--po-danger); cursor: pointer; }
    .po-remove:hover { background: #fdf0ee; }
    .po-item-body { display: grid; gap: 16px; padding: 16px 16px 14px; border-top: 1px dashed var(--po-line); }
    .po-item.is-collapsed .po-item-body { display: none; }
    .po-qtybox { display: grid; grid-template-columns: 44px minmax(0, 1fr) 44px; align-items: stretch; overflow: hidden; border: 1.5px solid var(--po-line); border-radius: 15px; background: var(--po-soft); }
    .po-qtybox:focus-within { border-color: var(--po-gold); box-shadow: 0 0 0 4px rgba(217,173,69,.22); background: #fff; }
    .po-qtybox button { border: 0; background: transparent; color: var(--po-deep); cursor: pointer; display: grid; place-items: center; min-height: 49px; }
    .po-qtybox button:active { background: #f4ecd6; }
    .po-qtybox .po-input { min-height: 49px; padding: 0; border: 0; border-radius: 0; background: transparent; box-shadow: none; text-align: center; font-weight: 700; }
    .po-foot { display: flex; align-items: center; justify-content: space-between; padding-top: 12px; border-top: 1px solid #f0e9d8; font-size: 13px; color: var(--po-muted); }
    .po-foot strong { font: 700 20px var(--kf-serif, Georgia, serif); color: var(--po-ink); }

    /* Ukuran */
    .po-measure { border: 1.5px solid #ecd9a4; border-radius: 18px; background: linear-gradient(180deg, #fffbee, #fff6dc); }
    .po-measure > summary { display: flex; align-items: center; gap: 10px; min-height: 58px; padding: 0 14px; list-style: none; cursor: pointer; font-size: 14px; font-weight: 800; }
    .po-measure > summary::-webkit-details-marker { display: none; }
    .po-measure > summary svg:first-child { color: var(--po-deep); }
    .po-measure > summary .po-chev { margin-left: auto; transition: transform .2s; color: var(--po-deep); }
    .po-measure[open] > summary .po-chev { transform: rotate(180deg); }
    .po-measure-body { display: grid; gap: 16px; padding: 0 14px 16px; }
    .po-mfields { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; }
    .po-mfields:empty { display: none; }
    .po-mfields .po-label { font-size: 12.5px; }

    .po-add { display: flex; align-items: center; justify-content: center; gap: 10px; width: 100%; min-height: 56px; border: 1.5px dashed var(--po-gold); border-radius: 18px; background: #fffaf0; color: #6e4f0c; font: 800 14px var(--kf-sans, system-ui, sans-serif); cursor: pointer; transition: .15s; }
    .po-add:hover { background: #fff3d2; }
    .po-add:active { transform: scale(.98); }

    /* Bilah total */
    .po-bar { position: sticky; z-index: 20; bottom: calc(env(safe-area-inset-bottom, 0px) + 94px); display: flex; align-items: center; gap: 12px; padding: 12px 12px 12px 18px; border: 1px solid rgba(217,173,69,.5); border-radius: 24px; background: rgba(14,12,9,.96); -webkit-backdrop-filter: blur(14px); backdrop-filter: blur(14px); box-shadow: 0 22px 42px -16px rgba(11,10,8,.75); color: #fff; }
    .po-bar-total { flex: 1; min-width: 0; }
    .po-bar-total > span { display: block; font-size: 10px; font-weight: 700; letter-spacing: .18em; text-transform: uppercase; color: var(--po-gold); }
    .po-bar-total strong { display: block; overflow: hidden; font: 700 27px/1.15 var(--kf-serif, Georgia, serif); color: var(--po-gold-light); text-overflow: ellipsis; white-space: nowrap; font-variant-numeric: tabular-nums; }
    .po-bar-total small { display: block; overflow: hidden; font-size: 11px; color: #a89f8a; text-overflow: ellipsis; white-space: nowrap; }
    .po-save { display: flex; align-items: center; gap: 8px; flex: none; min-height: 54px; padding: 0 20px; border: 0; border-radius: 17px; background: var(--po-metal); color: #0b0a08; font: 800 14px var(--kf-sans, system-ui, sans-serif); cursor: pointer; box-shadow: 0 8px 20px -8px rgba(217,173,69,.7); transition: transform .12s, opacity .2s; }
    .po-save:active { transform: scale(.96); }
    .po-save[disabled] { opacity: .65; cursor: wait; }

    .po-page :focus-visible { outline: 2px solid var(--po-gold); outline-offset: 2px; }

    @media (min-width: 640px) {
        .po-grid.c2 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .po-grid .span2 { grid-column: 1 / -1; }
        .po-mfields { grid-template-columns: repeat(3, minmax(0, 1fr)); }
        .po-card-head, .po-card-body { padding-left: 26px; padding-right: 26px; }
        .po-item-body { padding: 18px 22px 16px; }
    }
    @media (min-width: 768px) {
        .po-grid.item { grid-template-columns: repeat(4, minmax(0, 1fr)); }
        .po-grid .w2 { grid-column: span 2; }
        .po-grid .w4 { grid-column: 1 / -1; }
    }
    @media (min-width: 1024px) {
        .po-bar { bottom: 16px; }
    }
    @media (max-width: 380px) {
        .po-save-text { display: none; }
        .po-save { padding: 0 16px; }
    }
    @media (prefers-reduced-motion: reduce) {
        .po-page * { transition: none !important; }
    }

</style>
