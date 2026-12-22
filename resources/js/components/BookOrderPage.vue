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
