@extends('layouts.admin')

@section('title', $measurement ? 'Edit Data Ukuran' : 'Catat Ukuran')
@section('page-heading', $measurement ? 'Edit Data Ukuran' : 'Catat Ukuran')

@section('content')
<style>
    .measurement-form-page {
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

    .measurement-form-intro {
        margin-bottom: 18px;
    }

    .measurement-form-intro a {
        display: inline-flex;
        gap: 7px;
        margin-bottom: 18px;
        color: var(--po-deep);
        font-size: 13px;
        font-weight: 800;
        text-decoration: none;
    }

    .measurement-form-intro p {
        margin: 0;
        color: var(--po-deep);
        font-size: 11px;
        font-weight: 800;
        letter-spacing: .18em;
        text-transform: uppercase;
    }

    .measurement-form-intro h2 {
        margin: 7px 0 0;
        color: var(--po-ink);
        font: 700 30px/1.1 var(--kf-serif, Georgia, serif);
    }

    .measurement-form-card {
        overflow: hidden;
        border: 1px solid var(--po-line);
        border-radius: 24px;
        background: #fff;
        box-shadow: 0 16px 32px -26px rgba(23, 20, 14, .55);
    }

    .measurement-form-head {
        padding: 20px 20px 12px;
    }

    .measurement-form-head h3 {
        margin: 0;
        color: var(--po-ink);
        font: 700 23px/1.15 var(--kf-serif, Georgia, serif);
    }

    .measurement-form-head p {
        margin: 3px 0 0;
        color: var(--po-muted);
        font-size: 12px;
    }

    .measurement-form-body {
        display: grid;
        gap: 17px;
        padding: 14px 20px 20px;
    }

    .measurement-field {
        display: grid;
        gap: 7px;
    }

    .measurement-field label {
        color: #3b362b;
        font-size: 13px;
        font-weight: 800;
    }

    .measurement-field input,
    .measurement-field select,
    .measurement-field textarea {
        display: block;
        width: 100%;
        min-height: 52px;
        padding: 0 14px;
        border: 1.5px solid var(--po-line);
        border-radius: 15px;
        outline: none;
        background: var(--po-soft);
        color: var(--po-ink);
        font: 500 15px var(--kf-sans, system-ui, sans-serif);
    }

    .measurement-field textarea {
        min-height: 96px;
        padding: 13px 14px;
        line-height: 1.5;
        resize: vertical;
    }

    .measurement-field input:focus,
    .measurement-field select:focus,
    .measurement-field textarea:focus {
        border-color: var(--po-gold);
        background: #fff;
        box-shadow: 0 0 0 4px rgba(217, 173, 69, .22);
    }

    .measurement-field-grid,
    .measurement-dynamic-fields {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
    }

    .measurement-section {
        padding: 16px;
        border: 1px solid var(--po-line);
        border-radius: 18px;
        background: #fffdf8;
    }

    .measurement-section-head {
        display: flex;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 14px;
    }

    .measurement-section-head strong {
        display: block;
        color: var(--po-ink);
        font: 700 19px/1.2 var(--kf-serif, Georgia, serif);
    }

    .measurement-section-head span {
        display: block;
        margin-top: 4px;
        color: var(--po-muted);
        font-size: 11px;
        line-height: 1.5;
    }

    .measurement-unit {
        align-self: flex-start;
        padding: 5px 9px;
        border-radius: 999px;
        background: #f4ecd6;
        color: var(--po-deep);
        font-size: 10px;
        font-weight: 800;
    }

    .measurement-custom-wrap {
        margin-top: 12px;
    }

    .measurement-form-actions {
        display: flex;
        flex-direction: column-reverse;
        gap: 9px;
        padding: 0 20px 20px;
    }

    .measurement-form-actions a,
    .measurement-form-actions button {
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

    .measurement-form-actions a {
        border: 1px solid var(--po-line);
        background: #fff;
        color: var(--po-muted);
    }

    .measurement-form-actions button {
        border: 0;
        background: var(--kf-gold-metal);
        color: #17140e;
    }

    @media (min-width: 640px) {
        .measurement-form-actions {
            flex-direction: row;
            justify-content: flex-end;
        }

        .measurement-form-actions a,
        .measurement-form-actions button {
            min-width: 150px;
        }
    }

    @media (max-width: 420px) {
        .measurement-field-grid,
        .measurement-dynamic-fields {
            grid-template-columns: 1fr;
        }

        .measurement-section {
            padding: 13px;
        }
    }
</style>

<div class="measurement-form-page">
    <div class="measurement-form-intro">
        <a href="{{ route('tailoring.measurements.index') }}">← Kembali ke Data Ukuran</a>
        <p>Tailoring / Measurement</p>
        <h2>{{ $measurement ? 'Perbarui Pengukuran' : 'Catat Ukuran Pelanggan' }}</h2>
    </div>

    @if ($errors->any())
        <div class="mb-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
            <strong>Periksa kembali data pengukuran.</strong>
            <ul class="mt-2 list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if ($customers->isEmpty())
        <div class="mb-4 rounded-xl border border-yellow-200 bg-yellow-50 px-4 py-3 text-sm text-yellow-900">
            Belum ada pelanggan. Tambahkan data pelanggan terlebih dahulu.
            <a href="{{ route('tailoring.customers.create') }}" class="font-bold underline">Tambah pelanggan</a>
        </div>
    @endif

    <form action="{{ $formAction }}" method="POST" class="measurement-form-card" id="measurement-form">
        @csrf
        @if ($formMethod !== 'POST')
            @method($formMethod)
        @endif

        <div class="measurement-form-head">
            <h3>Informasi Pengukuran</h3>
            <p>Pilih pelanggan, jenis pakaian, dan masukkan ukuran dalam sentimeter.</p>
        </div>

        <div class="measurement-form-body">
            <div class="measurement-field">
                <label for="measurement-customer">Nama Pelanggan *</label>
                <select id="measurement-customer" name="customer_id" required {{ $customers->isEmpty() ? 'disabled' : '' }}>
                    <option value="">Pilih pelanggan</option>
                    @foreach ($customers as $customer)
                        <option value="{{ $customer->id }}" {{ (string) old('customer_id', $measurement->customer_id ?? '') === (string) $customer->id ? 'selected' : '' }}>
                            {{ $customer->name }}{{ $customer->phone ? ' · ' . $customer->phone : '' }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="measurement-field-grid">
                <div class="measurement-field">
                    <label for="measurement-type">Jenis Pengukuran *</label>
                    <select id="measurement-type" name="measurement_type" required>
                        @foreach ($measurementTypes as $key => $label)
                            <option value="{{ $key }}" {{ old('measurement_type', $measurement->measurement_type ?? 'baju') === $key ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="measurement-field">
                    <label for="measured-at">Tanggal Pengukuran *</label>
                    <input id="measured-at" name="measured_at" type="date" value="{{ old('measured_at', $measurement->measured_at ?? date('Y-m-d')) }}" required>
                </div>
            </div>

            <div class="measurement-field-grid">
                <div class="measurement-field">
                    <label for="size-label">Label Ukuran</label>
                    <select id="size-label" name="size_label">
                        <option value="">Tanpa label</option>
                        @foreach (['XS', 'S', 'M', 'L', 'XL', 'XXL', 'XXXL'] as $size)
                            <option value="{{ $size }}" {{ old('size_label', $measurement->size_label ?? '') === $size ? 'selected' : '' }}>{{ $size }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="measurement-field">
                    <label for="size-label-custom">Label Lainnya</label>
                    <input id="size-label-custom" name="size_label_custom" type="text" maxlength="100" value="{{ old('size_label_custom', $measurement->size_label_custom ?? '') }}" placeholder="Contoh: Slim Fit">
                </div>
            </div>

            <section class="measurement-section">
                <div class="measurement-section-head">
                    <div>
                        <strong>Detail Ukuran</strong>
                        <span>Isi bagian yang diperlukan. Nilai disimpan dalam cm.</span>
                    </div>
                    <span class="measurement-unit">CM</span>
                </div>
                <div class="measurement-dynamic-fields" id="measurement-fields"></div>
                <div class="measurement-custom-wrap" id="measurement-custom-wrap" hidden>
                    <div class="measurement-field">
                        <label for="custom-measurements">Daftar ukuran custom</label>
                        <textarea id="custom-measurements" name="custom_measurements" rows="5" placeholder="Contoh:&#10;Panjang gamis: 140 cm&#10;Lebar bawah: 180 cm">{{ old('custom_measurements', $measurement->custom_measurements ?? '') }}</textarea>
                    </div>
                </div>
            </section>

            <div class="measurement-field">
                <label for="measurement-notes">Catatan Pengukuran</label>
                <textarea id="measurement-notes" name="notes" rows="3" maxlength="2000" placeholder="Catatan tambahan atau preferensi kelonggaran...">{{ old('notes', $measurement->notes ?? '') }}</textarea>
            </div>
        </div>

        <div class="measurement-form-actions">
            <a href="{{ route('tailoring.measurements.index') }}">Batal</a>
            <button type="submit" {{ $customers->isEmpty() ? 'disabled' : '' }}>{{ $measurement ? 'Simpan Perubahan' : 'Simpan Ukuran' }}</button>
        </div>
    </form>
</div>

<script>
    (function ()
    {
        const typeInput = document.getElementById('measurement-type');
        const fieldsContainer = document.getElementById('measurement-fields');
        const customWrap = document.getElementById('measurement-custom-wrap');

        const measurementTypes = {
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
        };

        const savedValues = @json(old('measurements', $measurement->measurements ?? []));

        function renderMeasurementFields()
        {
            const type = typeInput.value;

            fieldsContainer.innerHTML = '';
            customWrap.hidden = type !== 'custom';

            (measurementTypes[type] || []).forEach(function (field)
            {
                const wrapper = document.createElement('div');
                const label = document.createElement('label');
                const input = document.createElement('input');

                wrapper.className = 'measurement-field';
                label.textContent = field[1];
                label.setAttribute('for', 'measurement-' + field[0]);

                input.type = 'number';
                input.id = 'measurement-' + field[0];
                input.name = 'measurements[' + field[0] + ']';
                input.min = '0';
                input.max = '9999';
                input.step = '0.1';
                input.inputMode = 'decimal';
                input.placeholder = '0';
                input.value = savedValues[field[0]] || '';

                wrapper.appendChild(label);
                wrapper.appendChild(input);
                fieldsContainer.appendChild(wrapper);
            });
        }

        typeInput.addEventListener('change', renderMeasurementFields);
        renderMeasurementFields();
    })();
</script>
@endsection
