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

<style>
    .iv-page {
        max-width: 920px;
        margin: 0 auto;
        color: #211d15;
        font-family: var(--kf-sans, system-ui, sans-serif);
    }

    .iv-success {
        margin-bottom: 14px;
        padding: 12px 15px;
        border: 1px solid #bfe0c1;
        border-radius: 12px;
        background: #eef8ee;
        color: #1f5a27;
        font-size: 12px;
        font-weight: 700;
    }

    .iv-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 16px;
    }

    .iv-back,
    .iv-download {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 43px;
        padding: 0 15px;
        border-radius: 12px;
        font-size: 11px;
        font-weight: 800;
        text-decoration: none;
        cursor: pointer;
    }

    .iv-back {
        border: 1px solid #e8e0d0;
        background: #fff;
        color: #8a6414;
    }

    .iv-download {
        border: 0;
        background: linear-gradient(135deg, #fbeab0, #dcb04a 55%, #a87b1c);
        color: #211d15;
    }

    .iv-toolbar-actions {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
    }

    .iv-whatsapp {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 43px;
        padding: 0 15px;
        border: 0;
        border-radius: 12px;
        background: #168b50;
        color: #fff;
        font-size: 11px;
        font-weight: 800;
        cursor: pointer;
    }

    .iv-whatsapp:disabled,
    .iv-download:disabled {
        opacity: .6;
        cursor: wait;
    }

    @media (max-width: 620px) {
        .iv-toolbar {
            align-items: stretch;
            flex-direction: column;
        }

        .iv-toolbar-actions {
            display: grid;
            grid-template-columns: 1fr;
        }
    }

    .iv-paper {
        width: 100%;
        padding: 38px 42px;
        border: 1px solid #e9e1d1;
        border-radius: 8px;
        background: #fff;
        box-shadow: 0 18px 50px rgba(35, 29, 17, .08);
        box-sizing: border-box;
    }

    .iv-brand {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 13px;
        margin-bottom: 25px;
        text-align: left;
    }

    .iv-brand img {
        width: 74px;
        height: 74px;
        object-fit: contain;
    }

    .iv-brand span,
    .iv-brand small {
        display: block;
    }

    .iv-brand span {
        font-family: var(--kf-serif);
        font-size: 28px;
        font-weight: 700;
        letter-spacing: .08em;
    }

    .iv-brand small {
        margin-top: 2px;
        color: #8a6414;
        font-size: 8px;
        font-weight: 800;
        letter-spacing: .25em;
    }

    .iv-rule {
        height: 2px;
        margin-bottom: 22px;
        background: linear-gradient(90deg, #211d15, #d9ad45, #211d15);
    }

    .iv-meta {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 22px;
        margin-bottom: 25px;
        font-size: 11px;
    }

    .iv-meta div,
    .iv-meta address {
        display: grid;
        align-content: start;
        gap: 6px;
        min-width: 0;
    }

    .iv-meta address {
        font-style: normal;
    }

    .iv-meta strong {
        color: #211d15;
        font-weight: 800;
    }

    .iv-meta span {
        color: #6f695d;
        line-height: 1.5;
        overflow-wrap: anywhere;
    }

    .iv-table-wrap {
        width: 100%;
        overflow: visible;
    }

    .iv-table {
        width: 100%;
        table-layout: fixed;
        border-collapse: collapse;
        font-size: 10px;
    }

    .iv-col-product {
        width: 30%;
    }

    .iv-col-code {
        width: 18%;
    }

    .iv-col-price {
        width: 20%;
    }

    .iv-col-qty {
        width: 8%;
    }

    .iv-col-amount {
        width: 24%;
    }

    .iv-table th {
        padding: 11px 8px;
        background: #f5f0e5;
        color: #514833;
        font-size: 9px;
        font-weight: 800;
        text-align: left;
        overflow-wrap: anywhere;
    }

    .iv-table td {
        padding: 12px 8px;
        border-bottom: 1px solid #eee8db;
        color: #5f594d;
        line-height: 1.5;
        overflow-wrap: anywhere;
        vertical-align: top;
    }

    .iv-table td strong {
        color: #211d15;
    }

    .iv-right {
        text-align: right !important;
    }

    .iv-center {
        text-align: center !important;
    }

    .iv-summary {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 28px;
        margin-top: 26px;
        font-size: 10px;
    }

    .iv-payment strong {
        font-size: 11px;
    }

    .iv-payment-note {
        margin: 8px 0 10px;
        color: #777064;
        line-height: 1.7;
    }

    .iv-bank-list {
        display: grid;
        gap: 8px;
    }

    .iv-bank {
        display: grid;
        gap: 3px;
        padding: 9px 10px;
        border: 1px solid #eee8db;
        border-radius: 8px;
        background: #fcfaf5;
        color: #6f695d;
        line-height: 1.5;
        overflow-wrap: anywhere;
    }

    .iv-bank strong {
        color: #8a6414;
        font-size: 10px;
    }

    .iv-bank-number {
        color: #211d15;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: .03em;
    }

    .iv-total {
        display: grid;
        align-content: start;
        gap: 12px;
    }

    .iv-total div {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }

    .iv-total span {
        color: #6f695d;
    }

    .iv-total strong {
        color: #211d15;
        text-align: right;
        overflow-wrap: anywhere;
    }

    .iv-grand {
        padding-top: 12px;
        border-top: 1px solid #d9ad45;
        font-size: 12px;
    }

    .iv-grand strong {
        color: #8a6414;
        font-size: 14px;
    }

    .iv-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-top: 34px;
        padding-top: 14px;
        border-top: 1px solid #eee8db;
        color: #8b8475;
        font-size: 9px;
    }

    .iv-footer small {
        font-size: 8px;
    }

    @media (max-width: 620px) {
        .iv-paper {
            padding: 24px 14px;
        }

        .iv-meta,
        .iv-summary {
            grid-template-columns: 1fr;
        }

        .iv-meta {
            gap: 14px;
        }

        .iv-brand img {
            width: 58px;
            height: 58px;
        }

        .iv-brand span {
            font-size: 23px;
        }

        .iv-table {
            font-size: 8px;
        }

        .iv-table th {
            padding: 8px 4px;
            font-size: 7px;
        }

        .iv-table td {
            padding: 9px 4px;
        }

        .iv-footer {
            align-items: flex-start;
            flex-direction: column;
        }
    }
</style>
