<template>
    <div class="mf-page">
        <div class="mf-intro">
            <a :href="routes.index" class="mf-back" aria-label="Kembali ke Data Ukuran">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 19l-7-7 7-7" /></svg>
            </a>
            <div>
                <p class="mf-crumb">Tailoring / Measurement</p>
                <h2>{{ measurement ? 'Perbarui Pengukuran' : 'Catat Ukuran Pelanggan' }}</h2>
            </div>
        </div>

        <div v-if="errors.length" class="mf-alert bad" role="alert">
            <strong>Periksa kembali data pengukuran.</strong>
            <ul>
                <li v-for="(error, index) in errors" :key="index">{{ error }}</li>
            </ul>
        </div>

        <div v-if="!customers.length" class="mf-alert warn">
            Belum ada pelanggan. Tambahkan data pelanggan terlebih dahulu.
            <a :href="routes.customerCreate">Tambah pelanggan</a>
        </div>

        <form :action="formAction" method="POST" id="measurement-form" novalidate @submit="submitForm">
            <input type="hidden" name="_token" :value="csrf">
            <input v-if="formMethod !== 'POST'" type="hidden" name="_method" :value="formMethod">

            <section class="mf-card">
                <div class="mf-card-head">
                    <span class="mf-badge"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM4 21a8 8 0 0116 0" /></svg></span>
                    <div>
                        <h3>Informasi Pengukuran</h3>
                        <p>Pilih pelanggan dan jenis pakaian.</p>
                    </div>
                </div>
                <div class="mf-body">
                    <div class="mf-grid">
                        <div class="mf-field span2">
                            <label for="measurement-customer" class="mf-label">Nama Pelanggan <span class="mf-req">*</span></label>
                            <select id="measurement-customer" name="customer_id" class="mf-select" v-model="form.customer_id" required :disabled="!customers.length">
                                <option value="">Pilih pelanggan</option>
                                <option v-for="customer in customers" :key="customer.id" :value="String(customer.id)">{{ customer.name }}{{ customer.phone ? ' · ' + customer.phone : '' }}</option>
                            </select>
                        </div>

                        <div class="mf-field span2">
                            <span class="mf-label" id="measurement-type-label">Jenis Pengukuran <span class="mf-req">*</span></span>
                            <div class="mf-chips" id="measurement-type" role="radiogroup" aria-labelledby="measurement-type-label">
                                <label v-for="(label, key) in measurementTypes" :key="key" class="mf-chip">
                                    <input type="radio" name="measurement_type" :value="key" v-model="form.measurement_type" required>
                                    <span>{{ label }}</span>
                                </label>
                            </div>
                        </div>

                        <div class="mf-field">
                            <label for="measured-at" class="mf-label">Tanggal Pengukuran <span class="mf-req">*</span></label>
                            <input id="measured-at" name="measured_at" type="date" class="mf-input" v-model="form.measured_at" required>
                        </div>

                        <div class="mf-field">
                            <label for="size-label-custom" class="mf-label">Label Lainnya</label>
                            <input id="size-label-custom" name="size_label_custom" type="text" class="mf-input" maxlength="100" v-model="form.size_label_custom" placeholder="Contoh: Slim Fit" enterkeyhint="next">
                        </div>

                        <div class="mf-field span2">
                            <span class="mf-label" id="size-label-title">Label Ukuran</span>
                            <div class="mf-chips" id="size-label" role="radiogroup" aria-labelledby="size-label-title">
                                <label class="mf-chip">
                                    <input type="radio" name="size_label" value="" v-model="form.size_label">
                                    <span>Tanpa label</span>
                                </label>
                                <label v-for="size in sizeLabels" :key="size" class="mf-chip">
                                    <input type="radio" name="size_label" :value="size" v-model="form.size_label">
                                    <span>{{ size }}</span>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="mf-card">
                <div class="mf-card-head">
                    <span class="mf-badge"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 17L17 3l4 4L7 21zM8 12l2 2M11 9l2 2M14 6l2 2" /></svg></span>
                    <div>
                        <h3>Detail Ukuran</h3>
                        <p>Isi bagian yang diperlukan. Nilai disimpan dalam cm.</p>
                    </div>
                    <span class="mf-pill">{{ progress }}</span>
                </div>
                <div class="mf-body">
                    <div class="mf-fields">
                        <div v-for="field in activeFields" :key="field[0]" class="mf-field">
                            <label :for="'measurement-' + field[0]" class="mf-label">{{ field[1] }}</label>
                            <div class="mf-affix">
                                <input :id="'measurement-' + field[0]" :name="'measurements[' + field[0] + ']'" type="number" class="mf-input" min="0" max="9999" step="0.1" inputmode="decimal" placeholder="0" v-model="form.measurements[field[0]]">
                                <span>cm</span>
                            </div>
                        </div>
                    </div>
                    <div v-if="form.measurement_type === 'custom'">
                        <div class="mf-field">
                            <label for="custom-measurements" class="mf-label">Daftar ukuran custom</label>
                            <textarea id="custom-measurements" name="custom_measurements" class="mf-textarea" rows="5" v-model="form.custom_measurements" placeholder="Contoh:&#10;Panjang gamis: 140 cm&#10;Lebar bawah: 180 cm"></textarea>
                            <p class="mf-help">Satu ukuran per baris.</p>
                        </div>
                    </div>
                </div>
            </section>

            <section class="mf-card">
                <div class="mf-card-head">
                    <span class="mf-badge"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 4h14v16H5zM9 9h6M9 13h6M9 17h3" /></svg></span>
                    <div>
                        <h3>Catatan</h3>
                        <p>Opsional, misalnya preferensi kelonggaran.</p>
                    </div>
                </div>
                <div class="mf-body">
                    <div class="mf-field">
                        <label for="measurement-notes" class="mf-label">Catatan Pengukuran</label>
                        <textarea id="measurement-notes" name="notes" class="mf-textarea" rows="3" maxlength="2000" v-model="form.notes" placeholder="Catatan tambahan atau preferensi kelonggaran..."></textarea>
                    </div>
                </div>
            </section>

            <div class="mf-bar">
                <a :href="routes.index">Batal</a>
                <button type="submit" id="measurement-submit" :disabled="!customers.length || saving">
                    <span>{{ saving ? 'Menyimpan...' : (measurement ? 'Simpan Perubahan' : 'Simpan Ukuran') }}</span>
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5L20 7" /></svg>
                </button>
            </div>
        </form>
    </div>
</template>

<script>
export default
{
    props: {
        measurement: {
            type: Object,
            default: null
        },
        customers: {
            type: Array,
            default: () => []
        },
        measurementTypes: {
            type: Object,
            default: () => ({})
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
        errors: {
            type: Array,
            default: () => []
        },
        old: {
            type: Object,
            default: () => ({})
        },
        routes: {
            type: Object,
            required: true
        }
    },
    data()
    {
        const measurement = this.measurement || {};
        const old = this.old || {};

        return {
            saving: false,
            sizeLabels: ['XS', 'S', 'M', 'L', 'XL', 'XXL', 'XXXL'],
            definitions: {
                baju: [
                    ['lingkar_dada', 'Lingkar Dada'],
                    ['lingkar_pinggang', 'Lingkar Pinggang'],
                    ['lingkar_pinggul', 'Lingkar Pinggul'],
                    ['lebar_bahu', 'Lebar Bahu'],
                    ['panjang_baju', 'Panjang Baju'],
                    ['panjang_lengan', 'Panjang Lengan'],
                    ['lingkar_lengan', 'Lingkar Lengan']
                ],
                celana_rok: [
                    ['lingkar_pinggang', 'Lingkar Pinggang'],
                    ['lingkar_pinggul', 'Lingkar Pinggul'],
                    ['panjang_celana_rok', 'Panjang Celana / Rok'],
                    ['lingkar_paha', 'Lingkar Paha'],
                    ['lingkar_bawah_celana', 'Lingkar Bawah Celana'],
                    ['tinggi_pesak', 'Tinggi Pesak (Celana)']
                ],
                jilbab: [
                    ['lingkar_wajah', 'Lingkar Wajah'],
                    ['panjang_depan', 'Panjang Depan'],
                    ['panjang_belakang', 'Panjang Belakang'],
                    ['lebar_jilbab', 'Lebar Jilbab']
                ],
                custom: []
            },
            form: {
                customer_id: String(old.customer_id || measurement.customer_id || ''),
                measurement_type: old.measurement_type || measurement.measurement_type || 'baju',
                measured_at: old.measured_at || measurement.measured_at || new Date().toISOString().slice(0, 10),
                size_label: old.size_label !== undefined ? old.size_label : (measurement.size_label || ''),
                size_label_custom: old.size_label_custom || measurement.size_label_custom || '',
                measurements: Object.assign({}, measurement.measurements || {}, old.measurements || {}),
                custom_measurements: old.custom_measurements || measurement.custom_measurements || '',
                notes: old.notes || measurement.notes || ''
            }
        };
    },
    computed: {
        activeFields()
        {
            return this.definitions[this.form.measurement_type] || [];
        },
        progress()
        {
            if (!this.activeFields.length) return 'CM';

            const filled = this.activeFields.filter(field =>
                this.form.measurements[field[0]] !== undefined &&
                this.form.measurements[field[0]] !== ''
            ).length;

            return filled + '/' + this.activeFields.length + ' terisi';
        }
    },
    methods: {
        submitForm(event)
        {
            const form = event.target;

            if (!form.checkValidity())
            {
                event.preventDefault();
                form.reportValidity();
                return;
            }

            this.saving = true;
        }
    }
};
</script>
