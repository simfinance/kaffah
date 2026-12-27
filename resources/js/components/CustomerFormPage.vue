<template>
    <div class="customer-form-page">
        <div class="customer-form-intro">
            <a :href="routes.index">
                <span aria-hidden="true">←</span>
                Kembali ke Data Pelanggan
            </a>
            <p>Tailoring / Customer</p>
            <h2>{{ customer ? 'Perbarui Data Pelanggan' : 'Pelanggan Baru' }}</h2>
        </div>

        <div v-if="errors.length" class="mb-4 p-4 text-sm text-red-800 bg-red-50 border border-red-200 rounded-xl">
            <strong>Periksa kembali data yang diinput.</strong>
            <ul class="mt-2 pl-5 list-disc">
                <li v-for="(error, index) in errors" :key="index">{{ error }}</li>
            </ul>
        </div>

        <form :action="formAction" method="POST" class="customer-form-card">
            <input type="hidden" name="_token" :value="csrf">
            <input v-if="formMethod !== 'POST'" type="hidden" name="_method" :value="formMethod">

            <div class="customer-form-head">
                <span class="customer-form-icon">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM4 21a8 8 0 0116 0" />
                    </svg>
                </span>
                <div>
                    <h3>Informasi Customer</h3>
                    <p>Isi identitas dan informasi kontak pelanggan.</p>
                </div>
            </div>

            <div class="customer-form-body">
                <div class="customer-field">
                    <label for="customer-name">Nama Pelanggan *</label>
                    <input id="customer-name" name="name" type="text" maxlength="255" v-model="form.name" placeholder="Nama lengkap pelanggan" autocomplete="name" required>
                    <span v-if="fieldErrors.name" class="customer-form-error">{{ fieldErrors.name }}</span>
                </div>

                <div class="customer-field">
                    <label for="customer-phone">Nomor HP</label>
                    <input id="customer-phone" name="phone" type="tel" inputmode="tel" maxlength="30" v-model="form.phone" placeholder="08xxxxxxxxxx" autocomplete="tel">
                    <small>Gunakan nomor yang dapat dihubungi untuk konfirmasi pesanan.</small>
                    <span v-if="fieldErrors.phone" class="customer-form-error">{{ fieldErrors.phone }}</span>
                </div>

                <div class="customer-field">
                    <label for="customer-address">Alamat</label>
                    <textarea id="customer-address" name="address" rows="3" v-model="form.address" placeholder="Alamat lengkap pelanggan" autocomplete="street-address"></textarea>
                    <span v-if="fieldErrors.address" class="customer-form-error">{{ fieldErrors.address }}</span>
                </div>
            </div>

            <div class="customer-form-actions">
                <a :href="routes.index">Batal</a>
                <button type="submit" :disabled="saving">{{ saving ? 'Menyimpan...' : (customer ? 'Simpan Perubahan' : 'Simpan Pelanggan') }}</button>
            </div>
        </form>
    </div>
</template>

<script>
export default
{
    props: {
        customer: {
            type: Object,
            default: null
        },
        formAction: {
            type: String,
            required: true
        },
        formMethod: {
            type: String,
            default: 'POST'
        },
        csrf: {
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
        fieldErrors: {
            type: Object,
            default: () => ({})
        },
        old: {
            type: Object,
            default: () => ({})
        }
    },
    data()
    {
        return {
            saving: false,
            form: {
                name: this.old.name || (this.customer && this.customer.name) || '',
                phone: this.old.phone || (this.customer && this.customer.phone) || '',
                address: this.old.address || (this.customer && this.customer.address) || ''
            }
        };
    },
    mounted()
    {
        const form = this.$el.querySelector('form');

        form.addEventListener('submit', () =>
        {
            this.saving = true;
        });
    }
};
</script>

<style>
    .customer-form-page {
        --po-gold: var(--kf-gold, #d9ad45);
        --po-gold-light: var(--kf-gold-light, #f7e2a0);
        --po-deep: var(--kf-gold-deep, #8a6414);
        --po-ink: #17140e;
        --po-line: #e7dfcd;
        --po-soft: #faf6ec;
        --po-muted: #7b7566;
        max-width: 48rem;
        margin: 0 auto;
        color: var(--po-ink);
        font-family: var(--kf-sans, system-ui, sans-serif);
    }

    .customer-form-page *,
    .customer-form-page *::before,
    .customer-form-page *::after {
        box-sizing: border-box;
    }

    .customer-form-intro {
        margin-bottom: 18px;
    }

    .customer-form-intro a {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        margin-bottom: 18px;
        color: var(--po-deep);
        font-size: 13px;
        font-weight: 800;
        text-decoration: none;
    }

    .customer-form-intro p {
        margin: 0;
        color: var(--po-deep);
        font-size: 11px;
        font-weight: 800;
        letter-spacing: .18em;
        text-transform: uppercase;
    }

    .customer-form-intro h2 {
        margin: 7px 0 0;
        color: var(--po-ink);
        font: 700 30px/1.1 var(--kf-serif, Georgia, serif);
    }

    .customer-form-card {
        overflow: hidden;
        border: 1px solid var(--po-line);
        border-radius: 24px;
        background: #fff;
        box-shadow: 0 16px 32px -26px rgba(23, 20, 14, .55);
    }

    .customer-form-head {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 20px 20px 12px;
    }

    .customer-form-icon {
        display: grid;
        place-items: center;
        flex: none;
        width: 44px;
        height: 44px;
        border-radius: 15px;
        background: var(--po-ink);
        color: var(--po-gold-light);
    }

    .customer-form-icon svg {
        width: 22px;
        height: 22px;
    }

    .customer-form-head h3 {
        margin: 0;
        color: var(--po-ink);
        font: 700 23px/1.15 var(--kf-serif, Georgia, serif);
    }

    .customer-form-head p {
        margin: 3px 0 0;
        color: var(--po-muted);
        font-size: 12px;
    }

    .customer-form-body {
        display: grid;
        gap: 18px;
        padding: 14px 20px 20px;
    }

    .customer-field {
        display: grid;
        gap: 7px;
    }

    .customer-field label {
        color: #3b362b;
        font-size: 13px;
        font-weight: 800;
    }

    .customer-field input,
    .customer-field textarea {
        display: block;
        width: 100%;
        min-height: 52px;
        padding: 0 14px;
        border: 1.5px solid var(--po-line);
        border-radius: 15px;
        outline: none;
        background: var(--po-soft);
        color: var(--po-ink);
        font: 500 16px var(--kf-sans, system-ui, sans-serif);
        transition: border-color .2s, box-shadow .2s, background .2s;
    }

    .customer-field textarea {
        min-height: 110px;
        padding: 13px 14px;
        line-height: 1.5;
        resize: vertical;
    }

    .customer-field input:focus,
    .customer-field textarea:focus {
        border-color: var(--po-gold);
        background: #fff;
        box-shadow: 0 0 0 4px rgba(217, 173, 69, .22);
    }

    .customer-field small {
        color: var(--po-muted);
        font-size: 11px;
        line-height: 1.5;
    }

    .customer-form-error {
        color: #b4322a;
        font-size: 12px;
        font-weight: 700;
    }

    .customer-form-actions {
        display: flex;
        flex-direction: column-reverse;
        gap: 9px;
        padding: 0 20px 20px;
    }

    .customer-form-actions a,
    .customer-form-actions button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 52px;
        padding: 0 18px;
        border-radius: 15px;
        font-size: 13px;
        font-weight: 800;
        text-decoration: none;
    }

    .customer-form-actions a {
        border: 1px solid var(--po-line);
        background: #fff;
        color: var(--po-muted);
    }

    .customer-form-actions button {
        border: 0;
        background: var(--kf-gold-metal);
        color: #17140e;
        box-shadow: 0 8px 20px -8px rgba(217, 173, 69, .7);
    }

    @media (min-width: 640px) {
        .customer-form-actions {
            flex-direction: row;
            justify-content: flex-end;
        }

        .customer-form-actions a,
        .customer-form-actions button {
            min-width: 150px;
        }
    }
</style>
