<template>
    <div class="iv-page">
        <div v-if="success" class="iv-success">{{ success }}</div>

        <section id="iv-content" ref="invoice" class="iv-paper">
            <header class="iv-brand">
                <img :src="logoUrl" alt="Kaffah Hijab">
                <div>
                    <span>KAFFAH STORE</span>
                    <small>BE A KAFFAH MOSLEM</small>
                </div>
            </header>

            <div class="iv-rule"></div>

            <div class="iv-meta">
                <div>
                    <span>Tanggal Invoice {{ invoice.order_date }}</span>
                    <span>Invoice #{{ invoice.order_number }}</span>
                </div>
                <address>
                    <strong>{{ invoice.customer_name || 'Pelanggan' }}</strong>
                    <span>{{ invoice.customer_address || 'Alamat tidak tersedia' }}</span>
                    <span>{{ invoice.customer_phone || 'Nomor telepon tidak tersedia' }}</span>
                </address>
            </div>

            <div class="iv-table-wrap">
                <table class="iv-table">
                    <colgroup>
                        <col class="iv-col-product">
                        <col class="iv-col-code">
                        <col class="iv-col-price">
                        <col class="iv-col-qty">
                        <col class="iv-col-amount">
                    </colgroup>
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th>Kode</th>
                            <th class="iv-right">Harga</th>
                            <th class="iv-center">Qty</th>
                            <th class="iv-right">Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="item in items" :key="item.id">
                            <td><strong>{{ item.product_name }}</strong></td>
                            <td>{{ item.product_code || '—' }}</td>
                            <td class="iv-right">{{ formatPrice(item.price) }}</td>
                            <td class="iv-center">{{ formatNumber(item.qty) }}</td>
                            <td class="iv-right">{{ formatPrice(item.subtotal === null ? item.total : item.subtotal) }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="iv-summary">
                <div class="iv-payment">
                    <strong>Informasi Pembayaran</strong>
                    <template v-if="bankAccounts.length">
                        <p class="iv-payment-note">Silakan transfer ke salah satu rekening resmi Kaffah Store berikut:</p>
                        <p v-if="invoice.expedition" class="iv-payment-note">Ekspedisi: {{ invoice.expedition }}</p>
                        <div class="iv-bank-list">
                            <div v-for="account in bankAccounts" :key="account.id" class="iv-bank">
                                <strong>{{ account.bank_name }}</strong>
                                <span class="iv-bank-number">{{ account.account_number }}</span>
                                <span>a.n. {{ account.account_holder }}</span>
                            </div>
                        </div>
                    </template>
                    <p v-else class="iv-payment-note">Belum ada rekening aktif. Silakan hubungi admin Kaffah Store dengan menyertakan nomor invoice.</p>
                </div>

                <div class="iv-total">
                    <div><span>Total Order</span><strong>{{ formatPrice(invoice.total_amount) }}</strong></div>
                    <div v-if="invoice.invoice_type === 'jahit' && invoice.discount_total > 0"><span>Diskon</span><strong>{{ formatPrice(invoice.discount_total) }}</strong></div>
                    <div v-if="invoice.shipping_cost > 0"><span>Ongkos Kirim</span><strong>{{ formatPrice(invoice.shipping_cost) }}</strong></div>
                    <div class="iv-grand"><span>Total Tagihan</span><strong>{{ formatPrice(invoice.grand_total) }}</strong></div>
                </div>
            </div>

            <footer class="iv-footer">
                <span>Terima kasih telah berbelanja di Kaffah Store.</span>
                <small>{{ invoice.order_number }} · Kaffah Store</small>
            </footer>
        </section>

        <div class="iv-toolbar">
            <a :href="routes.index" class="iv-back">← Daftar Invoice</a>
            <div class="iv-toolbar-actions">
                <button ref="whatsappButton" type="button" class="iv-whatsapp" :disabled="sharing" @click="shareInvoice">
                    {{ sharing ? 'Menyiapkan gambar...' : 'Kirim via WhatsApp ↗' }}
                </button>
                <button ref="downloadButton" type="button" class="iv-download" :disabled="downloading" @click="downloadInvoice">
                    {{ downloading ? 'Menyiapkan...' : 'Unduh Invoice ↓' }}
                </button>
            </div>
        </div>
    </div>
</template>

<script>
export default
{
    props: {
        invoice: {
            type: Object,
            required: true
        },
        items: {
            type: Array,
            default: () => []
        },
        bankAccounts: {
            type: Array,
            default: () => []
        },
        success: {
            type: String,
            default: ''
        },
        logoUrl: {
            type: String,
            required: true
        },
        routes: {
            type: Object,
            required: true
        },
        customerPhone: {
            type: String,
            default: ''
        },
        whatsappMessage: {
            type: String,
            default: ''
        }
    },
    data()
    {
        return {
            downloading: false,
            sharing: false
        };
    },
    methods: {
        formatPrice(value)
        {
            return 'Rp ' + new Intl.NumberFormat('id-ID').format(Number(value || 0));
        },
        formatNumber(value)
        {
            return new Intl.NumberFormat('id-ID').format(Number(value || 0));
        },
        async createInvoiceBlob()
        {
            if (!window.htmlToImage)
            {
                throw new Error('Library gambar invoice belum tersedia.');
            }

            return await window.htmlToImage.toBlob(this.$refs.invoice, {
                quality: 0.98,
                pixelRatio: 2,
                backgroundColor: '#ffffff',
                width: this.$refs.invoice.offsetWidth,
                height: this.$refs.invoice.scrollHeight,
                style: {
                    overflow: 'visible'
                }
            });
        },
        downloadBlob(blob)
        {
            const url = URL.createObjectURL(blob);
            const link = document.createElement('a');

            link.download = 'invoice_' + this.invoice.order_number + '.jpeg';
            link.href = url;
            link.click();

            URL.revokeObjectURL(url);
        },
        async downloadInvoice()
        {
            this.downloading = true;

            try
            {
                const blob = await this.createInvoiceBlob();
                this.downloadBlob(blob);
            }
            catch (error)
            {
                console.error('Gagal mengunduh invoice:', error);
                window.alert('Invoice gagal diunduh. Silakan coba kembali.');
            }
            finally
            {
                this.downloading = false;
            }
        },
        async shareInvoice()
        {
            this.sharing = true;

            try
            {
                const blob = await this.createInvoiceBlob();
                const file = new File([blob], 'invoice_' + this.invoice.order_number + '.jpeg', {
                    type: 'image/jpeg'
                });
                const shareData = {
                    files: [file],
                    title: 'Invoice Kaffah Store',
                    text: this.whatsappMessage
                };

                if (navigator.canShare && navigator.canShare({ files: [file] }) && navigator.share)
                {
                    await navigator.share(shareData);
                    return;
                }

                this.downloadBlob(blob);

                const phone = this.customerPhone.startsWith('0')
                    ? '62' + this.customerPhone.substring(1)
                    : this.customerPhone;
                const whatsappUrl = phone
                    ? 'https://wa.me/' + phone + '?text=' + encodeURIComponent(this.whatsappMessage)
                    : 'https://wa.me/?text=' + encodeURIComponent(this.whatsappMessage);

                window.open(whatsappUrl, '_blank', 'noopener');
                window.alert('Gambar invoice sudah diunduh. Lampirkan file JPEG tersebut di WhatsApp sebelum mengirim pesan.');
            }
            catch (error)
            {
                if (error.name !== 'AbortError')
                {
                    console.error('Gagal membagikan invoice:', error);
                    window.alert('Invoice gagal disiapkan untuk WhatsApp. Silakan coba kembali.');
                }
            }
            finally
            {
                this.sharing = false;
            }
        }
    }
};
</script>
