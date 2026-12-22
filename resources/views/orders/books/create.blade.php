@extends('layouts.admin')

@section('title', 'Order Buku')
@section('page-heading', 'Order Buku')

@section('content')
<div id="kf-page">
    <book-order-page
        :products='@json($products->map(function ($product) { return ["id" => $product->id, "name" => $product->name, "category" => $product->category, "product_code" => $product->product_code, "description" => \Illuminate\Support\Str::limit(strip_tags($product->description), 90), "price" => (float) $product->price, "cover_image" => $product->cover_image ? asset("storage/" . $product->cover_image) : null]; })->values())'
        :expeditions='@json($expeditions)'
        :csrf='@json(csrf_token())'
        :order-date='@json(date("Y-m-d"))'
        :routes='@json(["orders" => route("orders.index"), "catalog" => route("admin.catalog.index", ["type" => "book"]), "store" => route("orders.books.store"), "customerSuggestions" => route("tailoring.customers.suggestions")])'
        :errors='@json($errors->all())'
        :old='@json(old())'
    ></book-order-page>
</div>

<style>
    .ob-page {
        --ob-ink: #211d15;
        --ob-muted: #817b6e;
        --ob-line: #e8e0d0;
        --ob-gold: #d9ad45;
        --ob-deep: #8a6414;
        color: var(--ob-ink);
        font-family: var(--kf-sans, system-ui, sans-serif);
    }

    .ob-page *,
    .ob-page *::before,
    .ob-page *::after {
        box-sizing: border-box;
    }

    .ob-intro {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 14px;
        margin-bottom: 22px;
    }

    .ob-eyebrow {
        margin: 0;
        color: var(--ob-deep);
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .2em;
    }

    .ob-intro h2 {
        margin: 7px 0 4px;
        font-family: var(--kf-serif);
        font-size: 34px;
        font-weight: 700;
    }

    .ob-intro p:last-child {
        margin: 0;
        color: var(--ob-muted);
        font-size: 13px;
        line-height: 1.6;
    }

    .ob-back {
        flex: none;
        padding: 11px 14px;
        border: 1px solid var(--ob-line);
        border-radius: 13px;
        background: #fff;
        color: var(--ob-deep);
        font-size: 11px;
        font-weight: 800;
        text-decoration: none;
    }

    .ob-alert {
        margin-bottom: 18px;
        padding: 14px 16px;
        border: 1px solid #f0c3bd;
        border-radius: 16px;
        background: #fdf0ee;
        color: #8e2a20;
        font-size: 13px;
    }

    .ob-alert ul {
        margin: 7px 0 0;
        padding-left: 18px;
    }

    .ob-layout {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 340px;
        align-items: start;
        gap: 20px;
    }

    .ob-section-head,
    .ob-cart-heading {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 14px;
    }

    .ob-section-head span,
    .ob-cart-heading span,
    .ob-customer-heading > span {
        color: var(--ob-deep);
        font-size: 9px;
        font-weight: 800;
        letter-spacing: .18em;
    }

    .ob-section-head h3,
    .ob-cart-heading h3,
    .ob-customer-heading h3 {
        margin: 4px 0 0;
        font-family: var(--kf-serif);
        font-size: 25px;
        font-weight: 700;
    }

    .ob-section-head small,
    .ob-cart-heading b {
        color: var(--ob-muted);
        font-size: 11px;
        font-weight: 700;
    }

    .ob-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px;
    }

    .ob-product {
        overflow: hidden;
        border: 1px solid var(--ob-line);
        border-radius: 18px;
        background: #fff;
        box-shadow: 0 8px 20px rgba(45, 37, 22, .04);
    }

    .ob-cover {
        display: grid;
        place-items: center;
        height: 190px;
        overflow: hidden;
        background: #f1ecdf;
        color: #9b927f;
        font-family: var(--kf-serif);
        font-size: 20px;
    }

    .ob-cover img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .ob-product-body {
        padding: 13px;
    }

    .ob-category {
        margin: 0 0 5px;
        color: var(--ob-deep);
        font-size: 8px;
        font-weight: 800;
        letter-spacing: .15em;
    }

    .ob-product h4 {
        min-height: 38px;
        margin: 0;
        font-size: 13px;
        font-weight: 800;
        line-height: 1.45;
    }

    .ob-code {
        margin: 4px 0 0;
        color: #a29a89;
        font-size: 10px;
    }

    .ob-description {
        min-height: 34px;
        margin: 7px 0 0;
        color: var(--ob-muted);
        font-size: 10px;
        line-height: 1.55;
    }

    .ob-price {
        display: block;
        margin-top: 10px;
        color: var(--ob-deep);
        font-size: 15px;
        font-weight: 800;
    }

    .ob-add-row {
        display: flex;
        gap: 7px;
        margin-top: 11px;
    }

    .ob-qty {
        width: 58px;
        min-width: 0;
        height: 39px;
        padding: 0 7px;
        border: 1px solid var(--ob-line);
        border-radius: 10px;
        background: #faf7ef;
        color: var(--ob-ink);
        font: 700 13px var(--kf-sans);
        text-align: center;
    }

    .ob-add {
        flex: 1;
        min-width: 0;
        border: 0;
        border-radius: 10px;
        background: #211d15;
        color: #f7e2a0;
        font: 800 11px var(--kf-sans);
        cursor: pointer;
    }

    .ob-add:active,
    .ob-submit:active {
        transform: scale(.98);
    }

    .ob-checkout {
        position: sticky;
        top: 18px;
        display: grid;
        gap: 14px;
    }

    .ob-cart-card,
    .ob-customer-card {
        padding: 18px;
        border: 1px solid var(--ob-line);
        border-radius: 20px;
        background: #fff;
        box-shadow: 0 10px 25px rgba(45, 37, 22, .05);
    }

    .ob-cart-heading {
        align-items: center;
        margin-bottom: 12px;
    }

    .ob-cart-items {
        display: grid;
        gap: 10px;
    }

    .ob-cart-empty {
        margin: 0;
        padding: 15px 10px;
        border: 1px dashed var(--ob-line);
        border-radius: 13px;
        color: var(--ob-muted);
        font-size: 11px;
        line-height: 1.6;
        text-align: center;
    }

    .ob-cart-line {
        display: grid;
        grid-template-columns: minmax(0, 1fr) auto;
        gap: 4px 8px;
        padding-bottom: 10px;
        border-bottom: 1px solid #f1ecdf;
    }

    .ob-cart-line strong {
        font-size: 11px;
    }

    .ob-cart-line small {
        color: var(--ob-muted);
        font-size: 10px;
    }

    .ob-cart-line button {
        grid-row: span 2;
        align-self: center;
        padding: 6px 8px;
        border: 0;
        border-radius: 8px;
        background: #fdf0ee;
        color: #a53229;
        font-size: 10px;
        font-weight: 800;
        cursor: pointer;
    }

    .ob-total {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        margin-top: 13px;
        padding-top: 13px;
        border-top: 1px solid var(--ob-line);
        font-size: 12px;
        font-weight: 700;
    }

    .ob-total strong {
        color: var(--ob-deep);
        font-size: 17px;
    }

    .ob-customer-heading {
        margin-bottom: 14px;
    }

    .ob-customer-heading p {
        margin: 5px 0 0;
        color: var(--ob-muted);
        font-size: 11px;
        line-height: 1.5;
    }

    .ob-field {
        display: grid;
        gap: 6px;
        margin-bottom: 12px;
    }

    .ob-field span {
        font-size: 11px;
        font-weight: 800;
    }

    .ob-field i {
        color: #b4322a;
        font-style: normal;
    }

    .ob-field input,
    .ob-field textarea,
    .ob-field select {
        width: 100%;
        min-height: 43px;
        padding: 10px 12px;
        border: 1px solid var(--ob-line);
        border-radius: 11px;
        background: #faf7ef;
        color: var(--ob-ink);
        font: 500 12px var(--kf-sans);
        outline: none;
    }

    .ob-field textarea {
        min-height: 82px;
        resize: vertical;
    }

    .ob-customer-autocomplete {
        position: relative;
    }

    .ob-customer-autocomplete label span {
        font-size: 11px;
        font-weight: 800;
    }

    .ob-customer-autocomplete small {
        color: var(--ob-muted);
        font-size: 9px;
        line-height: 1.5;
    }

    .ob-customer-suggestions {
        position: absolute;
        z-index: 25;
        top: calc(100% - 2px);
        left: 0;
        right: 0;
        max-height: 240px;
        overflow-y: auto;
        border: 1px solid var(--ob-line);
        border-radius: 13px;
        background: #fff;
        box-shadow: 0 18px 35px rgba(33, 29, 21, .16);
    }

    .ob-customer-suggestions button {
        display: flex;
        align-items: center;
        gap: 10px;
        width: 100%;
        padding: 11px 12px;
        border: 0;
        border-bottom: 1px solid #f1ecdf;
        background: #fff;
        text-align: left;
        cursor: pointer;
    }

    .ob-customer-suggestions button:last-child {
        border-bottom: 0;
    }

    .ob-customer-suggestions button:hover {
        background: #fff8e4;
    }

    .ob-suggestion-avatar {
        display: grid;
        place-items: center;
        flex: none;
        width: 34px;
        height: 34px;
        border-radius: 50%;
        background: linear-gradient(135deg, #fbeab0, #dcb04a);
        color: #211d15;
        font-size: 13px;
        font-weight: 800;
    }

    .ob-suggestion-name {
        display: block;
        color: var(--ob-ink);
        font-size: 11px;
        font-weight: 800;
    }

    .ob-suggestion-detail {
        display: block;
        margin-top: 2px;
        color: var(--ob-muted);
        font-size: 9px;
    }

    .ob-suggestion-note {
        padding: 12px;
        color: var(--ob-muted);
        font-size: 10px;
        line-height: 1.5;
    }

    .ob-shipping-fields {
        display: grid;
        grid-template-columns: 1fr;
        gap: 0;
        margin-top: 12px;
        padding-top: 13px;
        border-top: 1px solid var(--ob-line);
    }

    .ob-shipping-input {
        display: flex;
        align-items: center;
        min-height: 43px;
        padding-left: 12px;
        border: 1px solid var(--ob-line);
        border-radius: 11px;
        background: #faf7ef;
        color: var(--ob-muted);
        font-size: 11px;
        font-weight: 800;
    }

    .ob-shipping-input input {
        border: 0;
        background: transparent;
        box-shadow: none;
    }

    .ob-page .select2-container {
        width: 100% !important;
    }

    .ob-page .select2-container--default .select2-selection--single {
        display: flex;
        align-items: center;
        min-height: 43px;
        border: 1px solid var(--ob-line);
        border-radius: 11px;
        background: #faf7ef;
    }

    .ob-page .select2-container--default .select2-selection--single .select2-selection__rendered {
        padding-left: 12px;
        color: var(--ob-ink);
        font-size: 12px;
    }

    .ob-page .select2-container--default .select2-selection--single .select2-selection__arrow {
        top: 8px;
        right: 7px;
    }

    .ob-page .select2-container--default.select2-container--open .select2-selection--single {
        border-color: var(--ob-gold);
        box-shadow: 0 0 0 3px rgba(217, 173, 69, .16);
    }

    .ob-page .select2-dropdown {
        overflow: hidden;
        border: 1px solid var(--ob-line);
        border-radius: 11px;
    }

    .ob-page .select2-search--dropdown .select2-search__field {
        padding: 8px 10px;
        border: 1px solid var(--ob-line);
        border-radius: 8px;
        outline: none;
    }

    .ob-field input:focus,
    .ob-field textarea:focus {
        border-color: var(--ob-gold);
        box-shadow: 0 0 0 3px rgba(217, 173, 69, .16);
    }

    .ob-submit {
        display: flex;
        align-items: center;
        justify-content: space-between;
        width: 100%;
        min-height: 49px;
        padding: 0 16px;
        border: 0;
        border-radius: 13px;
        background: linear-gradient(135deg, #fbeab0, #dcb04a 55%, #a87b1c);
        color: #211d15;
        font: 800 12px var(--kf-sans);
        cursor: pointer;
        transition: transform .15s, opacity .15s;
    }

    .ob-submit:disabled {
        opacity: .45;
        cursor: not-allowed;
    }

    .ob-note {
        margin: 10px 0 0;
        color: #9a9384;
        font-size: 9px;
        line-height: 1.6;
    }

    .ob-empty {
        padding: 48px 22px;
        border: 1px dashed #d8cba9;
        border-radius: 22px;
        background: #fffaf0;
        text-align: center;
    }

    .ob-empty-icon {
        color: var(--ob-deep);
        font-size: 34px;
    }

    .ob-empty h3 {
        margin: 10px 0 6px;
        font-family: var(--kf-serif);
        font-size: 25px;
    }

    .ob-empty p {
        max-width: 440px;
        margin: 0 auto 16px;
        color: var(--ob-muted);
        font-size: 12px;
        line-height: 1.6;
    }

    .ob-empty a {
        display: inline-flex;
        padding: 10px 14px;
        border-radius: 11px;
        background: #211d15;
        color: #f7e2a0;
        font-size: 11px;
        font-weight: 800;
        text-decoration: none;
    }

    @media (max-width: 960px) {
        .ob-layout {
            grid-template-columns: minmax(0, 1fr) 300px;
        }
    }

    @media (max-width: 760px) {
        .ob-layout {
            grid-template-columns: 1fr;
        }

        .ob-checkout {
            position: static;
            grid-row: 1;
        }
    }

    @media (max-width: 480px) {
        .ob-intro h2 {
            font-size: 29px;
        }

        .ob-grid {
            gap: 9px;
        }

        .ob-cover {
            height: 145px;
        }

        .ob-product-body {
            padding: 10px;
        }

        .ob-product h4 {
            font-size: 12px;
        }

        .ob-qty {
            width: 49px;
        }

        .ob-add {
            font-size: 10px;
        }
    }
</style>
@endsection
