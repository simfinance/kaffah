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
