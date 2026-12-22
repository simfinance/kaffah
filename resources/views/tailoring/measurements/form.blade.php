@extends('layouts.admin')

@section('title', $measurement ? 'Edit Data Ukuran' : 'Catat Ukuran')
@section('page-heading', $measurement ? 'Edit Data Ukuran' : 'Catat Ukuran')

@section('content')
<div id="kf-page">
    <measurement-form-page
        :measurement='@json($measurement ? ["id" => $measurement->id, "customer_id" => $measurement->customer_id, "measurement_type" => $measurement->measurement_type, "size_label" => $measurement->size_label, "size_label_custom" => $measurement->size_label_custom, "measured_at" => $measurement->measured_at, "measurements" => $measurement->measurements, "custom_measurements" => $measurement->custom_measurements, "notes" => $measurement->notes] : null)'
        :customers='@json($customers->map(function ($customer) { return ["id" => $customer->id, "name" => $customer->name, "phone" => $customer->phone]; })->values())'
        :measurement-types='@json($measurementTypes)'
        :form-action='@json($formAction)'
        :form-method='@json($formMethod)'
        :csrf='@json(csrf_token())'
        :errors='@json($errors->all())'
        :old='@json(old())'
        :routes='@json(["index" => route("tailoring.measurements.index"), "customerCreate" => route("tailoring.customers.create")])'
    ></measurement-form-page>
</div>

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
@endsection
