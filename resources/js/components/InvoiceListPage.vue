<template>
    <div class="oi-page">
        <div class="oi-intro">
            <div>
                <p class="oi-eyebrow">ORDER MANAGEMENT</p>
                <h2>Daftar Invoice</h2>
                <p>Pilih transaksi buku atau PO jahit untuk melihat dan mengunduh invoice.</p>
            </div>
            <a :href="routes.orders" class="oi-back">Kembali ke Order</a>
        </div>

        <section class="oi-section">
            <div class="oi-section-heading">
                <div>
                    <h3>Invoice Order Buku</h3>
                    <p>{{ bookTotal }} transaksi buku</p>
                </div>
                <a :href="routes.bookCreate" class="oi-create">+ Order Buku</a>
            </div>

            <div class="oi-card">
                <div v-if="!bookOrders.length" class="oi-empty">
                    <h4>Belum ada transaksi buku</h4>
                    <p>Invoice buku akan muncul di sini setelah order dibuat.</p>
                    <a :href="routes.bookCreate">Buat Order Buku</a>
                </div>
                <div v-else>
                    <div class="oi-table-wrap">
                        <table class="oi-table">
                            <thead>
                                <tr>
                                    <th>No. Invoice</th>
                                    <th>Tanggal</th>
                                    <th>Pelanggan</th>
                                    <th class="oi-right">Total</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="order in bookOrders" :key="order.id">
                                    <td>
                                        <strong>{{ order.order_number }}</strong>
                                        <small>Order #{{ order.id }}</small>
                                    </td>
                                    <td>{{ order.order_date }}</td>
                                    <td>
                                        <strong>{{ order.customer_name || 'Pelanggan' }}</strong>
                                        <small>{{ order.customer_phone || '—' }}</small>
                                    </td>
                                    <td class="oi-right oi-amount">{{ formatPrice(Number(order.total_amount) + Number(order.shipping_cost || 0)) }}</td>
                                    <td class="oi-action">
                                        <a :href="routes.show.replace('__TYPE__', 'buku').replace('__ID__', order.id)">Lihat Invoice <span>↗</span></a>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="oi-pagination" v-html="bookPagination"></div>
                </div>
            </div>
        </section>

        <section class="oi-section">
            <div class="oi-section-heading">
                <div>
                    <h3>Invoice PO Jahit</h3>
                    <p>{{ tailoringTotal }} transaksi PO jahit</p>
                </div>
                <a :href="routes.tailoringCreate" class="oi-create">+ Order PO Jahit</a>
            </div>

            <div class="oi-card">
                <div v-if="!tailoringOrders.length" class="oi-empty">
                    <h4>Belum ada transaksi PO jahit</h4>
                    <p>Invoice PO jahit akan muncul di sini setelah order dibuat.</p>
                    <a :href="routes.tailoringCreate">Buat Order PO Jahit</a>
                </div>
                <div v-else>
                    <div class="oi-table-wrap">
                        <table class="oi-table">
                            <thead>
                                <tr>
                                    <th>No. Invoice</th>
                                    <th>Tanggal</th>
                                    <th>Pelanggan</th>
                                    <th class="oi-right">Total</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="order in tailoringOrders" :key="order.id">
                                    <td>
                                        <strong>{{ order.order_number }}</strong>
                                        <small>Order #{{ order.id }}</small>
                                    </td>
                                    <td>{{ order.order_date }}</td>
                                    <td>
                                        <strong>{{ order.customer_name || 'Pelanggan' }}</strong>
                                        <small>{{ order.customer_phone || '—' }}</small>
                                    </td>
                                    <td class="oi-right oi-amount">{{ formatPrice(Number(order.total_amount) + Number(order.shipping_cost || 0)) }}</td>
                                    <td class="oi-action">
                                        <a :href="routes.show.replace('__TYPE__', 'jahit').replace('__ID__', order.id)">Lihat Invoice <span>↗</span></a>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="oi-pagination" v-html="tailoringPagination"></div>
                </div>
            </div>
        </section>
    </div>
</template>

<script>
export default
{
    props: {
        bookOrders: {
            type: Array,
            default: () => []
        },
        tailoringOrders: {
            type: Array,
            default: () => []
        },
        bookTotal: {
            type: Number,
            default: 0
        },
        tailoringTotal: {
            type: Number,
            default: 0
        },
        bookPagination: {
            type: String,
            default: ''
        },
        tailoringPagination: {
            type: String,
            default: ''
        },
        routes: {
            type: Object,
            required: true
        }
    },
    methods: {
        formatPrice(value)
        {
            return 'Rp ' + new Intl.NumberFormat('id-ID').format(value);
        }
    }
};
</script>
