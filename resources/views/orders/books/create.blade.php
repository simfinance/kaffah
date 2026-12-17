@extends('layouts.admin')

@section('title', 'Order Buku')
@section('page-heading', 'Order Buku')

@section('content')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
<div class="ob-page">
    <div class="ob-intro">
        <div>
            <p class="ob-eyebrow">BOOK STORE / CHECKOUT</p>
            <h2>Pesan Buku</h2>
            <p>Pilih buku yang tersedia di katalog, masukkan jumlah, lalu lanjutkan checkout.</p>
        </div>
        <a href="{{ route('orders.index') }}" class="ob-back">Kembali ke Order</a>
    </div>

    @if ($errors->any())
        <div class="ob-alert">
            <strong>Pesanan belum dapat disimpan:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if ($products->isEmpty())
        <div class="ob-empty">
            <div class="ob-empty-icon">▤</div>
            <h3>Belum ada buku yang bisa dipesan</h3>
            <p>Tambahkan dan tayangkan produk dengan jenis katalog Buku serta harga yang valid terlebih dahulu.</p>
            <a href="{{ route('admin.catalog.index', ['type' => 'book']) }}">Buka Pengelolaan Katalog</a>
        </div>
    @else
        <div class="ob-layout">
            <section class="ob-products">
                <div class="ob-section-head">
                    <div>
                        <span>ETALASE BUKU</span>
                        <h3>Pilih Produk</h3>
                    </div>
                    <small>{{ $products->count() }} buku tersedia</small>
                </div>

                <div class="ob-grid">
                    @foreach ($products as $product)
                        <article class="ob-product">
                            <div class="ob-cover">
                                @if ($product->cover_image)
                                    <img src="{{ asset('storage/' . $product->cover_image) }}" alt="{{ $product->name }}" loading="lazy">
                                @else
                                    <span>Sampul Buku</span>
                                @endif
                            </div>
                            <div class="ob-product-body">
                                <p class="ob-category">{{ $product->category ?: 'BUKU' }}</p>
                                <h4>{{ $product->name }}</h4>
                                @if ($product->product_code)
                                    <p class="ob-code">{{ $product->product_code }}</p>
                                @endif
                                @if ($product->description)
                                    <p class="ob-description">{{ \Illuminate\Support\Str::limit(strip_tags($product->description), 90) }}</p>
                                @endif
                                <strong class="ob-price">Rp {{ number_format($product->price, 0, ',', '.') }}</strong>
                                <div class="ob-add-row">
                                    <label class="sr-only" for="qty-{{ $product->id }}">Jumlah {{ $product->name }}</label>
                                    <input id="qty-{{ $product->id }}" class="ob-qty" type="number" min="1" max="999" value="1" inputmode="numeric">
                                    <button type="button" class="ob-add" data-add-product="{{ $product->id }}" data-name="{{ $product->name }}" data-price="{{ $product->price }}">Tambah</button>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>

            <aside class="ob-checkout">
                <div class="ob-cart-card">
                    <div class="ob-cart-heading">
                        <div>
                            <span>RINGKASAN</span>
                            <h3>Keranjang</h3>
                        </div>
                        <b id="ob-cart-count">0 item</b>
                    </div>

                    <div id="ob-cart-items" class="ob-cart-items">
                        <p class="ob-cart-empty">Belum ada buku di keranjang. Tambahkan produk dari etalase.</p>
                    </div>

                    <div class="ob-total">
                        <span>Total Pesanan</span>
                        <strong id="ob-cart-total">Rp 0</strong>
                    </div>
                </div>

                <form id="ob-checkout-form" class="ob-customer-card" method="POST" action="{{ route('orders.books.store') }}">
                    @csrf
                    <input type="hidden" name="order_date" value="{{ date('Y-m-d') }}">
                    <div id="ob-hidden-items"></div>

                    <div class="ob-customer-heading">
                        <span>CHECKOUT</span>
                        <h3>Data Pelanggan</h3>
                        <p>Isi data penerima untuk menyimpan order buku.</p>
                    </div>

                    <div class="ob-field ob-customer-autocomplete">
                        <label for="ob-customer-name">
                            <span>Nama pelanggan <i>*</i></span>
                        </label>
                        <input id="ob-customer-name" type="text" name="customer_name" value="{{ old('customer_name') }}" placeholder="Ketik nama atau nomor WhatsApp" required maxlength="255" autocomplete="off">
                        <input type="hidden" name="customer_id" id="ob-customer-id" value="{{ old('customer_id') }}">
                        <div id="ob-customer-suggestions" class="ob-customer-suggestions" role="listbox" hidden></div>
                        <small id="ob-customer-hint">Ketik minimal 2 karakter untuk mencari pelanggan terdaftar.</small>
                    </div>

                    <label class="ob-field">
                        <span>Nomor WhatsApp <i>*</i></span>
                        <input id="ob-customer-phone" type="tel" name="customer_phone" value="{{ old('customer_phone') }}" placeholder="08xxxxxxxxxx" required maxlength="30">
                    </label>

                    <label class="ob-field">
                        <span>Alamat pengiriman <i>*</i></span>
                        <textarea id="ob-customer-address" name="customer_address" rows="3" placeholder="Alamat lengkap penerima" required>{{ old('customer_address') }}</textarea>
                    </label>

                    <div class="ob-shipping-fields">
                        <label class="ob-field">
                            <span>Ekspedisi</span>
                            <select name="expedition">
                                <option value="">Tidak menggunakan ekspedisi</option>
                                @foreach ($expeditions as $expedition)
                                    <option value="{{ $expedition }}" {{ old('expedition') === $expedition ? 'selected' : '' }}>{{ $expedition }}</option>
                                @endforeach
                            </select>
                        </label>
                        <label class="ob-field">
                            <span>Ongkos kirim (input manual)</span>
                            <div class="ob-shipping-input">
                                <span>Rp</span>
                                <input type="number" name="shipping_cost" min="0" step="1" inputmode="numeric" value="{{ old('shipping_cost', 0) }}">
                            </div>
                        </label>
                    </div>

                    <button id="ob-submit" class="ob-submit" type="submit" disabled>
                        Checkout Pesanan
                        <span aria-hidden="true">→</span>
                    </button>
                    <p class="ob-note">Harga diambil dari katalog saat pesanan disimpan. Produk yang tidak lagi tayang tidak dapat dipesan.</p>
                </form>
            </aside>
        </div>
    @endif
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

<script>
    (function ()
    {
        const cart = new Map();
        const cartItems = document.getElementById('ob-cart-items');
        const cartCount = document.getElementById('ob-cart-count');
        const cartTotal = document.getElementById('ob-cart-total');
        const hiddenItems = document.getElementById('ob-hidden-items');
        const submitButton = document.getElementById('ob-submit');
        const checkoutForm = document.getElementById('ob-checkout-form');
        const customerName = document.getElementById('ob-customer-name');
        const customerId = document.getElementById('ob-customer-id');
        const customerPhone = document.getElementById('ob-customer-phone');
        const customerAddress = document.getElementById('ob-customer-address');
        const customerSuggestions = document.getElementById('ob-customer-suggestions');
        const customerHint = document.getElementById('ob-customer-hint');
        let customerSearchTimer = null;
        let customerSearchToken = 0;

        if (!cartItems || !checkoutForm)
        {
            return;
        }

        function formatRupiah(value)
        {
            return new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                maximumFractionDigits: 0
            }).format(value);
        }

        function closeCustomerSuggestions()
        {
            customerSuggestions.hidden = true;
            customerSuggestions.innerHTML = '';
        }

        function showCustomerSuggestionNote(message)
        {
            customerSuggestions.innerHTML = '';

            const note = document.createElement('div');
            note.className = 'ob-suggestion-note';
            note.textContent = message;
            customerSuggestions.appendChild(note);
            customerSuggestions.hidden = false;
        }

        function selectCustomer(customer)
        {
            customerId.value = customer.id;
            customerName.value = customer.name;
            customerPhone.value = customer.phone || '';
            customerAddress.value = customer.address || '';
            customerHint.textContent = 'Pelanggan terdaftar dipilih. Data tidak akan dibuat ulang.';
            closeCustomerSuggestions();
        }

        customerName.addEventListener('input', function ()
        {
            customerId.value = '';
            customerHint.textContent = 'Ketik minimal 2 karakter untuk mencari pelanggan terdaftar.';
            clearTimeout(customerSearchTimer);

            const query = this.value.trim();

            if (query.length < 2)
            {
                customerSearchToken++;
                closeCustomerSuggestions();
                return;
            }

            const token = ++customerSearchToken;
            showCustomerSuggestionNote('Mencari pelanggan...');

            customerSearchTimer = setTimeout(function ()
            {
                fetch('{{ route('tailoring.customers.suggestions') }}?q=' + encodeURIComponent(query), {
                    headers: {
                        'Accept': 'application/json'
                    }
                })
                    .then(function (response)
                    {
                        if (!response.ok)
                        {
                            throw new Error('Gagal mencari pelanggan.');
                        }

                        return response.json();
                    })
                    .then(function (customers)
                    {
                        if (token !== customerSearchToken)
                        {
                            return;
                        }

                        if (!customers.length)
                        {
                            showCustomerSuggestionNote('Pelanggan belum ditemukan. Data baru akan dibuat saat checkout.');
                            return;
                        }

                        customerSuggestions.innerHTML = '';

                        customers.forEach(function (customer)
                        {
                            const option = document.createElement('button');
                            const avatar = document.createElement('span');
                            const detailWrap = document.createElement('span');
                            const name = document.createElement('span');
                            const detail = document.createElement('span');

                            option.type = 'button';
                            option.setAttribute('role', 'option');
                            option.addEventListener('click', function ()
                            {
                                selectCustomer(customer);
                            });

                            avatar.className = 'ob-suggestion-avatar';
                            avatar.textContent = (customer.name || '?').trim().charAt(0).toUpperCase();

                            name.className = 'ob-suggestion-name';
                            name.textContent = customer.name;

                            detail.className = 'ob-suggestion-detail';
                            detail.textContent = customer.phone || 'Nomor WhatsApp belum tersedia';

                            detailWrap.appendChild(name);
                            detailWrap.appendChild(detail);
                            option.appendChild(avatar);
                            option.appendChild(detailWrap);
                            customerSuggestions.appendChild(option);
                        });

                        customerSuggestions.hidden = false;
                    })
                    .catch(function ()
                    {
                        if (token === customerSearchToken)
                        {
                            closeCustomerSuggestions();
                        }
                    });
            }, 250);
        });

        document.addEventListener('click', function (event)
        {
            if (!customerSuggestions.contains(event.target) && event.target !== customerName)
            {
                closeCustomerSuggestions();
            }
        });

        customerName.addEventListener('keydown', function (event)
        {
            if (event.key === 'Escape')
            {
                closeCustomerSuggestions();
            }
        });

        function renderCart()
        {
            const entries = Array.from(cart.values());
            const totalQty = entries.reduce(function (sum, item)
            {
                return sum + item.qty;
            }, 0);
            const totalAmount = entries.reduce(function (sum, item)
            {
                return sum + (item.price * item.qty);
            }, 0);

            cartCount.textContent = totalQty + ' item';
            cartTotal.textContent = formatRupiah(totalAmount);
            submitButton.disabled = entries.length === 0;

            if (!entries.length)
            {
                cartItems.innerHTML = '<p class="ob-cart-empty">Belum ada buku di keranjang. Tambahkan produk dari etalase.</p>';
                hiddenItems.innerHTML = '';
                return;
            }

            cartItems.innerHTML = entries.map(function (item)
            {
                return '<div class="ob-cart-line">' +
                    '<strong>' + escapeHtml(item.name) + '</strong>' +
                    '<small>' + item.qty + ' × ' + formatRupiah(item.price) + ' · ' + formatRupiah(item.qty * item.price) + '</small>' +
                    '<button type="button" data-remove-product="' + item.id + '">Hapus</button>' +
                    '</div>';
            }).join('');

            hiddenItems.innerHTML = entries.map(function (item, index)
            {
                return '<input type="hidden" name="items[' + index + '][product_id]" value="' + item.id + '">' +
                    '<input type="hidden" name="items[' + index + '][qty]" value="' + item.qty + '">';
            }).join('');
        }

        function escapeHtml(value)
        {
            return String(value).replace(/[&<>"']/g, function (character)
            {
                return {
                    '&': '&amp;',
                    '<': '&lt;',
                    '>': '&gt;',
                    '"': '&quot;',
                    "'": '&#039;'
                }[character];
            });
        }

        document.addEventListener('click', function (event)
        {
            const addButton = event.target.closest('[data-add-product]');
            const removeButton = event.target.closest('[data-remove-product]');

            if (addButton)
            {
                const productId = addButton.getAttribute('data-add-product');
                const productCard = addButton.closest('.ob-product');
                const quantityInput = productCard.querySelector('.ob-qty');
                const quantity = Math.max(1, Math.min(999, parseInt(quantityInput.value, 10) || 1));
                const existing = cart.get(productId);

                if (existing)
                {
                    existing.qty = Math.min(999, existing.qty + quantity);
                }
                else
                {
                    cart.set(productId, {
                        id: productId,
                        name: addButton.getAttribute('data-name'),
                        price: Number(addButton.getAttribute('data-price')),
                        qty: quantity
                    });
                }

                quantityInput.value = 1;
                renderCart();
            }

            if (removeButton)
            {
                cart.delete(removeButton.getAttribute('data-remove-product'));
                renderCart();
            }
        });

        checkoutForm.addEventListener('submit', function (event)
        {
            if (cart.size === 0)
            {
                event.preventDefault();
                window.Swal.fire({
                    icon: 'warning',
                    title: 'Keranjang masih kosong',
                    text: 'Tambahkan minimal satu buku ke keranjang.',
                    confirmButtonText: 'Mengerti',
                    heightAuto: false
                });
            }
        });

        renderCart();
    })();
</script>
@push('scripts')
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    $(function ()
    {
        $('select[name="expedition"]').select2({
            placeholder: 'Pilih ekspedisi',
            allowClear: true,
            width: '100%'
        });
    });
</script>
@endpush
@endsection
