<template>
    <div class="max-w-5xl mx-auto">
        <div class="mb-7">
            <p class="text-xs font-bold tracking-widest text-yellow-700 uppercase">PENGATURAN TOKO</p>
            <h2 class="mt-2 text-3xl font-bold text-gray-900" style="font-family: var(--kf-serif);">Kelola Rekening Bank</h2>
            <p class="mt-2 text-sm leading-6 text-gray-500">Tambahkan rekening tujuan transfer. Semua rekening yang aktif akan ditampilkan pada invoice agar pelanggan dapat memilih.</p>
        </div>

        <div v-if="success" class="p-4 mb-5 text-sm font-semibold text-green-800 bg-green-50 border border-green-200 rounded-xl">
            {{ success }}
        </div>

        <div v-if="errors.length" class="p-4 mb-5 text-sm text-red-700 bg-red-50 border border-red-200 rounded-xl">
            <strong>Periksa kembali data rekening.</strong>
            <ul class="mt-2 pl-5 list-disc">
                <li v-for="(error, index) in errors" :key="index">{{ error }}</li>
            </ul>
        </div>

        <section class="p-5 mb-7 bg-white border border-yellow-200 rounded-2xl shadow-sm">
            <div class="mb-5">
                <h3 class="text-base font-bold text-gray-900">Tambah rekening bank</h3>
                <p class="mt-1 text-xs text-gray-500">Isi data rekening yang akan digunakan untuk pembayaran.</p>
            </div>

            <form method="POST" :action="routes.store" class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <input type="hidden" name="_token" :value="csrf">
                <label class="block">
                    <span class="block mb-2 text-xs font-bold text-gray-700">Nama bank</span>
                    <input type="text" name="bank_name" :value="old.bank_name || ''" placeholder="Contoh: Bank Syariah Indonesia" required class="w-full px-4 py-3 text-sm border border-gray-200 rounded-xl focus:border-yellow-500 focus:outline-none">
                </label>

                <label class="block">
                    <span class="block mb-2 text-xs font-bold text-gray-700">Nama pemilik rekening</span>
                    <input type="text" name="account_holder" :value="old.account_holder || ''" placeholder="Nama sesuai buku tabungan" required class="w-full px-4 py-3 text-sm border border-gray-200 rounded-xl focus:border-yellow-500 focus:outline-none">
                </label>

                <label class="block">
                    <span class="block mb-2 text-xs font-bold text-gray-700">Nomor rekening</span>
                    <input type="text" name="account_number" :value="old.account_number || ''" inputmode="numeric" placeholder="Masukkan nomor rekening" required class="w-full px-4 py-3 text-sm border border-gray-200 rounded-xl focus:border-yellow-500 focus:outline-none">
                </label>

                <label class="block">
                    <span class="block mb-2 text-xs font-bold text-gray-700">Status rekening</span>
                    <select name="is_active" required class="w-full px-4 py-3 text-sm border border-gray-200 rounded-xl focus:border-yellow-500 focus:outline-none">
                        <option value="1" selected>Aktif — tampil di invoice</option>
                        <option value="0">Nonaktif — sembunyikan dari invoice</option>
                    </select>
                </label>

                <div class="md:col-span-2">
                    <button type="submit" class="inline-flex items-center justify-center px-5 py-3 text-sm font-bold text-gray-900 bg-yellow-400 rounded-xl shadow-sm hover:bg-yellow-300">
                        + Tambahkan Rekening
                    </button>
                </div>
            </form>
        </section>

        <section class="p-5 bg-white border border-gray-200 rounded-2xl shadow-sm">
            <div class="flex items-center justify-between gap-3 mb-5">
                <div>
                    <h3 class="text-base font-bold text-gray-900">Daftar rekening</h3>
                    <p class="mt-1 text-xs text-gray-500">{{ accounts.length }} rekening terdaftar</p>
                </div>
                <span class="px-3 py-1 text-xs font-bold text-green-700 bg-green-50 rounded-full">{{ activeCount }} aktif</span>
            </div>

            <template v-if="accounts.length">
                <template v-for="account in accounts">
                    <form :key="'edit-' + account.id" method="POST" :action="routes.update.replace('__ID__', account.id)" class="p-4 mb-4 border border-gray-200 rounded-xl last:mb-0">
                        <input type="hidden" name="_token" :value="csrf">
                        <input type="hidden" name="_method" value="PUT">
                        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                            <label class="block">
                                <span class="block mb-2 text-xs font-bold text-gray-700">Nama bank</span>
                                <input type="text" name="bank_name" :value="account.bank_name" required class="w-full px-3 py-2.5 text-sm border border-gray-200 rounded-lg focus:border-yellow-500 focus:outline-none">
                            </label>

                            <label class="block">
                                <span class="block mb-2 text-xs font-bold text-gray-700">Nama pemilik rekening</span>
                                <input type="text" name="account_holder" :value="account.account_holder" required class="w-full px-3 py-2.5 text-sm border border-gray-200 rounded-lg focus:border-yellow-500 focus:outline-none">
                            </label>

                            <label class="block">
                                <span class="block mb-2 text-xs font-bold text-gray-700">Nomor rekening</span>
                                <input type="text" name="account_number" :value="account.account_number" required class="w-full px-3 py-2.5 text-sm border border-gray-200 rounded-lg focus:border-yellow-500 focus:outline-none">
                            </label>

                            <label class="block">
                                <span class="block mb-2 text-xs font-bold text-gray-700">Status</span>
                                <select name="is_active" required class="w-full px-3 py-2.5 text-sm border border-gray-200 rounded-lg focus:border-yellow-500 focus:outline-none">
                                    <option value="1" :selected="account.is_active">Aktif — tampil di invoice</option>
                                    <option value="0" :selected="!account.is_active">Nonaktif — sembunyikan dari invoice</option>
                                </select>
                            </label>
                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-3 mt-4">
                            <span class="text-xs font-semibold" :class="account.is_active ? 'text-green-700' : 'text-gray-500'">
                                {{ account.is_active ? '● Aktif di invoice' : '○ Tidak ditampilkan' }}
                            </span>
                            <div class="flex items-center gap-2">
                                <button type="submit" class="px-4 py-2 text-xs font-bold text-gray-900 bg-yellow-300 rounded-lg hover:bg-yellow-200">Simpan Perubahan</button>
                                <button type="submit" :form="'delete-bank-' + account.id" class="px-4 py-2 text-xs font-bold text-red-700 bg-red-50 border border-red-100 rounded-lg hover:bg-red-100">Hapus</button>
                            </div>
                        </div>
                    </form>

                    <form :key="'delete-' + account.id" :id="'delete-bank-' + account.id" method="POST" :action="routes.destroy.replace('__ID__', account.id)" :data-confirm="'Hapus rekening ' + account.bank_name + '?'" data-confirm-title="Hapus rekening bank?" data-confirm-button="Ya, hapus">
                        <input type="hidden" name="_token" :value="csrf">
                        <input type="hidden" name="_method" value="DELETE">
                    </form>
                </template>
            </template>

            <div v-else class="py-10 text-center">
                <p class="text-sm font-semibold text-gray-700">Belum ada rekening bank.</p>
                <p class="mt-1 text-xs text-gray-500">Tambahkan rekening melalui formulir di atas.</p>
            </div>
        </section>

        <div class="mt-5">
            <a :href="routes.settings" class="text-xs font-semibold text-yellow-800 hover:text-yellow-900">Kembali ke Pengaturan Toko →</a>
        </div>
    </div>
</template>

<script>
export default
{
    props: {
        accounts: {
            type: Array,
            default: () => []
        },
        csrf: {
            type: String,
            required: true
        },
        routes: {
            type: Object,
            required: true
        },
        success: {
            type: String,
            default: ''
        },
        errors: {
            type: Array,
            default: () => []
        },
        old: {
            type: Object,
            default: () => ({})
        }
    },
    computed: {
        activeCount()
        {
            return this.accounts.filter(account => account.is_active).length;
        }
    }
};
</script>
