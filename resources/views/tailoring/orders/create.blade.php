@extends('layouts.admin')

@section('title', 'PO Jahit')
@section('page-heading', 'Input PO Jahit')

@section('content')
<div class="mx-auto max-w-6xl">
    <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-xs font-extrabold uppercase tracking-widest text-yellow-700">Tailoring / Purchase Order</p>
            <h2 class="mt-1 text-3xl font-bold text-gray-900" style="font-family: var(--kf-serif);">Input PO Jahit</h2>
            <p class="mt-1 text-sm text-gray-500">Catat customer, spesifikasi jahitan, dan rincian pesanan dalam satu formulir.</p>
        </div>
        <a href="{{ route('tailoring.index') }}" class="inline-flex items-center justify-center rounded-xl border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-700 transition hover:border-yellow-500">
            <span class="mr-2">←</span>
            Kembali ke Tailoring
        </a>
    </div>

    @if (session('success'))
        <div class="mb-5 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm font-semibold text-green-800">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            <p class="font-bold">Periksa kembali data yang diinput.</p>
            <ul class="mt-2 list-inside list-disc">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('tailoring.po.store') }}" method="POST" id="kf-po-form">
        @csrf

        <section class="overflow-visible rounded-2xl border border-yellow-100 bg-white shadow-sm">
            <div class="border-b border-gray-100 px-5 py-4 sm:px-7">
                <div class="flex items-center gap-3">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-gray-900 text-lg text-yellow-300">01</span>
                    <div>
                        <h3 class="font-bold text-gray-900">Data Customer</h3>
                        <p class="text-xs text-gray-500">Cari customer lama atau masukkan customer baru.</p>
                    </div>
                </div>
            </div>

            <div class="grid gap-5 px-5 py-6 sm:grid-cols-2 sm:px-7">
                <div class="relative sm:col-span-2">
                    <label for="customer-search" class="mb-2 block text-sm font-semibold text-gray-700">Nama Customer <span class="text-red-500">*</span></label>
                    <input
                        id="customer-search"
                        name="customer_name"
                        type="text"
                        autocomplete="off"
                        placeholder="Ketik nama atau nomor HP customer..."
                        class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm outline-none transition focus:border-yellow-500 focus:ring-2 focus:ring-yellow-100"
                        required
                    >
                    <input type="hidden" name="customer_id" id="customer-id">
                    <div id="customer-suggestions" class="absolute left-0 right-0 top-full z-20 mt-2 hidden overflow-hidden rounded-xl border border-gray-200 bg-white shadow-xl"></div>
                    <p id="customer-hint" class="mt-2 text-xs text-gray-500">Ketik minimal 2 karakter untuk mencari customer yang sudah terdaftar. Jika tidak ditemukan, data akan dibuat baru saat PO disimpan.</p>
                    @error('customer_name')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="customer-phone" class="mb-2 block text-sm font-semibold text-gray-700">Nomor HP</label>
                    <input
                        id="customer-phone"
                        name="customer_phone"
                        type="tel"
                        maxlength="30"
                        class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm outline-none transition focus:border-yellow-500 focus:ring-2 focus:ring-yellow-100"
                        placeholder="08xxxxxxxxxx"
                    >
                </div>

                <div>
                    <label for="order-date" class="mb-2 block text-sm font-semibold text-gray-700">Tanggal Pesanan <span class="text-red-500">*</span></label>
                    <input
                        id="order-date"
                        name="order_date"
                        type="date"
                        value="{{ old('order_date', date('Y-m-d')) }}"
                        required
                        class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm outline-none transition focus:border-yellow-500 focus:ring-2 focus:ring-yellow-100"
                    >
                </div>

                <div>
                    <label for="customer-address" class="mb-2 block text-sm font-semibold text-gray-700">Alamat Customer</label>
                    <textarea
                        id="customer-address"
                        name="customer_address"
                        rows="2"
                        class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm outline-none transition focus:border-yellow-500 focus:ring-2 focus:ring-yellow-100"
                        placeholder="Alamat customer"
                    ></textarea>
                </div>

                <div>
                    <label for="due-date" class="mb-2 block text-sm font-semibold text-gray-700">Target Selesai</label>
                    <input
                        id="due-date"
                        name="due_date"
                        type="date"
                        value="{{ old('due_date') }}"
                        class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm outline-none transition focus:border-yellow-500 focus:ring-2 focus:ring-yellow-100"
                    >
                    <p class="mt-2 text-xs text-gray-500">Tanggal target penyelesaian jahitan.</p>
                </div>
            </div>
        </section>

        <section class="mt-5 overflow-hidden rounded-2xl border border-yellow-100 bg-white shadow-sm">
            <div class="border-b border-gray-100 px-5 py-4 sm:px-7">
                <div class="flex items-center gap-3">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-gray-900 text-lg text-yellow-300">02</span>
                    <div>
                        <h3 class="font-bold text-gray-900">Detail Pesanan</h3>
                        <p class="text-xs text-gray-500">Tambahkan item jahitan beserta bahan, harga, kuantitas, dan keterangan.</p>
                    </div>
                </div>
            </div>

            <div class="space-y-4 px-5 py-6 sm:px-7">
                <div id="po-items" class="space-y-4">
                    <div class="po-item rounded-xl border border-gray-200 bg-gray-50 p-4" data-item-index="0">
                        <div class="mb-3 flex items-center justify-between">
                            <p class="po-item-index text-xs font-extrabold uppercase tracking-wider text-yellow-800">Item Pesanan 01</p>
                            <button type="button" class="po-remove hidden text-xs font-bold text-red-600 hover:text-red-800">Hapus item</button>
                        </div>
                        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                            <div class="sm:col-span-2">
                                <label class="mb-1 block text-xs font-semibold text-gray-600">Nama Produk / Jahitan <span class="text-red-500">*</span></label>
                                <input name="items[0][product]" type="text" required class="po-product w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm outline-none focus:border-yellow-500" placeholder="Contoh: Gamis custom">
                            </div>
                            <div>
                                <label class="mb-1 block text-xs font-semibold text-gray-600">Bahan</label>
                                <input name="items[0][material]" type="text" class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm outline-none focus:border-yellow-500" placeholder="Contoh: Woolpeach">
                            </div>
                            <div>
                                <label class="mb-1 block text-xs font-semibold text-gray-600">Harga Satuan (Rp) <span class="text-red-500">*</span></label>
                                <input name="items[0][price]" type="number" min="0" step="1" value="0" required class="po-price w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm outline-none focus:border-yellow-500">
                            </div>
                            <div>
                                <label class="mb-1 block text-xs font-semibold text-gray-600">Kuantitas <span class="text-red-500">*</span></label>
                                <input name="items[0][qty]" type="number" min="1" step="1" value="1" required class="po-qty w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm outline-none focus:border-yellow-500">
                            </div>
                            <div>
                                <label class="mb-1 block text-xs font-semibold text-gray-600">Diskon (Rp)</label>
                                <input name="items[0][discount]" type="number" min="0" step="1" value="0" class="po-discount w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm outline-none focus:border-yellow-500">
                            </div>
                            <div class="sm:col-span-2">
                                <label class="mb-1 block text-xs font-semibold text-gray-600">Keterangan</label>
                                <input name="items[0][description]" type="text" class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm outline-none focus:border-yellow-500" placeholder="Ukuran, model, detail jahitan, dan catatan lain">
                            </div>
                        </div>

                        <div class="mt-4 rounded-xl border border-yellow-200 bg-yellow-50 p-4">
                            <div class="mb-3">
                                <h4 class="text-sm font-bold text-gray-800">Informasi Ukuran</h4>
                                <p class="mt-1 text-xs text-gray-600">Pilih jenis produk agar kolom ukuran umum ditampilkan. Semua ukuran menggunakan satuan cm.</p>
                            </div>

                            <div class="grid gap-3 sm:grid-cols-2">
                                <div>
                                    <label class="mb-1 block text-xs font-semibold text-gray-600">Jenis Ukuran</label>
                                    <select name="items[0][measurement_type]" class="po-measurement-type w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm outline-none focus:border-yellow-500">
                                        <option value="baju">Baju / Gamis / Tunik</option>
                                        <option value="celana_rok">Celana / Rok</option>
                                        <option value="jilbab">Jilbab / Khimar</option>
                                        <option value="custom">Ukuran Custom / Lainnya</option>
                                    </select>
                                </div>

                                <div>
                                    <label class="mb-1 block text-xs font-semibold text-gray-600">Label Ukuran</label>
                                    <select name="items[0][size_label]" class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm outline-none focus:border-yellow-500">
                                        <option value="">Tidak menggunakan label</option>
                                        <option value="XS">XS</option>
                                        <option value="S">S</option>
                                        <option value="M">M</option>
                                        <option value="L">L</option>
                                        <option value="XL">XL</option>
                                        <option value="XXL">XXL</option>
                                        <option value="XXXL">XXXL</option>
                                    </select>
                                </div>

                                <div class="sm:col-span-2">
                                    <label class="mb-1 block text-xs font-semibold text-gray-600">Label Ukuran Custom</label>
                                    <input name="items[0][size_label_custom]" type="text" class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm outline-none focus:border-yellow-500" placeholder="Contoh: All Size, ukuran khusus customer">
                                </div>
                            </div>

                            <div class="po-measurement-fields mt-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-3"></div>

                            <div class="mt-4">
                                <label class="mb-1 block text-xs font-semibold text-gray-600">Ukuran Tambahan / Custom</label>
                                <textarea name="items[0][custom_measurements]" rows="2" class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm outline-none focus:border-yellow-500" placeholder="Satu ukuran per baris, contoh: Lingkar pergelangan: 18 cm"></textarea>
                                <p class="mt-1 text-xs text-gray-500">Isi jika ada ukuran khusus yang tidak tersedia pada kolom di atas.</p>
                            </div>
                        </div>

                        <div class="mt-3 flex justify-end border-t border-gray-200 pt-3">
                            <p class="text-xs text-gray-500">Subtotal item: <strong class="po-subtotal text-sm text-gray-900">Rp0</strong></p>
                        </div>
                    </div>
                </div>

                <button type="button" id="po-add-item" class="inline-flex items-center rounded-xl border border-yellow-500 bg-yellow-50 px-4 py-2.5 text-sm font-bold text-yellow-900 transition hover:bg-yellow-100">
                    <span class="mr-2 text-lg">+</span>
                    Tambah Item Pesanan
                </button>
            </div>
        </section>

        <section class="mt-5 rounded-2xl border border-yellow-100 bg-white shadow-sm">
            <div class="border-b border-gray-100 px-5 py-4 sm:px-7">
                <div class="flex items-center gap-3">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-gray-900 text-lg text-yellow-300">03</span>
                    <div>
                        <h3 class="font-bold text-gray-900">Informasi Pengiriman</h3>
                        <p class="text-xs text-gray-500">Opsional, mengikuti informasi pengiriman pada referensi Input Pesanan.</p>
                    </div>
                </div>
            </div>

            <div class="grid gap-5 px-5 py-6 sm:grid-cols-2 sm:px-7">
                <div>
                    <label for="expedition" class="mb-2 block text-sm font-semibold text-gray-700">Ekspedisi</label>
                    <select id="expedition" name="expedition" class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-sm outline-none focus:border-yellow-500">
                        <option value="">Tidak menggunakan ekspedisi</option>
                        <option value="COD">COD</option>
                        <option value="JNT">JNT</option>
                        <option value="JNE OKE">JNE OKE</option>
                        <option value="JNE REG">JNE REG</option>
                        <option value="TIKI ECO">TIKI ECO</option>
                        <option value="TIKI REG">TIKI REG</option>
                        <option value="Wahana">Wahana</option>
                        <option value="POS Indonesia">POS Indonesia</option>
                    </select>
                </div>

                <div>
                    <label for="shipping-cost" class="mb-2 block text-sm font-semibold text-gray-700">Ongkir (Rp)</label>
                    <input id="shipping-cost" name="shipping_cost" type="number" min="0" step="1" value="0" class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm outline-none focus:border-yellow-500">
                </div>

                <div class="sm:col-span-2">
                    <label for="shipping-address" class="mb-2 block text-sm font-semibold text-gray-700">Alamat Kirim</label>
                    <textarea id="shipping-address" name="shipping_address" rows="2" class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm outline-none focus:border-yellow-500" placeholder="Kosongkan jika sama dengan alamat customer"></textarea>
                </div>
            </div>
        </section>

        <div class="mt-5 flex flex-col gap-4 rounded-2xl bg-gray-900 p-5 text-white shadow-lg sm:flex-row sm:items-center sm:justify-between sm:px-7">
            <div>
                <p class="text-xs font-semibold uppercase tracking-widest text-yellow-300">Estimasi Total Pesanan</p>
                <p id="po-grand-total" class="mt-1 text-2xl font-bold">Rp0</p>
                <p class="mt-1 text-xs text-gray-400">Termasuk ongkir dan diskon setiap item.</p>
            </div>
            <button type="submit" class="inline-flex items-center justify-center rounded-xl bg-gradient-to-r from-yellow-300 to-yellow-500 px-6 py-3 text-sm font-extrabold text-gray-900 shadow transition hover:brightness-105">
                Simpan PO Jahit
                <span class="ml-2">→</span>
            </button>
        </div>
    </form>
</div>

<script>
    (function ()
    {
        const customerSearch = document.getElementById('customer-search');
        const customerId = document.getElementById('customer-id');
        const customerPhone = document.getElementById('customer-phone');
        const customerAddress = document.getElementById('customer-address');
        const customerSuggestions = document.getElementById('customer-suggestions');
        const customerHint = document.getElementById('customer-hint');
        const itemsContainer = document.getElementById('po-items');
        const addItemButton = document.getElementById('po-add-item');
        const form = document.getElementById('kf-po-form');
        let customerSearchTimer = null;
        let itemIndex = 1;

        function formatRupiah(value)
        {
            return new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                maximumFractionDigits: 0
            }).format(value || 0);
        }

        function closeCustomerSuggestions()
        {
            customerSuggestions.classList.add('hidden');
            customerSuggestions.innerHTML = '';
        }

        function selectCustomer(customer)
        {
            customerId.value = customer.id;
            customerSearch.value = customer.name;
            customerPhone.value = customer.phone || '';
            customerAddress.value = customer.address || '';
            customerHint.textContent = 'Customer terdaftar dipilih. Data customer tidak akan dibuat ulang.';
            closeCustomerSuggestions();
        }

        customerSearch.addEventListener('input', function ()
        {
            customerId.value = '';
            customerHint.textContent = 'Jika customer belum terdaftar, data baru akan dibuat saat PO disimpan.';
            clearTimeout(customerSearchTimer);

            const query = this.value.trim();

            if (query.length < 2)
            {
                closeCustomerSuggestions();
                return;
            }

            customerSearchTimer = setTimeout(function ()
            {
                fetch('{{ route('tailoring.customers.suggestions') }}?q=' + encodeURIComponent(query), {
                    headers: {
                        'Accept': 'application/json'
                    }
                })
                    .then(function (response)
                    {
                        return response.json();
                    })
                    .then(function (customers)
                    {
                        customerSuggestions.innerHTML = '';

                        if (!customers.length)
                        {
                            const empty = document.createElement('div');
                            empty.className = 'px-4 py-3 text-sm text-gray-500';
                            empty.textContent = 'Customer belum ditemukan. Data akan dibuat sebagai customer baru.';
                            customerSuggestions.appendChild(empty);
                            customerSuggestions.classList.remove('hidden');
                            return;
                        }

                        customers.forEach(function (customer)
                        {
                            const option = document.createElement('button');
                            option.type = 'button';
                            option.className = 'block w-full border-b border-gray-100 px-4 py-3 text-left transition hover:bg-yellow-50';
                            option.addEventListener('click', function ()
                            {
                                selectCustomer(customer);
                            });

                            const name = document.createElement('span');
                            name.className = 'block text-sm font-bold text-gray-800';
                            name.textContent = customer.name;

                            const detail = document.createElement('span');
                            detail.className = 'mt-1 block text-xs text-gray-500';
                            detail.textContent = customer.phone || 'Nomor HP belum tersedia';

                            option.appendChild(name);
                            option.appendChild(detail);
                            customerSuggestions.appendChild(option);
                        });

                        customerSuggestions.classList.remove('hidden');
                    })
                    .catch(function ()
                    {
                        closeCustomerSuggestions();
                    });
            }, 250);
        });

        document.addEventListener('click', function (event)
        {
            if (!customerSuggestions.contains(event.target) && event.target !== customerSearch)
            {
                closeCustomerSuggestions();
            }
        });

        function updateItemSubtotal(item)
        {
            const price = Number(item.querySelector('.po-price').value) || 0;
            const qty = Number(item.querySelector('.po-qty').value) || 0;
            const discount = Number(item.querySelector('.po-discount').value) || 0;
            const subtotal = Math.max(0, (price * qty) - discount);

            item.querySelector('.po-subtotal').textContent = formatRupiah(subtotal);

            return subtotal;
        }

        function updateGrandTotal()
        {
            let total = 0;

            itemsContainer.querySelectorAll('.po-item').forEach(function (item)
            {
                total += updateItemSubtotal(item);
            });

            total += Number(document.getElementById('shipping-cost').value) || 0;
            document.getElementById('po-grand-total').textContent = formatRupiah(total);
        }

        function renderMeasurementFields(item)
        {
            const type = item.querySelector('.po-measurement-type').value;
            const container = item.querySelector('.po-measurement-fields');
            const itemIndex = item.dataset.itemIndex;
            const fields = {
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
                    ['lingkar_wajah', 'Lingkar Wajah (Jilbab Instan / Bergo)'],
                    ['panjang_depan', 'Panjang Depan'],
                    ['panjang_belakang', 'Panjang Belakang'],
                    ['lebar_jilbab', 'Lebar Jilbab']
                ],
                custom: []
            };

            container.innerHTML = '';

            (fields[type] || []).forEach(function (field)
            {
                const wrapper = document.createElement('div');
                const label = document.createElement('label');
                const input = document.createElement('input');

                wrapper.className = 'block';
                label.className = 'mb-1 block text-xs font-semibold text-gray-600';
                label.textContent = field[1] + ' (cm)';
                input.type = 'number';
                input.min = '0';
                input.max = '9999';
                input.step = '0.1';
                input.name = 'items[' + itemIndex + '][measurements][' + field[0] + ']';
                input.className = 'w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm outline-none focus:border-yellow-500';
                input.placeholder = 'Dalam cm';

                wrapper.appendChild(label);
                wrapper.appendChild(input);
                container.appendChild(wrapper);
            });
        }

        function bindItem(item)
        {
            item.querySelector('.po-measurement-type').addEventListener('change', function ()
            {
                renderMeasurementFields(item);
            });

            item.querySelectorAll('.po-price, .po-qty, .po-discount').forEach(function (input)
            {
                input.addEventListener('input', updateGrandTotal);
            });

            item.querySelector('.po-remove').addEventListener('click', function ()
            {
                item.remove();
                refreshItemLabels();
                updateGrandTotal();
            });
        }

        function refreshItemLabels()
        {
            const items = itemsContainer.querySelectorAll('.po-item');

            items.forEach(function (item, index)
            {
                item.querySelector('.po-item-index').textContent = 'Item Pesanan ' + String(index + 1).padStart(2, '0');
                item.querySelector('.po-remove').classList.toggle('hidden', items.length === 1);
            });
        }

        function addItem()
        {
            const item = itemsContainer.querySelector('.po-item').cloneNode(true);
            item.dataset.itemIndex = itemIndex;

            item.querySelectorAll('input, select, textarea').forEach(function (control)
            {
                if (control.classList.contains('po-qty'))
                {
                    control.value = '1';
                }
                else if (control.classList.contains('po-price') || control.classList.contains('po-discount'))
                {
                    control.value = '0';
                }
                else if (control.classList.contains('po-measurement-type'))
                {
                    control.value = 'baju';
                }
                else
                {
                    control.value = '';
                }

                control.name = control.name.replace(/items\[0\]/, 'items[' + itemIndex + ']');
            });

            item.querySelector('.po-item-index').textContent = 'Item Pesanan ' + String(itemsContainer.querySelectorAll('.po-item').length + 1).padStart(2, '0');
            item.querySelector('.po-remove').classList.remove('hidden');
            itemsContainer.appendChild(item);
            itemIndex++;
            bindItem(item);
            renderMeasurementFields(item);
            updateGrandTotal();
        }

        addItemButton.addEventListener('click', addItem);
        document.getElementById('shipping-cost').addEventListener('input', updateGrandTotal);

        const firstItem = itemsContainer.querySelector('.po-item');
        bindItem(firstItem);
        renderMeasurementFields(firstItem);
        updateGrandTotal();

        form.addEventListener('submit', function (event)
        {
            if (!customerSearch.value.trim())
            {
                event.preventDefault();
                customerSearch.focus();
                customerHint.textContent = 'Nama customer wajib diisi atau dipilih.';
                return;
            }

            if (!itemsContainer.querySelector('.po-product').value.trim())
            {
                event.preventDefault();
                itemsContainer.querySelector('.po-product').focus();
            }
        });
    })();
</script>
@endsection
