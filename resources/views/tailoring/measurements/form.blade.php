@extends('layouts.admin')

@section('title', $measurement ? 'Edit Data Ukuran' : 'Catat Ukuran')
@section('page-heading', $measurement ? 'Edit Data Ukuran' : 'Catat Ukuran')

@section('content')
<style>
    .mf-page { --mf-gold: var(--kf-gold, #d9ad45); --mf-gold-light: var(--kf-gold-light, #f7e2a0); --mf-deep: var(--kf-gold-deep, #8a6414); --mf-ink: #17140e; --mf-line: #e7dfcd; --mf-soft: #faf6ec; --mf-muted: #7b7566; --mf-metal: var(--kf-gold-metal, linear-gradient(135deg, #fbeab0 0%, #dcb04a 42%, #a87b1c 68%, #f1d27c 100%)); max-width: 48rem; margin: 0 auto; color: var(--mf-ink); font-family: var(--kf-sans, system-ui, sans-serif); }
    .mf-page *, .mf-page *::before, .mf-page *::after { box-sizing: border-box; }
    .mf-page [hidden] { display: none !important; }
    .mf-page svg { width: 20px; height: 20px; flex: none; }

    .mf-intro { display: flex; align-items: center; gap: 14px; margin-bottom: 18px; }
    .mf-back { display: grid; place-items: center; flex: none; width: 46px; height: 46px; border: 1px solid var(--mf-line); border-radius: 15px; background: #fff; color: var(--mf-ink); transition: border-color .2s, transform .12s; }
    .mf-back:hover { border-color: var(--mf-gold); }
    .mf-back:active { transform: scale(.94); }
    .mf-crumb { margin: 0; color: var(--mf-deep); font-size: 11px; font-weight: 800; letter-spacing: .18em; text-transform: uppercase; }
    .mf-intro h2 { margin: 4px 0 0; font: 700 28px/1.1 var(--kf-serif, Georgia, serif); }

    .mf-alert { margin-bottom: 16px; padding: 14px 16px; border-radius: 16px; font-size: 14px; line-height: 1.5; }
    .mf-alert.bad { border: 1px solid #f0c3bd; background: #fdf0ee; color: #8e2a20; }
    .mf-alert.warn { border: 1px solid #ecd9a4; background: #fff8e0; color: #6e4f0c; }
    .mf-alert ul { margin: 8px 0 0; padding-left: 18px; }
    .mf-alert a { font-weight: 800; text-decoration: underline; }

    .mf-card { margin-bottom: 16px; border: 1px solid var(--mf-line); border-radius: 24px; background: #fff; box-shadow: 0 16px 32px -26px rgba(23,20,14,.55); }
    .mf-card-head { display: flex; align-items: center; gap: 12px; padding: 18px 18px 6px; }
    .mf-badge { display: grid; place-items: center; flex: none; width: 42px; height: 42px; border-radius: 14px; background: var(--mf-ink); color: var(--mf-gold-light); }
    .mf-card-head h3 { margin: 0; font: 700 23px/1.15 var(--kf-serif, Georgia, serif); }
    .mf-card-head p { margin: 3px 0 0; color: var(--mf-muted); font-size: 12.5px; line-height: 1.4; }
    .mf-pill { margin-left: auto; padding: 5px 11px; border-radius: 999px; background: #f4ecd6; color: var(--mf-deep); font-size: 11px; font-weight: 800; white-space: nowrap; }
    .mf-body { display: grid; gap: 18px; padding: 14px 18px 20px; }

    .mf-field { display: grid; gap: 7px; min-width: 0; align-content: start; }
    .mf-label { color: #3b362b; font-size: 13px; font-weight: 700; }
    .mf-req { color: #b4322a; }
    .mf-input, .mf-select, .mf-textarea { display: block; width: 100%; min-height: 52px; padding: 0 14px; border: 1.5px solid var(--mf-line); border-radius: 15px; outline: none; background: var(--mf-soft); color: var(--mf-ink); font: 500 16px var(--kf-sans, system-ui, sans-serif); -webkit-appearance: none; appearance: none; transition: border-color .2s, box-shadow .2s, background .2s; }
    .mf-textarea { min-height: 96px; padding: 13px 14px; line-height: 1.5; resize: vertical; }
    .mf-input::placeholder, .mf-textarea::placeholder { color: #aaa38f; }
    .mf-input:focus, .mf-select:focus, .mf-textarea:focus { border-color: var(--mf-gold); background: #fff; box-shadow: 0 0 0 4px rgba(217,173,69,.22); }
    .mf-select { padding-right: 40px; background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%238a6414' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E"); background-repeat: no-repeat; background-position: right 12px center; background-size: 18px; }
    .mf-select:disabled, .mf-input:disabled { opacity: .6; }
    .mf-input[type=number] { -moz-appearance: textfield; }
    .mf-input[type=number]::-webkit-outer-spin-button, .mf-input[type=number]::-webkit-inner-spin-button { -webkit-appearance: none; margin: 0; }
    .mf-help { margin: 0; color: var(--mf-muted); font-size: 12px; line-height: 1.5; }

    .mf-grid { display: grid; grid-template-columns: 1fr; gap: 18px; }
    .mf-fields { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; }
    .mf-fields:empty { display: none; }
    .mf-affix { position: relative; }
    .mf-affix > span { position: absolute; top: 50%; right: 14px; transform: translateY(-50%); color: var(--mf-deep); font-size: 13px; font-weight: 800; pointer-events: none; }
    .mf-affix .mf-input { padding-right: 44px; }
    .mf-fields .mf-label { font-size: 12.5px; }

    .mf-chips { display: flex; flex-wrap: wrap; gap: 8px; }
    .mf-chip { position: relative; display: block; }
    .mf-chip input { position: absolute; inset: 0; width: 100%; height: 100%; margin: 0; opacity: 0; cursor: pointer; }
    .mf-chip span { display: inline-flex; align-items: center; min-height: 46px; padding: 0 18px; border: 1.5px solid var(--mf-line); border-radius: 999px; background: #fff; color: #4a4538; font: 700 13px var(--kf-sans, system-ui, sans-serif); transition: .15s; }
    .mf-chip input:checked + span { border-color: var(--mf-ink); background: var(--mf-ink); color: var(--mf-gold-light); }
    .mf-chip input:focus-visible + span { outline: 2px solid var(--mf-gold); outline-offset: 2px; }

    .mf-bar { position: sticky; z-index: 20; bottom: calc(env(safe-area-inset-bottom, 0px) + 94px); display: flex; gap: 10px; padding: 10px; border: 1px solid rgba(217,173,69,.5); border-radius: 24px; background: rgba(14,12,9,.96); -webkit-backdrop-filter: blur(14px); backdrop-filter: blur(14px); box-shadow: 0 22px 42px -16px rgba(11,10,8,.75); }
    .mf-bar a, .mf-bar button { display: inline-flex; align-items: center; justify-content: center; gap: 8px; min-height: 54px; border-radius: 17px; font: 800 14px var(--kf-sans, system-ui, sans-serif); text-decoration: none; cursor: pointer; }
    .mf-bar a { flex: 0 0 auto; padding: 0 20px; border: 1px solid rgba(247,226,160,.3); background: transparent; color: var(--mf-gold-light); }
    .mf-bar button { flex: 1; border: 0; background: var(--mf-metal); color: #0b0a08; box-shadow: 0 8px 20px -8px rgba(217,173,69,.7); transition: transform .12s, opacity .2s; }
    .mf-bar button:active { transform: scale(.97); }
    .mf-bar button:disabled { opacity: .55; cursor: not-allowed; }

    .mf-page :focus-visible { outline: 2px solid var(--mf-gold); outline-offset: 2px; }

    @media (min-width: 640px) {
        .mf-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .mf-grid .span2 { grid-column: 1 / -1; }
        .mf-fields { grid-template-columns: repeat(3, minmax(0, 1fr)); }
        .mf-card-head, .mf-body { padding-left: 26px; padding-right: 26px; }
        .mf-bar { justify-content: flex-end; }
        .mf-bar button { flex: 0 0 auto; min-width: 220px; }
    }
    @media (min-width: 1024px) { .mf-bar { bottom: 16px; } }
    @media (prefers-reduced-motion: reduce) { .mf-page * { transition: none !important; } }
</style>

<div class="mf-page">
    <div class="mf-intro">
        <a href="{{ route('tailoring.measurements.index') }}" class="mf-back" aria-label="Kembali ke Data Ukuran">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 19l-7-7 7-7" /></svg>
        </a>
        <div>
            <p class="mf-crumb">Tailoring / Measurement</p>
            <h2>{{ $measurement ? 'Perbarui Pengukuran' : 'Catat Ukuran Pelanggan' }}</h2>
        </div>
    </div>

    @if ($errors->any())
        <div class="mf-alert bad" role="alert">
            <strong>Periksa kembali data pengukuran.</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if ($customers->isEmpty())
        <div class="mf-alert warn">
            Belum ada pelanggan. Tambahkan data pelanggan terlebih dahulu.
            <a href="{{ route('tailoring.customers.create') }}">Tambah pelanggan</a>
        </div>
    @endif

    <form action="{{ $formAction }}" method="POST" id="measurement-form" novalidate>
        @csrf
        @if ($formMethod !== 'POST')
            @method($formMethod)
        @endif

        {{-- 1. Pelanggan dan jenis --}}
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
                        <select id="measurement-customer" name="customer_id" class="mf-select" required {{ $customers->isEmpty() ? 'disabled' : '' }}>
                            <option value="">Pilih pelanggan</option>
                            @foreach ($customers as $customer)
                                <option value="{{ $customer->id }}" {{ (string) old('customer_id', $measurement->customer_id ?? '') === (string) $customer->id ? 'selected' : '' }}>
                                    {{ $customer->name }}{{ $customer->phone ? ' · ' . $customer->phone : '' }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mf-field span2">
                        <span class="mf-label" id="measurement-type-label">Jenis Pengukuran <span class="mf-req">*</span></span>
                        <div class="mf-chips" id="measurement-type" role="radiogroup" aria-labelledby="measurement-type-label">
                            @foreach ($measurementTypes as $key => $label)
                                <label class="mf-chip">
                                    <input type="radio" name="measurement_type" value="{{ $key }}" {{ old('measurement_type', $measurement->measurement_type ?? 'baju') === $key ? 'checked' : '' }} required>
                                    <span>{{ $label }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <div class="mf-field">
                        <label for="measured-at" class="mf-label">Tanggal Pengukuran <span class="mf-req">*</span></label>
                        <input id="measured-at" name="measured_at" type="date" class="mf-input" value="{{ old('measured_at', $measurement->measured_at ?? date('Y-m-d')) }}" required>
                    </div>

                    <div class="mf-field">
                        <label for="size-label-custom" class="mf-label">Label Lainnya</label>
                        <input id="size-label-custom" name="size_label_custom" type="text" class="mf-input" maxlength="100" value="{{ old('size_label_custom', $measurement->size_label_custom ?? '') }}" placeholder="Contoh: Slim Fit" enterkeyhint="next">
                    </div>

                    <div class="mf-field span2">
                        <span class="mf-label" id="size-label-title">Label Ukuran</span>
                        <div class="mf-chips" id="size-label" role="radiogroup" aria-labelledby="size-label-title">
                            <label class="mf-chip">
                                <input type="radio" name="size_label" value="" {{ old('size_label', $measurement->size_label ?? '') === '' ? 'checked' : '' }}>
                                <span>Tanpa label</span>
                            </label>
                            @foreach (['XS', 'S', 'M', 'L', 'XL', 'XXL', 'XXXL'] as $size)
                                <label class="mf-chip">
                                    <input type="radio" name="size_label" value="{{ $size }}" {{ old('size_label', $measurement->size_label ?? '') === $size ? 'checked' : '' }}>
                                    <span>{{ $size }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- 2. Detail ukuran --}}
        <section class="mf-card">
            <div class="mf-card-head">
                <span class="mf-badge"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 17L17 3l4 4L7 21zM8 12l2 2M11 9l2 2M14 6l2 2" /></svg></span>
                <div>
                    <h3>Detail Ukuran</h3>
                    <p>Isi bagian yang diperlukan. Nilai disimpan dalam cm.</p>
                </div>
                <span class="mf-pill" id="measurement-progress">CM</span>
            </div>
            <div class="mf-body">
                <div class="mf-fields" id="measurement-fields"></div>
                <div id="measurement-custom-wrap" hidden>
                    <div class="mf-field">
                        <label for="custom-measurements" class="mf-label">Daftar ukuran custom</label>
                        <textarea id="custom-measurements" name="custom_measurements" class="mf-textarea" rows="5" placeholder="Contoh:&#10;Panjang gamis: 140 cm&#10;Lebar bawah: 180 cm">{{ old('custom_measurements', $measurement->custom_measurements ?? '') }}</textarea>
                        <p class="mf-help">Satu ukuran per baris.</p>
                    </div>
                </div>
            </div>
        </section>

        {{-- 3. Catatan --}}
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
                    <textarea id="measurement-notes" name="notes" class="mf-textarea" rows="3" maxlength="2000" placeholder="Catatan tambahan atau preferensi kelonggaran...">{{ old('notes', $measurement->notes ?? '') }}</textarea>
                </div>
            </div>
        </section>

        <div class="mf-bar">
            <a href="{{ route('tailoring.measurements.index') }}">Batal</a>
            <button type="submit" id="measurement-submit" {{ $customers->isEmpty() ? 'disabled' : '' }}>
                <span id="measurement-submit-text">{{ $measurement ? 'Simpan Perubahan' : 'Simpan Ukuran' }}</span>
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5L20 7" /></svg>
            </button>
        </div>
    </form>
</div>

<script>
    (function ()
    {
        const form = document.getElementById('measurement-form');
        const typeGroup = document.getElementById('measurement-type');
        const fieldsContainer = document.getElementById('measurement-fields');
        const customWrap = document.getElementById('measurement-custom-wrap');
        const progress = document.getElementById('measurement-progress');
        const submitButton = document.getElementById('measurement-submit');
        const submitText = document.getElementById('measurement-submit-text');
        const initialText = submitText.textContent;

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

        // Nilai disimpan per kolom, jadi tidak hilang saat jenis pengukuran diganti.
        const values = Object.assign({}, @json(old('measurements', $measurement->measurements ?? [])));

        function currentType()
        {
            const checked = typeGroup.querySelector('input[type=radio]:checked');

            return checked ? checked.value : 'baju';
        }

        function updateProgress()
        {
            const fields = measurementTypes[currentType()] || [];

            if (!fields.length)
            {
                progress.textContent = 'CM';
                return;
            }

            const filled = fields.filter(function (field) { return values[field[0]] !== undefined && values[field[0]] !== ''; }).length;
            progress.textContent = filled + '/' + fields.length + ' terisi';
        }

        function renderMeasurementFields()
        {
            const type = currentType();

            fieldsContainer.innerHTML = '';
            customWrap.hidden = type !== 'custom';

            (measurementTypes[type] || []).forEach(function (field)
            {
                const wrapper = document.createElement('div');
                const label = document.createElement('label');
                const box = document.createElement('div');
                const input = document.createElement('input');
                const unit = document.createElement('span');

                wrapper.className = 'mf-field';
                label.className = 'mf-label';
                label.textContent = field[1];
                label.setAttribute('for', 'measurement-' + field[0]);

                box.className = 'mf-affix';
                unit.textContent = 'cm';

                input.type = 'number';
                input.id = 'measurement-' + field[0];
                input.name = 'measurements[' + field[0] + ']';
                input.className = 'mf-input';
                input.min = '0';
                input.max = '9999';
                input.step = '0.1';
                input.inputMode = 'decimal';
                input.placeholder = '0';
                input.value = values[field[0]] || '';
                input.dataset.key = field[0];

                box.appendChild(input);
                box.appendChild(unit);
                wrapper.appendChild(label);
                wrapper.appendChild(box);
                fieldsContainer.appendChild(wrapper);
            });

            updateProgress();
        }

        typeGroup.addEventListener('change', renderMeasurementFields);

        fieldsContainer.addEventListener('input', function (event)
        {
            if (event.target.dataset.key)
            {
                values[event.target.dataset.key] = event.target.value;
                updateProgress();
            }
        });

        // Pilih isi kolom angka saat fokus supaya mudah diganti.
        fieldsContainer.addEventListener('focusin', function (event)
        {
            const target = event.target;

            if (target.value !== '') { setTimeout(function () { target.select(); }, 0); }
        });

        // Enter pindah ke kolom berikutnya, bukan langsung menyimpan.
        form.addEventListener('keydown', function (event)
        {
            const target = event.target;

            if (event.key !== 'Enter' || !target.matches('input:not([type=radio]):not([type=submit])')) { return; }

            event.preventDefault();

            const fields = Array.from(form.querySelectorAll('input:not([type=hidden]):not([type=radio]), select, textarea'))
                .filter(function (field) { return field.offsetParent !== null && !field.disabled; });
            const next = fields[fields.indexOf(target) + 1];

            if (next) { next.focus(); }
        });

        form.addEventListener('submit', function (event)
        {
            if (!form.checkValidity())
            {
                event.preventDefault();
                form.reportValidity();
                return;
            }

            submitButton.disabled = true;
            submitText.textContent = 'Menyimpan...';
        });

        window.addEventListener('pageshow', function ()
        {
            submitButton.disabled = {{ $customers->isEmpty() ? 'true' : 'false' }};
            submitText.textContent = initialText;
        });

        renderMeasurementFields();
    })();
</script>
@endsection