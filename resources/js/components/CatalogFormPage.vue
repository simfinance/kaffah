<template>
    <div class="cg-page">
        <div class="cg-intro">
            <div>
                <p class="cg-crumb">Katalog / {{ product ? 'Edit produk' : 'Produk baru' }}</p>
                <p>Kelola identitas produk, spesifikasi, serta pilihan variasi dalam satu halaman.</p>
            </div>
            <a :href="routes.index" class="cg-back" aria-label="Kembali ke katalog">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M15 19l-7-7 7-7" /></svg>
            </a>
        </div>

        <nav class="cg-steps" aria-label="Langkah pengisian">
            <a href="#cg-sec-1" :class="['cg-step', activeStep === 1 ? 'is-on' : '']" @click.prevent="goTo('cg-sec-1')"><b>1</b>Produk</a>
            <a href="#cg-sec-2" :class="['cg-step', activeStep === 2 ? 'is-on' : '']" @click.prevent="goTo('cg-sec-2')"><b>2</b>Detail</a>
            <a href="#cg-sec-3" :class="['cg-step', activeStep === 3 ? 'is-on' : '']" @click.prevent="goTo('cg-sec-3')"><b>3</b>Variasi</a>
        </nav>

        <div v-if="errors.length" class="cg-alert" role="alert">
            <strong>Ada data yang perlu diperbaiki:</strong>
            <ul>
                <li v-for="(error, index) in errors" :key="index">{{ error }}</li>
            </ul>
        </div>

        <form id="cg-form" method="POST" :action="product ? routes.update.replace('__ID__', product.id) : routes.store" enctype="multipart/form-data" @submit="saving = true">
            <input type="hidden" name="_token" :value="csrf">
            <input v-if="product" type="hidden" name="_method" value="PUT">

            <section class="cg-card" id="cg-sec-1">
                <div class="cg-card-head">
                    <span class="cg-badge"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 7l-8-4-8 4m16 0v10l-8 4m8-14l-8 4m0 10L4 17V7m8 4v10" /></svg></span>
                    <div>
                        <h3>Informasi Produk</h3>
                        <p>Identitas utama yang tampil di etalase.</p>
                    </div>
                </div>
                <div class="cg-card-body">
                    <div class="cg-grid c2">
                        <div class="cg-field span2">
                            <span class="cg-label" id="cg-type-label">Jenis Katalog</span>
                            <div class="cg-chips" role="radiogroup" aria-labelledby="cg-type-label">
                                <label class="cg-chip"><input v-model="form.catalog_type" type="radio" name="catalog_type" value="fashion"><span>Fashion</span></label>
                                <label class="cg-chip"><input v-model="form.catalog_type" type="radio" name="catalog_type" value="book"><span>Buku</span></label>
                            </div>
                        </div>

                        <div class="cg-field">
                            <label for="category" class="cg-label">Kategori Produk</label>
                            <input id="category" v-model="form.category" name="category" list="cg-categories" placeholder="Contoh: Khimar, Set Abaya" class="cg-input" autocomplete="off" enterkeyhint="next">
                            <datalist id="cg-categories">
                                <option value="Cadar / Niqab">
                                <option value="Gamis">
                                <option value="Khimar">
                                <option value="Set Abaya">
                                <option value="Buku">
                            </datalist>
                        </div>
                        <div class="cg-field">
                            <label for="product_code" class="cg-label">Kode Produk <span class="cg-opt">(opsional)</span></label>
                            <input id="product_code" v-model="form.product_code" name="product_code" class="cg-input" placeholder="Contoh: KF-001">
                        </div>
                        <div class="cg-field span2">
                            <label for="name" class="cg-label">Nama Produk <span class="cg-req">*</span></label>
                            <input id="name" v-model="form.name" name="name" required class="cg-input" placeholder="Nama produk">
                        </div>
                        <div class="cg-field span2">
                            <label for="description" class="cg-label">Deskripsi <span class="cg-opt">(opsional)</span></label>
                            <textarea id="description" v-model="form.description" name="description" class="cg-textarea" placeholder="Tuliskan deskripsi produk"></textarea>
                        </div>
                        <div class="cg-field">
                            <label for="cost_price" class="cg-label">Harga Modal</label>
                            <div class="cg-affix"><span>Rp</span><input id="cost_price" v-model="form.cost_price" name="cost_price" type="number" min="0" step="1" class="cg-input" placeholder="0"></div>
                        </div>
                        <div class="cg-field">
                            <label for="price" class="cg-label">Harga Jual</label>
                            <div class="cg-affix"><span>Rp</span><input id="price" v-model="form.price" name="price" type="number" min="0" step="1" class="cg-input" placeholder="0"></div>
                        </div>
                        <div class="cg-field">
                            <label for="sort_order" class="cg-label">Urutan Tampil</label>
                            <input id="sort_order" v-model="form.sort_order" name="sort_order" type="number" min="0" class="cg-input">
                        </div>
                    </div>
                </div>
            </section>

            <section class="cg-card" id="cg-sec-2">
                <div class="cg-card-head">
                    <span class="cg-badge"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 5h16v14H4zM8 9h8M8 13h5" /></svg></span>
                    <div>
                        <h3>Detail Produk</h3>
                        <p>Informasi tambahan sesuai jenis produk.</p>
                    </div>
                </div>
                <div class="cg-card-body">
                    <div class="cg-field">
                        <label class="cg-label">Foto Sampul <span class="cg-opt">(maks. 4 MB)</span></label>
                        <div ref="drop" class="cg-drop" :class="{ 'has-preview': preview, 'is-over': dragging }" @dragenter.prevent="dragging = true" @dragover.prevent="dragging = true" @dragleave.prevent="dragging = false" @drop.prevent="handleDrop">
                            <input id="cover_image" ref="file" type="file" name="cover_image" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" @change="selectFile">
                            <div class="cg-drop-preview" v-if="preview"><img :src="preview" alt=""></div>
                            <div class="cg-drop-empty">
                                <span class="cg-drop-ico">↑</span>
                                <b>Pilih atau tarik foto ke sini</b>
                                <span>JPG, PNG, atau WEBP</span>
                            </div>
                            <p v-if="fileName" class="cg-drop-name">{{ fileName }}</p>
                            <div class="cg-drop-actions">
                                <button type="button" @click.prevent="resetCover">Hapus foto pilihan</button>
                            </div>
                        </div>
                        <p v-if="coverError" class="cg-err">{{ coverError }}</p>
                    </div>

                    <div v-if="form.catalog_type === 'fashion'" id="fashion-fields" class="cg-grid c2">
                        <div class="cg-field">
                            <label class="cg-label" for="fashion-material">Bahan</label>
                            <input id="fashion-material" v-model="details.material" name="details[material]" class="cg-input">
                        </div>
                        <div class="cg-field">
                            <label class="cg-label" for="fashion-dimension">Ukuran / dimensi</label>
                            <input id="fashion-dimension" v-model="details.dimension" name="details[dimension]" class="cg-input">
                        </div>
                        <div class="cg-field span2">
                            <label class="cg-label" for="fashion-model">Model</label>
                            <input id="fashion-model" v-model="details.model" name="details[model]" class="cg-input">
                        </div>
                        <div class="cg-field span2">
                            <label class="cg-label" for="fashion-request">Catatan</label>
                            <textarea id="fashion-request" v-model="details.request" name="details[request]" class="cg-textarea"></textarea>
                        </div>
                    </div>

                    <div v-else id="book-fields" class="cg-grid c2">
                        <div class="cg-field">
                            <label class="cg-label" for="book-author">Penulis</label>
                            <input id="book-author" v-model="details.author" name="details[author]" class="cg-input">
                        </div>
                        <div class="cg-field">
                            <label class="cg-label" for="book-publisher">Penerbit</label>
                            <input id="book-publisher" v-model="details.publisher" name="details[publisher]" class="cg-input">
                        </div>
                        <div class="cg-field span2">
                            <label class="cg-label" for="book-isbn">ISBN</label>
                            <input id="book-isbn" v-model="details.isbn" name="details[isbn]" class="cg-input">
                        </div>
                    </div>
                </div>
            </section>

            <section class="cg-card" id="cg-sec-3">
                <div class="cg-card-head">
                    <span class="cg-badge"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16" /></svg></span>
                    <div>
                        <h3>Variasi Produk</h3>
                        <p>Tambahkan pilihan warna, ukuran, bahan, atau model.</p>
                    </div>
                    <span class="cg-pill">{{ variants.length }} variasi</span>
                </div>
                <div class="cg-card-body">
                    <div v-if="!variants.length" class="cg-empty" id="cg-variants-empty">Belum ada variasi. Tambahkan variasi jika produk memiliki pilihan.</div>
                    <div id="cg-variants" class="cg-items">
                        <article v-for="(variant, index) in variants" :key="variant.key" class="cg-item" :class="{ 'is-collapsed': variant.collapsed }">
                            <div class="cg-item-head">
                                <button type="button" class="cg-toggle" :aria-expanded="variant.collapsed ? 'false' : 'true'" @click="variant.collapsed = !variant.collapsed">
                                    <span class="cg-num">{{ String(index + 1).padStart(2, '0') }}</span>
                                    <span class="cg-item-text">
                                        <span class="cg-item-title">{{ variant.label || 'Variasi baru' }}</span>
                                        <small class="cg-item-sub">{{ variant.color || variant.size || variant.model || 'Belum ada detail' }}</small>
                                    </span>
                                    <span class="cg-chev">⌄</span>
                                </button>
                                <button type="button" class="cg-iconbtn is-danger" aria-label="Hapus variasi" @click="removeVariant(index)">×</button>
                            </div>
                            <div class="cg-item-body">
                                <div class="cg-grid item">
                                    <div class="cg-field w2">
                                        <label class="cg-label">Nama variasi</label>
                                        <input v-model="variant.label" :name="'variants[' + index + '][label]'" class="cg-input">
                                    </div>
                                    <div class="cg-field">
                                        <label class="cg-label">Warna</label>
                                        <input v-model="variant.color" :name="'variants[' + index + '][color]'" class="cg-input">
                                    </div>
                                    <div class="cg-field">
                                        <label class="cg-label">Bahan</label>
                                        <input v-model="variant.material" :name="'variants[' + index + '][material]'" class="cg-input">
                                    </div>
                                    <div class="cg-field">
                                        <label class="cg-label">Ukuran</label>
                                        <input v-model="variant.size" :name="'variants[' + index + '][size]'" class="cg-input">
                                    </div>
                                    <div class="cg-field">
                                        <label class="cg-label">Model / detail</label>
                                        <input v-model="variant.model" :name="'variants[' + index + '][model]'" class="cg-input">
                                    </div>
                                    <div class="cg-field w2">
                                        <label class="cg-label">Harga jual khusus <span class="cg-opt">(opsional)</span></label>
                                        <input v-model="variant.price" :name="'variants[' + index + '][price]'" type="number" min="0" class="cg-input">
                                    </div>
                                </div>
                            </div>
                        </article>
                    </div>
                    <button id="cg-add-variant" type="button" class="cg-add" @click="addVariant">＋ Tambah variasi</button>
                </div>
            </section>

            <section class="cg-card">
                <label class="cg-switch">
                    <input id="is_published" v-model="form.is_published" type="checkbox" name="is_published" value="1">
                    <span class="cg-track"></span>
                    <span class="cg-switch-text">
                        <b>Tayangkan produk</b>
                        <small>Jika dinonaktifkan, produk tersimpan sebagai draft.</small>
                    </span>
                </label>
            </section>

            <div class="cg-bar">
                <div class="cg-bar-info">
                    <span>Status produk</span>
                    <strong id="cg-status">{{ form.is_published ? 'Tayang' : 'Draft' }}</strong>
                    <small id="cg-bar-detail">{{ variants.length }} variasi</small>
                </div>
                <button type="submit" class="cg-save" id="cg-submit" :disabled="saving">
                    <span class="cg-save-text">{{ saving ? 'Menyimpan...' : 'Simpan Produk' }}</span>
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6" /></svg>
                </button>
            </div>
        </form>
    </div>
</template>

<script>
export default {
    props: {
        product: { type: Object, default: null },
        initialDetails: { type: Object, default: () => ({}) },
        initialVariants: { type: Array, default: () => [] },
        old: { type: Object, default: () => ({}) },
        errors: { type: Array, default: () => [] },
        routes: { type: Object, required: true },
        csrf: { type: String, required: true }
    },
    data()
    {
        const product = this.product || {};
        const old = this.old || {};

        return {
            form: {
                catalog_type: old.catalog_type || product.catalog_type || 'fashion',
                category: old.category || product.category || '',
                product_code: old.product_code || product.product_code || '',
                name: old.name || product.name || '',
                description: old.description || product.description || '',
                cost_price: old.cost_price !== undefined ? old.cost_price : (product.cost_price || 0),
                price: old.price !== undefined ? old.price : (product.price || 0),
                sort_order: old.sort_order !== undefined ? old.sort_order : (product.sort_order || 0),
                is_published: old.is_published !== undefined ? Boolean(Number(old.is_published)) : Boolean(product.is_published)
            },
            details: Object.assign({}, this.initialDetails, old.details || {}),
            variants: (old.variants || this.initialVariants).map((variant, index) => Object.assign({
                key: 'variant-' + index,
                label: '',
                color: '',
                material: '',
                size: '',
                model: '',
                price: '',
                collapsed: false
            }, variant)),
            preview: product.cover_image || '',
            existingCover: product.cover_image || '',
            fileName: product.cover_image ? 'Foto saat ini' : '',
            coverError: '',
            dragging: false,
            saving: false,
            activeStep: 1,
            nextVariantKey: (old.variants || this.initialVariants).length
        };
    },
    methods: {
        addVariant()
        {
            this.variants.push({
                key: 'variant-' + this.nextVariantKey++,
                label: '',
                color: '',
                material: '',
                size: '',
                model: '',
                price: '',
                collapsed: false
            });
        },
        removeVariant(index)
        {
            this.variants.splice(index, 1);
        },
        selectFile(event)
        {
            const file = event.target.files && event.target.files[0];

            this.coverError = '';

            if (!file)
            {
                return;
            }

            if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type))
            {
                this.resetCover();
                this.coverError = 'Format foto harus JPG, PNG, atau WEBP.';
                return;
            }

            if (file.size > 4 * 1024 * 1024)
            {
                this.resetCover();
                this.coverError = 'Ukuran foto melebihi 4 MB.';
                return;
            }

            this.preview = URL.createObjectURL(file);
            this.fileName = file.name + ' · ' + (file.size / 1048576).toFixed(1) + ' MB';
        },
        handleDrop(event)
        {
            this.dragging = false;
            const files = event.dataTransfer.files;

            if (!files.length)
            {
                return;
            }

            const transfer = new DataTransfer();
            transfer.items.add(files[0]);
            this.$refs.file.files = transfer.files;
            this.selectFile({ target: this.$refs.file });
        },
        resetCover()
        {
            this.$refs.file.value = '';
            this.preview = this.existingCover;
            this.fileName = this.existingCover ? 'Foto saat ini' : '';
            this.coverError = '';
        },
        goTo(id)
        {
            const target = document.getElementById(id);

            if (target)
            {
                target.scrollIntoView({ behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth', block: 'start' });
            }
        }
    }
};
</script>

<style>

    .cg-page { --cg-gold: var(--kf-gold, #d9ad45); --cg-gold-light: var(--kf-gold-light, #f7e2a0); --cg-deep: var(--kf-gold-deep, #8a6414); --cg-ink: #17140e; --cg-line: #e7dfcd; --cg-soft: #faf6ec; --cg-muted: #7b7566; --cg-danger: #b4322a; --cg-metal: var(--kf-gold-metal, linear-gradient(135deg, #fbeab0 0%, #dcb04a 42%, #a87b1c 68%, #f1d27c 100%)); max-width: 64rem; margin: 0 auto; font-family: var(--kf-sans, system-ui, sans-serif); color: var(--cg-ink); }
    .cg-page *, .cg-page *::before, .cg-page *::after { box-sizing: border-box; }
    .cg-page [hidden] { display: none !important; }
    .cg-page svg { width: 20px; height: 20px; flex: none; fill: none; stroke: currentColor; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; }
    .cg-page a { text-decoration: none; color: inherit; }

    /* Pengantar */
    .cg-intro { display: flex; align-items: flex-start; justify-content: space-between; gap: 12px; margin-bottom: 16px; }
    .cg-crumb { margin: 0; font-size: 11px; font-weight: 800; letter-spacing: .18em; text-transform: uppercase; color: var(--cg-deep); }
    .cg-intro p:last-child { margin: 6px 0 0; font-size: 14px; line-height: 1.5; color: var(--cg-muted); }
    .cg-back { flex: none; display: grid; place-items: center; width: 46px; height: 46px; border: 1px solid var(--cg-line); border-radius: 15px; background: #fff; color: var(--cg-ink); transition: border-color .2s, transform .12s; }
    .cg-back:hover { border-color: var(--cg-gold); }
    .cg-back:active { transform: scale(.94); }

    /* Langkah */
    .cg-steps { display: grid; grid-template-columns: repeat(3, 1fr); gap: 8px; margin-bottom: 16px; }
    .cg-step { display: flex; align-items: center; justify-content: center; gap: 8px; min-height: 46px; padding: 0 6px; border: 1px solid var(--cg-line); border-radius: 15px; background: #fff; font-size: 12px; font-weight: 700; color: var(--cg-muted); transition: .2s; }
    .cg-step b { display: grid; place-items: center; flex: none; width: 22px; height: 22px; border-radius: 50%; background: #efe8d6; color: var(--cg-deep); font-size: 11px; }
    .cg-step.is-on { border-color: var(--cg-gold); background: #fffaf0; color: var(--cg-ink); }
    .cg-step.is-on b { background: var(--cg-metal); color: #0b0a08; }

    /* Notifikasi */
    .cg-alert { margin-bottom: 16px; padding: 14px 16px; border: 1px solid #f0c3bd; border-radius: 16px; background: #fdf0ee; color: #8e2a20; font-size: 14px; line-height: 1.5; }
    .cg-alert ul { margin: 8px 0 0; padding-left: 18px; }

    /* Kartu */
    .cg-card { margin-bottom: 16px; border: 1px solid var(--cg-line); border-radius: 24px; background: #fff; box-shadow: 0 16px 32px -26px rgba(23, 20, 14, .55); scroll-margin-top: 96px; }
    .cg-card-head { display: flex; align-items: center; gap: 12px; padding: 18px 18px 8px; }
    .cg-badge { display: grid; place-items: center; flex: none; width: 42px; height: 42px; border-radius: 14px; background: var(--cg-ink); color: var(--cg-gold-light); }
    .cg-card-head h3 { margin: 0; font: 700 23px/1.15 var(--kf-serif, Georgia, serif); }
    .cg-card-head p { margin: 3px 0 0; font-size: 12.5px; line-height: 1.4; color: var(--cg-muted); }
    .cg-card-body { display: grid; gap: 18px; padding: 14px 18px 20px; }
    details.cg-card > summary { list-style: none; cursor: pointer; }
    details.cg-card > summary::-webkit-details-marker { display: none; }
    details.cg-card > summary .cg-card-head { padding-bottom: 18px; }
    details.cg-card[open] > summary .cg-card-head { padding-bottom: 8px; }
    .cg-pill { margin-left: auto; padding: 4px 10px; border-radius: 999px; background: #f4ecd6; color: var(--cg-deep); font-size: 11px; font-weight: 800; letter-spacing: .04em; }
    details > summary .cg-chev { transition: transform .2s; color: var(--cg-muted); }
    details[open] > summary .cg-chev { transform: rotate(180deg); }

    /* Form */
    .cg-grid { display: grid; gap: 18px; }
    .cg-grid.c2 { grid-template-columns: 1fr; }
    .cg-grid.item { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px; }
    .cg-grid .w2 { grid-column: 1 / -1; }
    .cg-field { display: grid; gap: 7px; min-width: 0; align-content: start; }
    .cg-label { display: flex; align-items: center; gap: 4px; font-size: 13px; font-weight: 700; color: #3b362b; }
    .cg-req { color: var(--cg-danger); }
    .cg-opt { font-weight: 500; color: #a39d8c; }
    .cg-input, .cg-textarea { display: block; width: 100%; min-height: 52px; padding: 0 14px; border: 1.5px solid var(--cg-line); border-radius: 15px; background: var(--cg-soft); color: var(--cg-ink); font: 500 16px var(--kf-sans, system-ui, sans-serif); outline: none; transition: border-color .2s, box-shadow .2s, background .2s; -webkit-appearance: none; appearance: none; }
    .cg-textarea { padding: 13px 14px; min-height: 96px; line-height: 1.45; resize: vertical; }
    .cg-input::placeholder, .cg-textarea::placeholder { color: #aaa38f; }
    .cg-input:focus, .cg-textarea:focus { border-color: var(--cg-gold); background: #fff; box-shadow: 0 0 0 4px rgba(217, 173, 69, .22); }
    .cg-input.is-invalid, .cg-textarea.is-invalid { border-color: #c9473b; }
    .cg-input[type=number] { -moz-appearance: textfield; }
    .cg-input[type=number]::-webkit-outer-spin-button, .cg-input[type=number]::-webkit-inner-spin-button { -webkit-appearance: none; margin: 0; }
    .cg-help { margin: 0; font-size: 12px; line-height: 1.5; color: var(--cg-muted); }
    .cg-err { margin: 0; font-size: 12px; font-weight: 700; color: var(--cg-danger); }
    .cg-affix { position: relative; }
    .cg-affix > span { position: absolute; top: 50%; left: 14px; transform: translateY(-50%); font-size: 13px; font-weight: 800; color: var(--cg-deep); pointer-events: none; }
    .cg-affix .cg-input { padding-left: 42px; }

    /* Chip */
    .cg-chips { display: flex; flex-wrap: wrap; gap: 8px; }
    .cg-chip { position: relative; display: block; }
    .cg-chip input { position: absolute; inset: 0; width: 100%; height: 100%; margin: 0; opacity: 0; cursor: pointer; }
    .cg-chip span { display: inline-flex; align-items: center; min-height: 44px; padding: 0 20px; border: 1.5px solid var(--cg-line); border-radius: 999px; background: #fff; color: #4a4538; font: 700 13px var(--kf-sans, system-ui, sans-serif); transition: .15s; }
    .cg-chip input:checked + span { border-color: var(--cg-ink); background: var(--cg-ink); color: var(--cg-gold-light); }
    .cg-chip input:focus-visible + span { outline: 2px solid var(--cg-gold); outline-offset: 2px; }

    /* Foto */
    .cg-drop { position: relative; display: grid; place-items: center; min-height: 230px; padding: 22px; overflow: hidden; border: 1.5px dashed #e2d3a8; border-radius: 20px; background: #fffaf0; text-align: center; transition: border-color .2s, background .2s; }
    .cg-drop:hover, .cg-drop.is-over { border-color: var(--cg-gold); background: #fff4d6; }
    .cg-drop:focus-within { outline: 2px solid var(--cg-gold); outline-offset: 2px; }
    .cg-drop input[type=file] { position: absolute; inset: 0; z-index: 1; width: 100%; height: 100%; margin: 0; padding: 0; opacity: 0; cursor: pointer; }
    .cg-drop-empty { pointer-events: none; }
    .cg-drop-ico { display: grid; place-items: center; width: 54px; height: 54px; margin: 0 auto 12px; border-radius: 18px; background: var(--cg-ink); color: var(--cg-gold-light); }
    .cg-drop-empty b { display: block; font-size: 15px; font-weight: 800; }
    .cg-drop-empty span { display: block; margin-top: 4px; font-size: 12.5px; color: var(--cg-muted); }
    .cg-drop-preview { position: absolute; inset: 0; display: none; background: var(--cg-ink); }
    .cg-drop-preview img { display: block; width: 100%; height: 100%; object-fit: cover; }
    .cg-drop-preview::after { content: ''; position: absolute; inset: 0; pointer-events: none; background: linear-gradient(180deg, rgba(0, 0, 0, .55), transparent 30%, transparent 58%, rgba(0, 0, 0, .7)); }
    .cg-drop.has-preview { border-style: solid; border-color: var(--cg-gold); }
    .cg-drop.has-preview .cg-drop-preview { display: block; }
    .cg-drop.has-preview .cg-drop-empty { display: none; }
    .cg-drop-name { position: absolute; top: 12px; left: 14px; right: 14px; z-index: 2; margin: 0; overflow: hidden; text-align: left; font-size: 12.5px; font-weight: 600; color: #fff; text-overflow: ellipsis; white-space: nowrap; text-shadow: 0 1px 3px rgba(0, 0, 0, .6); pointer-events: none; }
    .cg-drop-actions { position: absolute; left: 12px; right: 12px; bottom: 12px; z-index: 2; display: none; gap: 8px; }
    .cg-drop.has-preview .cg-drop-actions { display: flex; }
    .cg-drop-actions button { flex: 1; min-height: 44px; border: 1px solid rgba(247, 226, 160, .55); border-radius: 14px; background: rgba(14, 12, 9, .72); -webkit-backdrop-filter: blur(8px); backdrop-filter: blur(8px); color: var(--cg-gold-light); font: 800 13px var(--kf-sans, system-ui, sans-serif); cursor: pointer; }

    /* Variasi */
    .cg-items { display: grid; gap: 14px; }
    .cg-item { overflow: hidden; border: 1.5px solid var(--cg-line); border-radius: 22px; background: #fffdf8; animation: cg-rise .25s ease both; transition: opacity .18s, transform .18s; }
    .cg-item.is-leaving { opacity: 0; transform: scale(.98); }
    .cg-item-head { display: flex; align-items: center; gap: 2px; padding: 4px 6px 4px 6px; }
    .cg-toggle { display: flex; align-items: center; flex: 1; gap: 12px; min-width: 0; min-height: 62px; padding: 6px 8px; border: 0; background: none; text-align: left; font-family: inherit; color: inherit; cursor: pointer; }
    .cg-num { display: grid; place-items: center; flex: none; width: 36px; height: 36px; border-radius: 12px; background: var(--cg-metal); color: #0b0a08; font-size: 13px; font-weight: 800; }
    .cg-item-text { flex: 1; min-width: 0; }
    .cg-item-title { display: block; overflow: hidden; font-size: 15px; font-weight: 700; text-overflow: ellipsis; white-space: nowrap; }
    .cg-item-text small { display: block; overflow: hidden; margin-top: 2px; font-size: 12px; color: var(--cg-muted); text-overflow: ellipsis; white-space: nowrap; }
    .cg-toggle .cg-chev { color: var(--cg-muted); transition: transform .2s; }
    .cg-item.is-collapsed .cg-toggle .cg-chev { transform: rotate(-90deg); }
    .cg-iconbtn { display: grid; place-items: center; flex: none; width: 44px; height: 44px; border: 0; border-radius: 14px; background: transparent; color: var(--cg-muted); cursor: pointer; transition: .15s; }
    .cg-iconbtn:hover { background: #f7f1e0; color: var(--cg-deep); }
    .cg-iconbtn.is-danger { color: var(--cg-danger); }
    .cg-iconbtn.is-danger:hover { background: #fdf0ee; }
    .cg-item-body { padding: 16px; border-top: 1px dashed var(--cg-line); }
    .cg-item.is-collapsed .cg-item-body { display: none; }
    .cg-empty { padding: 26px 18px; border: 1.5px dashed #e2d3a8; border-radius: 20px; background: #fffaf0; text-align: center; font-size: 13.5px; line-height: 1.5; color: var(--cg-muted); }
    .cg-add { display: flex; align-items: center; justify-content: center; gap: 10px; width: 100%; min-height: 56px; border: 1.5px dashed var(--cg-gold); border-radius: 18px; background: #fffaf0; color: #6e4f0c; font: 800 14px var(--kf-sans, system-ui, sans-serif); cursor: pointer; transition: .15s; }
    .cg-add:hover { background: #fff3d2; }
    .cg-add:active { transform: scale(.98); }

    /* Saklar */
    .cg-switch { display: flex; align-items: center; gap: 14px; padding: 18px; cursor: pointer; }
    .cg-switch input { position: absolute; opacity: 0; width: 0; height: 0; pointer-events: none; }
    .cg-track { position: relative; flex: none; width: 52px; height: 30px; border-radius: 999px; background: #ddd5c0; transition: background .2s; }
    .cg-track::after { content: ''; position: absolute; top: 3px; left: 3px; width: 24px; height: 24px; border-radius: 50%; background: #fff; box-shadow: 0 1px 3px rgba(0, 0, 0, .3); transition: transform .2s cubic-bezier(.3, .7, .3, 1); }
    .cg-switch input:checked + .cg-track { background: var(--cg-metal); }
    .cg-switch input:checked + .cg-track::after { transform: translateX(22px); }
    .cg-switch input:focus-visible + .cg-track { outline: 2px solid var(--cg-gold); outline-offset: 3px; }
    .cg-switch-text b { display: block; font-size: 15px; font-weight: 800; }
    .cg-switch-text small { display: block; margin-top: 3px; font-size: 12.5px; line-height: 1.4; color: var(--cg-muted); }

    /* Bilah simpan */
    .cg-bar { position: sticky; z-index: 20; bottom: calc(env(safe-area-inset-bottom, 0px) + 94px); display: flex; align-items: center; gap: 12px; padding: 12px 12px 12px 18px; border: 1px solid rgba(217, 173, 69, .5); border-radius: 24px; background: rgba(14, 12, 9, .96); -webkit-backdrop-filter: blur(14px); backdrop-filter: blur(14px); box-shadow: 0 22px 42px -16px rgba(11, 10, 8, .75); color: #fff; }
    .cg-bar-info { flex: 1; min-width: 0; }
    .cg-bar-info > span { display: block; font-size: 10px; font-weight: 700; letter-spacing: .18em; text-transform: uppercase; color: var(--cg-gold); }
    .cg-bar-info strong { display: block; overflow: hidden; font: 700 25px/1.15 var(--kf-serif, Georgia, serif); color: var(--cg-gold-light); text-overflow: ellipsis; white-space: nowrap; }
    .cg-bar-info small { display: block; overflow: hidden; font-size: 11px; color: #a89f8a; text-overflow: ellipsis; white-space: nowrap; }
    .cg-save { display: flex; align-items: center; gap: 8px; flex: none; min-height: 54px; padding: 0 20px; border: 0; border-radius: 17px; background: var(--cg-metal); color: #0b0a08; font: 800 14px var(--kf-sans, system-ui, sans-serif); cursor: pointer; box-shadow: 0 8px 20px -8px rgba(217, 173, 69, .7); transition: transform .12s, opacity .2s; }
    .cg-save:active { transform: scale(.96); }
    .cg-save[disabled] { opacity: .65; cursor: wait; }

    .cg-page :focus-visible { outline: 2px solid var(--cg-gold); outline-offset: 2px; }
    @keyframes cg-rise { from { opacity: 0; transform: translateY(8px); } to { opacity: 1; transform: none; } }

    @media (min-width: 640px) {
        .cg-grid.c2 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .cg-grid .span2 { grid-column: 1 / -1; }
        .cg-card-head, .cg-card-body { padding-left: 26px; padding-right: 26px; }
        .cg-item-body { padding: 18px 22px 18px; }
        .cg-switch { padding: 20px 26px; }
    }
    @media (min-width: 768px) {
        .cg-grid.item { grid-template-columns: repeat(4, minmax(0, 1fr)); }
        .cg-grid.item .w2 { grid-column: span 2; }
    }
    @media (min-width: 1024px) {
        .cg-bar { bottom: 16px; }
    }
    @media (max-width: 380px) {
        .cg-save-text { display: none; }
        .cg-save { padding: 0 16px; }
    }
    @media (prefers-reduced-motion: reduce) {
        .cg-page * { transition: none !important; animation: none !important; }
    }

</style>
