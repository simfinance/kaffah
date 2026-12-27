<template>
    <div class="ob-page">
        <div class="ob-intro">
            <div>
                <p class="ob-eyebrow">BOOK STORE / CHECKOUT</p>
                <h2>Pesan Buku</h2>
                <p>Pilih buku yang tersedia di katalog, masukkan jumlah, lalu lanjutkan checkout.</p>
            </div>
            <a :href="routes.orders" class="ob-back">Kembali ke Order</a>
        </div>

        <div v-if="errors.length" class="ob-alert">
            <strong>Pesanan belum dapat disimpan:</strong>
            <ul>
                <li v-for="(error, index) in errors" :key="index">{{ error }}</li>
            </ul>
        </div>

        <div v-if="!products.length" class="ob-empty">
            <div class="ob-empty-icon">▤</div>
            <h3>Belum ada buku yang bisa dipesan</h3>
            <p>Tambahkan dan tayangkan produk dengan jenis katalog Buku serta harga yang valid terlebih dahulu.</p>
            <a :href="routes.catalog">Buka Pengelolaan Katalog</a>
        </div>

        <div v-else class="ob-layout">
            <section class="ob-products">
                <div class="ob-section-head">
                    <div>
                        <span>ETALASE BUKU</span>
                        <h3>Pilih Produk</h3>
                    </div>
                    <small>{{ products.length }} buku tersedia</small>
                </div>

                <div class="ob-grid">
                    <article v-for="product in products" :key="product.id" class="ob-product">
                        <div class="ob-cover">
                            <img v-if="product.cover_image" :src="product.cover_image" :alt="product.name" loading="lazy">
                            <span v-else>Sampul Buku</span>
                        </div>
                        <div class="ob-product-body">
                            <p class="ob-category">{{ product.category || 'BUKU' }}</p>
                            <h4>{{ product.name }}</h4>
                            <p v-if="product.product_code" class="ob-code">{{ product.product_code }}</p>
                            <p v-if="product.description" class="ob-description">{{ product.description }}</p>
                            <strong class="ob-price">{{ formatPrice(product.price) }}</strong>
                            <div class="ob-add-row">
                                <label class="sr-only" :for="'qty-' + product.id">Jumlah {{ product.name }}</label>
                                <input :id="'qty-' + product.id" v-model.number="quantities[product.id]" class="ob-qty" type="number" min="1" max="999" inputmode="numeric">
                                <button type="button" class="ob-add" @click="addProduct(product)">Tambah</button>
                            </div>
                        </div>
                    </article>
                </div>
            </section>

            <aside class="ob-checkout">
                <div class="ob-cart-card">
                    <div class="ob-cart-heading">
                        <div>
                            <span>RINGKASAN</span>
                            <h3>Keranjang</h3>
                        </div>
                        <b>{{ totalQty }} item</b>
                    </div>

                    <div class="ob-cart-items">
                        <p v-if="!cart.length" class="ob-cart-empty">Belum ada buku di keranjang. Tambahkan produk dari etalase.</p>
                        <div v-for="item in cart" :key="item.id" class="ob-cart-line">
                            <strong>{{ item.name }}</strong>
                            <small>{{ item.qty }} × {{ formatPrice(item.price) }} · {{ formatPrice(item.qty * item.price) }}</small>
                            <button type="button" @click="removeProduct(item.id)">Hapus</button>
                        </div>
                    </div>

                    <div class="ob-total">
                        <span>Total Pesanan</span>
                        <strong>{{ formatPrice(totalAmount) }}</strong>
                    </div>
                </div>

                <form ref="checkoutForm" class="ob-customer-card" method="POST" :action="routes.store" @submit="submitOrder">
                    <input type="hidden" name="_token" :value="csrf">
                    <input type="hidden" name="order_date" :value="orderDate">
                    <template v-for="(item, index) in cart">
                        <input :key="'id-' + item.id" type="hidden" :name="'items[' + index + '][product_id]'" :value="item.id">
                        <input :key="'qty-' + item.id" type="hidden" :name="'items[' + index + '][qty]'" :value="item.qty">
                    </template>

                    <div class="ob-customer-heading">
                        <span>CHECKOUT</span>
                        <h3>Data Pelanggan</h3>
                        <p>Isi data penerima untuk menyimpan order buku.</p>
                    </div>

                    <div class="ob-field ob-customer-autocomplete">
                        <label for="ob-customer-name"><span>Nama pelanggan <i>*</i></span></label>
                        <input id="ob-customer-name" type="text" name="customer_name" v-model="customer.name" placeholder="Ketik nama atau nomor WhatsApp" required maxlength="255" autocomplete="off" @input="searchCustomers" @keydown.esc="suggestions = []">
                        <input type="hidden" name="customer_id" :value="customer.id">
                        <div class="ob-customer-suggestions" role="listbox" v-if="suggestionMessage || suggestions.length">
                            <div v-if="suggestionMessage" class="ob-suggestion-note">{{ suggestionMessage }}</div>
                            <button v-for="item in suggestions" :key="item.id" type="button" role="option" @click="selectCustomer(item)">
                                <span class="ob-suggestion-avatar">{{ initial(item.name) }}</span>
                                <span>
                                    <span class="ob-suggestion-name">{{ item.name }}</span>
                                    <span class="ob-suggestion-detail">{{ item.phone || 'Nomor WhatsApp belum tersedia' }}</span>
                                </span>
                            </button>
                        </div>
                        <small>{{ customerHint }}</small>
                    </div>

                    <label class="ob-field">
                        <span>Nomor WhatsApp <i>*</i></span>
                        <input id="ob-customer-phone" type="tel" name="customer_phone" v-model="customer.phone" placeholder="08xxxxxxxxxx" required maxlength="30">
                    </label>

                    <label class="ob-field">
                        <span>Alamat pengiriman <i>*</i></span>
                        <textarea id="ob-customer-address" name="customer_address" rows="3" v-model="customer.address" placeholder="Alamat lengkap penerima" required></textarea>
                    </label>

                    <div class="ob-shipping-fields">
                        <label class="ob-field">
                            <span>Ekspedisi</span>
                            <select name="expedition" ref="expeditionSelect" v-model="expedition">
                                <option value="">Tidak menggunakan ekspedisi</option>
                                <option v-for="item in expeditions" :key="item" :value="item">{{ item }}</option>
                            </select>
                        </label>
                        <label class="ob-field">
                            <span>Ongkos kirim (input manual)</span>
                            <div class="ob-shipping-input">
                                <span>Rp</span>
                                <input type="number" name="shipping_cost" min="0" step="1" inputmode="numeric" v-model="shippingCost">
                            </div>
                        </label>
                    </div>

                    <button id="ob-submit" class="ob-submit" type="submit" :disabled="!cart.length || saving">
                        {{ saving ? 'Menyimpan...' : 'Checkout Pesanan' }}
                        <span aria-hidden="true">→</span>
                    </button>
                    <p class="ob-note">Harga diambil dari katalog saat pesanan disimpan. Produk yang tidak lagi tayang tidak dapat dipesan.</p>
                </form>
            </aside>
        </div>
    </div>
</template>

<script>
export default
{
    props: {
        products: {
            type: Array,
            default: () => []
        },
        expeditions: {
            type: Array,
            default: () => []
        },
        csrf: {
            type: String,
            required: true
        },
        orderDate: {
            type: String,
            required: true
        },
        routes: {
            type: Object,
            required: true
        },
        errors: {
            type: Array,
            default: () => []
        },
        old: {
            type: Object,
            default: () => ({})
        }
    },
    data()
    {
        return {
            cart: [],
            quantities: {},
            customer: {
                id: this.old.customer_id || '',
                name: this.old.customer_name || '',
                phone: this.old.customer_phone || '',
                address: this.old.customer_address || ''
            },
            customerHint: 'Ketik minimal 2 karakter untuk mencari pelanggan terdaftar.',
            suggestions: [],
            suggestionMessage: '',
            searchTimer: null,
            searchToken: 0,
            expedition: this.old.expedition || '',
            shippingCost: this.old.shipping_cost || 0,
            saving: false
        };
    },
    computed: {
        totalQty()
        {
            return this.cart.reduce((sum, item) => sum + item.qty, 0);
        },
        totalAmount()
        {
            return this.cart.reduce((sum, item) => sum + (item.price * item.qty), 0);
        }
    },
    mounted()
    {
        this.products.forEach(product =>
        {
            this.$set(this.quantities, product.id, 1);
        });

        if (window.jQuery && window.jQuery.fn.select2)
        {
            const select = window.jQuery(this.$refs.expeditionSelect);

            select.select2({
                placeholder: 'Pilih ekspedisi',
                allowClear: true,
                width: '100%'
            });

            select.on('change', () =>
            {
                this.expedition = select.val() || '';
            });
        }
    },
    beforeDestroy()
    {
        clearTimeout(this.searchTimer);

        if (window.jQuery && window.jQuery.fn.select2 && this.$refs.expeditionSelect)
        {
            window.jQuery(this.$refs.expeditionSelect).select2('destroy');
        }
    },
    methods: {
        formatPrice(value)
        {
            return new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                maximumFractionDigits: 0
            }).format(Number(value || 0));
        },
        initial(name)
        {
            return (name || '?').trim().charAt(0).toUpperCase();
        },
        addProduct(product)
        {
            const quantity = Math.max(1, Math.min(999, parseInt(this.quantities[product.id], 10) || 1));
            const existing = this.cart.find(item => String(item.id) === String(product.id));

            if (existing)
            {
                existing.qty = Math.min(999, existing.qty + quantity);
            }
            else
            {
                this.cart.push({
                    id: product.id,
                    name: product.name,
                    price: Number(product.price),
                    qty: quantity
                });
            }

            this.quantities[product.id] = 1;
        },
        removeProduct(id)
        {
            this.cart = this.cart.filter(item => String(item.id) !== String(id));
        },
        async searchCustomers()
        {
            this.customer.id = '';
            this.customerHint = 'Ketik minimal 2 karakter untuk mencari pelanggan terdaftar.';
            this.suggestions = [];
            clearTimeout(this.searchTimer);

            const query = this.customer.name.trim();

            if (query.length < 2)
            {
                this.searchToken++;
                this.suggestionMessage = '';
                return;
            }

            const token = ++this.searchToken;
            this.suggestionMessage = 'Mencari pelanggan...';

            this.searchTimer = setTimeout(async () =>
            {
                try
                {
                    const response = await fetch(this.routes.customerSuggestions + '?q=' + encodeURIComponent(query), {
                        headers: {
                            'Accept': 'application/json'
                        },
                        credentials: 'same-origin'
                    });

                    if (!response.ok) throw new Error('Gagal mencari pelanggan.');

                    const customers = await response.json();
                    if (token !== this.searchToken) return;

                    this.suggestions = customers;
                    this.suggestionMessage = customers.length ? '' : 'Pelanggan belum ditemukan. Data baru akan dibuat saat checkout.';
                }
                catch (error)
                {
                    if (token === this.searchToken) this.suggestionMessage = 'Pencarian pelanggan gagal. Coba lagi.';
                }
            }, 250);
        },
        selectCustomer(customer)
        {
            this.customer.id = customer.id;
            this.customer.name = customer.name;
            this.customer.phone = customer.phone || '';
            this.customer.address = customer.address || '';
            this.customerHint = 'Pelanggan terdaftar dipilih. Data tidak akan dibuat ulang.';
            this.suggestions = [];
            this.suggestionMessage = '';
        },
        submitOrder(event)
        {
            if (!this.cart.length)
            {
                event.preventDefault();

                if (window.Swal)
                {
                    window.Swal.fire({
                        icon: 'warning',
                        title: 'Keranjang masih kosong',
                        text: 'Tambahkan minimal satu buku ke keranjang.',
                        confirmButtonText: 'Mengerti',
                        heightAuto: false
                    });
                }

                return;
            }

            this.saving = true;
        }
    }
};
</script>

<style>
    .ob-page {
        --ob-ink: #211d15;
        --ob-muted: #817b6e;
        --ob-line: #e8e0d0;
        --ob-gold: #d9ad45;
        --ob-deep: #8a6414;
        color: var(--ob-ink);
        font-family: var(--kf-sans, system-ui, sans-serif);
    }

    .ob-page *,
    .ob-page *::before,
    .ob-page *::after {
        box-sizing: border-box;
    }

    .ob-intro {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 14px;
        margin-bottom: 22px;
    }

    .ob-eyebrow {
        margin: 0;
        color: var(--ob-deep);
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .2em;
    }

    .ob-intro h2 {
        margin: 7px 0 4px;
        font-family: var(--kf-serif);
        font-size: 34px;
        font-weight: 700;
    }

    .ob-intro p:last-child {
        margin: 0;
        color: var(--ob-muted);
        font-size: 13px;
        line-height: 1.6;
    }

    .ob-back {
        flex: none;
        padding: 11px 14px;
        border: 1px solid var(--ob-line);
        border-radius: 13px;
        background: #fff;
        color: var(--ob-deep);
        font-size: 11px;
        font-weight: 800;
        text-decoration: none;
    }

    .ob-alert {
        margin-bottom: 18px;
        padding: 14px 16px;
        border: 1px solid #f0c3bd;
        border-radius: 16px;
        background: #fdf0ee;
        color: #8e2a20;
        font-size: 13px;
    }

    .ob-alert ul {
        margin: 7px 0 0;
        padding-left: 18px;
    }

    .ob-layout {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 340px;
        align-items: start;
        gap: 20px;
    }

    .ob-section-head,
    .ob-cart-heading {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 14px;
    }

    .ob-section-head span,
    .ob-cart-heading span,
    .ob-customer-heading > span {
        color: var(--ob-deep);
        font-size: 9px;
        font-weight: 800;
        letter-spacing: .18em;
    }

    .ob-section-head h3,
    .ob-cart-heading h3,
    .ob-customer-heading h3 {
        margin: 4px 0 0;
        font-family: var(--kf-serif);
        font-size: 25px;
        font-weight: 700;
    }

    .ob-section-head small,
    .ob-cart-heading b {
        color: var(--ob-muted);
        font-size: 11px;
        font-weight: 700;
    }

    .ob-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px;
    }

    .ob-product {
        overflow: hidden;
        border: 1px solid var(--ob-line);
        border-radius: 18px;
        background: #fff;
        box-shadow: 0 8px 20px rgba(45, 37, 22, .04);
    }

    .ob-cover {
        display: grid;
        place-items: center;
        height: 190px;
        overflow: hidden;
        background: #f1ecdf;
        color: #9b927f;
        font-family: var(--kf-serif);
        font-size: 20px;
    }

    .ob-cover img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .ob-product-body {
        padding: 13px;
    }

    .ob-category {
        margin: 0 0 5px;
        color: var(--ob-deep);
        font-size: 8px;
        font-weight: 800;
        letter-spacing: .15em;
    }

    .ob-product h4 {
        min-height: 38px;
        margin: 0;
        font-size: 13px;
        font-weight: 800;
        line-height: 1.45;
    }

    .ob-code {
        margin: 4px 0 0;
        color: #a29a89;
        font-size: 10px;
    }

    .ob-description {
        min-height: 34px;
        margin: 7px 0 0;
        color: var(--ob-muted);
        font-size: 10px;
        line-height: 1.55;
    }

    .ob-price {
        display: block;
        margin-top: 10px;
        color: var(--ob-deep);
        font-size: 15px;
        font-weight: 800;
    }

    .ob-add-row {
        display: flex;
        gap: 7px;
        margin-top: 11px;
    }

    .ob-qty {
        width: 58px;
        min-width: 0;
        height: 39px;
        padding: 0 7px;
        border: 1px solid var(--ob-line);
        border-radius: 10px;
        background: #faf7ef;
        color: var(--ob-ink);
        font: 700 13px var(--kf-sans);
        text-align: center;
    }

    .ob-add {
        flex: 1;
        min-width: 0;
        border: 0;
        border-radius: 10px;
        background: #211d15;
        color: #f7e2a0;
        font: 800 11px var(--kf-sans);
        cursor: pointer;
    }

    .ob-add:active,
    .ob-submit:active {
        transform: scale(.98);
    }

    .ob-checkout {
        position: sticky;
        top: 18px;
        display: grid;
        gap: 14px;
    }

    .ob-cart-card,
    .ob-customer-card {
        padding: 18px;
        border: 1px solid var(--ob-line);
        border-radius: 20px;
        background: #fff;
        box-shadow: 0 10px 25px rgba(45, 37, 22, .05);
    }

    .ob-cart-heading {
        align-items: center;
        margin-bottom: 12px;
    }

    .ob-cart-items {
        display: grid;
        gap: 10px;
    }

    .ob-cart-empty {
        margin: 0;
        padding: 15px 10px;
        border: 1px dashed var(--ob-line);
        border-radius: 13px;
        color: var(--ob-muted);
        font-size: 11px;
        line-height: 1.6;
        text-align: center;
    }

    .ob-cart-line {
        display: grid;
        grid-template-columns: minmax(0, 1fr) auto;
        gap: 4px 8px;
        padding-bottom: 10px;
        border-bottom: 1px solid #f1ecdf;
    }

    .ob-cart-line strong {
        font-size: 11px;
    }

    .ob-cart-line small {
        color: var(--ob-muted);
        font-size: 10px;
    }

    .ob-cart-line button {
        grid-row: span 2;
        align-self: center;
        padding: 6px 8px;
        border: 0;
        border-radius: 8px;
        background: #fdf0ee;
        color: #a53229;
        font-size: 10px;
        font-weight: 800;
        cursor: pointer;
    }

    .ob-total {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        margin-top: 13px;
        padding-top: 13px;
        border-top: 1px solid var(--ob-line);
        font-size: 12px;
        font-weight: 700;
    }

    .ob-total strong {
        color: var(--ob-deep);
        font-size: 17px;
    }

    .ob-customer-heading {
        margin-bottom: 14px;
    }

    .ob-customer-heading p {
        margin: 5px 0 0;
        color: var(--ob-muted);
        font-size: 11px;
        line-height: 1.5;
    }

    .ob-field {
        display: grid;
        gap: 6px;
        margin-bottom: 12px;
    }

    .ob-field span {
        font-size: 11px;
        font-weight: 800;
    }

    .ob-field i {
        color: #b4322a;
        font-style: normal;
    }

    .ob-field input,
    .ob-field textarea,
    .ob-field select {
        width: 100%;
        min-height: 43px;
        padding: 10px 12px;
        border: 1px solid var(--ob-line);
        border-radius: 11px;
        background: #faf7ef;
        color: var(--ob-ink);
        font: 500 12px var(--kf-sans);
        outline: none;
    }

    .ob-field textarea {
        min-height: 82px;
        resize: vertical;
    }

    .ob-customer-autocomplete {
        position: relative;
    }

    .ob-customer-autocomplete label span {
        font-size: 11px;
        font-weight: 800;
    }

    .ob-customer-autocomplete small {
        color: var(--ob-muted);
        font-size: 9px;
        line-height: 1.5;
    }

    .ob-customer-suggestions {
        position: absolute;
        z-index: 25;
        top: calc(100% - 2px);
        left: 0;
        right: 0;
        max-height: 240px;
        overflow-y: auto;
        border: 1px solid var(--ob-line);
        border-radius: 13px;
        background: #fff;
        box-shadow: 0 18px 35px rgba(33, 29, 21, .16);
    }

    .ob-customer-suggestions button {
        display: flex;
        align-items: center;
        gap: 10px;
        width: 100%;
        padding: 11px 12px;
        border: 0;
        border-bottom: 1px solid #f1ecdf;
        background: #fff;
        text-align: left;
        cursor: pointer;
    }

    .ob-customer-suggestions button:last-child {
        border-bottom: 0;
    }

    .ob-customer-suggestions button:hover {
        background: #fff8e4;
    }

    .ob-suggestion-avatar {
        display: grid;
        place-items: center;
        flex: none;
        width: 34px;
        height: 34px;
        border-radius: 50%;
        background: linear-gradient(135deg, #fbeab0, #dcb04a);
        color: #211d15;
        font-size: 13px;
        font-weight: 800;
    }

    .ob-suggestion-name {
        display: block;
        color: var(--ob-ink);
        font-size: 11px;
        font-weight: 800;
    }

    .ob-suggestion-detail {
        display: block;
        margin-top: 2px;
        color: var(--ob-muted);
        font-size: 9px;
    }

    .ob-suggestion-note {
        padding: 12px;
        color: var(--ob-muted);
        font-size: 10px;
        line-height: 1.5;
    }

    .ob-shipping-fields {
        display: grid;
        grid-template-columns: 1fr;
        gap: 0;
        margin-top: 12px;
        padding-top: 13px;
        border-top: 1px solid var(--ob-line);
    }

    .ob-shipping-input {
        display: flex;
        align-items: center;
        min-height: 43px;
        padding-left: 12px;
        border: 1px solid var(--ob-line);
        border-radius: 11px;
        background: #faf7ef;
        color: var(--ob-muted);
        font-size: 11px;
        font-weight: 800;
    }

    .ob-shipping-input input {
        border: 0;
        background: transparent;
        box-shadow: none;
    }

    .ob-page .select2-container {
        width: 100% !important;
    }

    .ob-page .select2-container--default .select2-selection--single {
        display: flex;
        align-items: center;
        min-height: 43px;
        border: 1px solid var(--ob-line);
        border-radius: 11px;
        background: #faf7ef;
    }

    .ob-page .select2-container--default .select2-selection--single .select2-selection__rendered {
        padding-left: 12px;
        color: var(--ob-ink);
        font-size: 12px;
    }

    .ob-page .select2-container--default .select2-selection--single .select2-selection__arrow {
        top: 8px;
        right: 7px;
    }

    .ob-page .select2-container--default.select2-container--open .select2-selection--single {
        border-color: var(--ob-gold);
        box-shadow: 0 0 0 3px rgba(217, 173, 69, .16);
    }

    .ob-page .select2-dropdown {
        overflow: hidden;
        border: 1px solid var(--ob-line);
        border-radius: 11px;
    }

    .ob-page .select2-search--dropdown .select2-search__field {
        padding: 8px 10px;
        border: 1px solid var(--ob-line);
        border-radius: 8px;
        outline: none;
    }

    .ob-field input:focus,
    .ob-field textarea:focus {
        border-color: var(--ob-gold);
        box-shadow: 0 0 0 3px rgba(217, 173, 69, .16);
    }

    .ob-submit {
        display: flex;
        align-items: center;
        justify-content: space-between;
        width: 100%;
        min-height: 49px;
        padding: 0 16px;
        border: 0;
        border-radius: 13px;
        background: linear-gradient(135deg, #fbeab0, #dcb04a 55%, #a87b1c);
        color: #211d15;
        font: 800 12px var(--kf-sans);
        cursor: pointer;
        transition: transform .15s, opacity .15s;
    }

    .ob-submit:disabled {
        opacity: .45;
        cursor: not-allowed;
    }

    .ob-note {
        margin: 10px 0 0;
        color: #9a9384;
        font-size: 9px;
        line-height: 1.6;
    }

    .ob-empty {
        padding: 48px 22px;
        border: 1px dashed #d8cba9;
        border-radius: 22px;
        background: #fffaf0;
        text-align: center;
    }

    .ob-empty-icon {
        color: var(--ob-deep);
        font-size: 34px;
    }

    .ob-empty h3 {
        margin: 10px 0 6px;
        font-family: var(--kf-serif);
        font-size: 25px;
    }

    .ob-empty p {
        max-width: 440px;
        margin: 0 auto 16px;
        color: var(--ob-muted);
        font-size: 12px;
        line-height: 1.6;
    }

    .ob-empty a {
        display: inline-flex;
        padding: 10px 14px;
        border-radius: 11px;
        background: #211d15;
        color: #f7e2a0;
        font-size: 11px;
        font-weight: 800;
        text-decoration: none;
    }

    @media (max-width: 960px) {
        .ob-layout {
            grid-template-columns: minmax(0, 1fr) 300px;
        }
    }

    @media (max-width: 760px) {
        .ob-layout {
            grid-template-columns: 1fr;
        }

        .ob-checkout {
            position: static;
            grid-row: 1;
        }
    }

    @media (max-width: 480px) {
        .ob-intro h2 {
            font-size: 29px;
        }

        .ob-grid {
            gap: 9px;
        }

        .ob-cover {
            height: 145px;
        }

        .ob-product-body {
            padding: 10px;
        }

        .ob-product h4 {
            font-size: 12px;
        }

        .ob-qty {
            width: 49px;
        }

        .ob-add {
            font-size: 10px;
        }
    }
</style>
