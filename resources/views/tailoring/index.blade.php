@extends('layouts.admin')

@section('title', 'Tailoring')
@section('page-heading', 'Tailoring')

@section('content')
<div id="kf-page">
    <tailoring-menu
        :routes='@json(['po' => route('tailoring.po.create'), 'customers' => route('tailoring.customers.index'), 'measurements' => route('tailoring.measurements.index'), 'production' => route('tailoring.production.index')])'
        logo-url="{{ asset('images/kaffah_hijab.png') }}"
    ></tailoring-menu>
</div>

<style>
    .kf-tailoring {
        color: #242018;
    }

    .kf-tailoring-intro {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: space-between;
        min-height: 190px;
        overflow: hidden;
        padding: 30px 32px;
        border: 1px solid rgba(217, 173, 69, .32);
        border-radius: 24px;
        background:
            radial-gradient(circle at 88% 18%, rgba(217, 173, 69, .18), transparent 30%),
            linear-gradient(120deg, #17140f 0%, #242018 100%);
        box-shadow: 0 16px 36px rgba(28, 23, 14, .12);
    }

    .kf-tailoring-intro::after {
        position: absolute;
        right: 100px;
        bottom: -115px;
        width: 260px;
        height: 260px;
        border: 1px solid rgba(247, 226, 160, .12);
        border-radius: 50%;
        content: "";
    }

    .kf-tailoring-eyebrow,
    .kf-tailoring-overline {
        margin: 0;
        color: #d9ad45;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .28em;
    }

    .kf-tailoring-intro h2 {
        margin: 10px 0 7px;
        color: #f7f3ea;
        font-family: var(--kf-serif);
        font-size: clamp(30px, 5vw, 42px);
        font-weight: 700;
        line-height: 1.05;
    }

    .kf-tailoring-description {
        max-width: 440px;
        margin: 0;
        color: #c4bcaa;
        font-size: 13px;
        line-height: 1.8;
    }

    .kf-tailoring-seal {
        position: relative;
        z-index: 1;
        display: block;
        flex: none;
        width: 250px;
        max-width: 34%;
        height: auto;
        margin-left: 24px;
    }

    .kf-tailoring-seal img {
        display: block;
        width: 100%;
        height: auto;
        object-fit: contain;
    }

    .kf-tailoring-section-heading {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        margin: 34px 2px 17px;
    }

    .kf-tailoring-section-heading h3 {
        margin: 5px 0 0;
        color: #29251d;
        font-family: var(--kf-serif);
        font-size: 28px;
        font-weight: 700;
    }

    .kf-tailoring-count {
        padding: 7px 11px;
        border: 1px solid rgba(138, 100, 20, .2);
        border-radius: 20px;
        color: #80611f;
        font-size: 9px;
        font-weight: 800;
        letter-spacing: .12em;
    }

    .kf-tailoring-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px;
    }

    .kf-tailoring-card {
        position: relative;
        display: flex;
        min-width: 0;
        min-height: 224px;
        flex-direction: column;
        justify-content: space-between;
        overflow: hidden;
        padding: 18px;
        border: 1px solid #e9e1d1;
        border-radius: 20px;
        background: linear-gradient(145deg, #fffefa 0%, #f5f0e5 100%);
        box-shadow: 0 8px 22px rgba(45, 37, 22, .045);
        color: inherit;
        text-decoration: none;
        transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease;
    }

    .kf-tailoring-card::after {
        position: absolute;
        right: -35px;
        bottom: -48px;
        width: 112px;
        height: 112px;
        border: 1px solid rgba(181, 139, 48, .1);
        border-radius: 50%;
        content: "";
        pointer-events: none;
    }

    .kf-tailoring-card-top,
    .kf-tailoring-card-bottom {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .kf-tailoring-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 50px;
        height: 50px;
        border: 1px solid rgba(217, 173, 69, .38);
        border-radius: 16px;
        background: linear-gradient(145deg, #28231a, #15120d);
        color: #f1d27c;
        box-shadow: 0 7px 16px rgba(24, 20, 13, .13);
    }

    .kf-tailoring-icon svg {
        width: 25px;
        height: 25px;
    }

    .kf-tailoring-number {
        color: #b7aa8d;
        font-family: var(--kf-serif);
        font-size: 21px;
        font-weight: 700;
    }

    .kf-tailoring-card-copy {
        position: relative;
        z-index: 1;
        margin: 17px 0 16px;
    }

    .kf-tailoring-label {
        color: #9a762b;
        font-size: 8px;
        font-weight: 800;
        letter-spacing: .2em;
    }

    .kf-tailoring-card h4 {
        margin: 6px 0 5px;
        color: #29251d;
        font-family: var(--kf-serif);
        font-size: 23px;
        font-weight: 700;
        line-height: 1.1;
    }

    .kf-tailoring-card-copy p {
        margin: 0;
        color: #817b6e;
        font-size: 11px;
        line-height: 1.65;
    }

    .kf-tailoring-status {
        color: #9b8d70;
        font-size: 9px;
        font-weight: 700;
        letter-spacing: .04em;
    }

    .kf-tailoring-status--ready {
        color: #8a6414;
    }

    .kf-tailoring-arrow {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 27px;
        height: 27px;
        border: 1px solid rgba(138, 100, 20, .2);
        border-radius: 50%;
        color: #8a6414;
        font-size: 14px;
        transition: transform .25s ease, background .25s ease, color .25s ease;
    }

    .kf-tailoring-card--order {
        border-color: rgba(181, 139, 48, .5);
        background:
            radial-gradient(circle at 100% 0%, rgba(217, 173, 69, .2), transparent 40%),
            linear-gradient(145deg, #f8f0d9 0%, #eee2c2 100%);
    }

    .kf-tailoring-card--order .kf-tailoring-icon {
        background: linear-gradient(145deg, #d9ad45, #98701e);
        color: #211b10;
    }

    .kf-tailoring-card--order .kf-tailoring-number {
        color: #9a762b;
    }

    .kf-tailoring-card--soon {
        cursor: default;
    }

    .kf-tailoring-card--order:hover {
        transform: translateY(-4px);
        border-color: #c79a35;
        box-shadow: 0 16px 30px rgba(74, 55, 17, .13);
    }

    .kf-tailoring-card--order:hover .kf-tailoring-arrow {
        transform: translate(2px, -2px);
        background: #292319;
        color: #f7e2a0;
    }

    .kf-tailoring-footnote {
        display: flex;
        align-items: center;
        gap: 9px;
        margin: 23px 2px 0;
        color: #99917f;
        font-family: var(--kf-serif);
        font-size: 16px;
        font-style: italic;
    }

    .kf-tailoring-footnote span {
        width: 20px;
        height: 1px;
        background: #c69a3b;
    }

    @media (min-width: 640px) {
        .kf-tailoring-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }

        .kf-tailoring-card {
            min-height: 238px;
            padding: 22px;
        }
    }

    @media (min-width: 1200px) {
        .kf-tailoring-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
    }

    @media (max-width: 420px) {
        .kf-tailoring-intro {
            min-height: 170px;
            padding: 24px 20px;
        }

        .kf-tailoring-seal {
            width: 145px;
            max-width: 38%;
            margin-left: 10px;
        }

        .kf-tailoring-card {
            min-height: 216px;
            padding: 14px;
        }

        .kf-tailoring-card h4 {
            font-size: 20px;
        }

        .kf-tailoring-card-copy p {
            font-size: 10px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .kf-tailoring-card,
        .kf-tailoring-arrow {
            transition: none;
        }
    }
</style>
@endsection
