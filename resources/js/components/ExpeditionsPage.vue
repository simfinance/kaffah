<template>
    <div class="max-w-5xl mx-auto">
        <div class="flex flex-wrap items-center justify-between gap-3 mb-7">
            <div>
                <p class="text-xs font-bold tracking-widest text-yellow-700 uppercase">PENGATURAN TOKO</p>
                <h2 class="mt-2 text-3xl font-bold text-gray-900" style="font-family: var(--kf-serif);">Kelola Ekspedisi</h2>
                <p class="mt-2 text-sm leading-6 text-gray-500">Daftar ini digunakan sebagai pilihan ekspedisi pada form PO Jahit.</p>
            </div>
            <a :href="routes.settings" class="px-4 py-3 text-xs font-bold text-yellow-800 bg-white border border-yellow-200 rounded-xl">← Pengaturan</a>
        </div>

        <div v-if="success" class="p-4 mb-5 text-sm font-semibold text-green-800 bg-green-50 border border-green-200 rounded-xl">
            {{ success }}
        </div>

        <div v-if="errors.length" class="p-4 mb-5 text-sm text-red-700 bg-red-50 border border-red-200 rounded-xl">
            <strong>Periksa kembali data ekspedisi.</strong>
            <ul class="mt-2 pl-5 list-disc">
                <li v-for="(error, index) in errors" :key="index">{{ error }}</li>
            </ul>
        </div>

        <section class="p-5 mb-7 bg-white border border-yellow-200 rounded-2xl shadow-sm">
            <h3 class="mb-1 text-base font-bold text-gray-900">Tambah ekspedisi</h3>
            <p class="mb-5 text-xs text-gray-500">Tambahkan jasa pengiriman lain jika diperlukan.</p>

            <form method="POST" :action="routes.store" class="grid grid-cols-1 gap-4 md:grid-cols-3">
                <input type="hidden" name="_token" :value="csrf">
                <label class="block md:col-span-2">
                    <span class="block mb-2 text-xs font-bold text-gray-700">Nama ekspedisi</span>
                    <input type="text" name="name" :value="old.name || ''" placeholder="Contoh: JNE" required class="w-full px-4 py-3 text-sm border border-gray-200 rounded-xl focus:border-yellow-500 focus:outline-none">
                </label>
                <label class="block">
                    <span class="block mb-2 text-xs font-bold text-gray-700">Status</span>
                    <select name="is_active" required class="w-full px-4 py-3 text-sm border border-gray-200 rounded-xl focus:border-yellow-500 focus:outline-none">
                        <option value="1" selected>Aktif</option>
                        <option value="0">Nonaktif</option>
                    </select>
                </label>
                <div class="md:col-span-3">
                    <button type="submit" class="inline-flex items-center justify-center px-5 py-3 text-sm font-bold text-gray-900 bg-yellow-400 rounded-xl shadow-sm hover:bg-yellow-300">+ Tambahkan Ekspedisi</button>
                </div>
            </form>
        </section>

        <section class="p-5 bg-white border border-gray-200 rounded-2xl shadow-sm">
            <div class="flex items-center justify-between gap-3 mb-5">
                <div>
                    <h3 class="text-base font-bold text-gray-900">Daftar ekspedisi</h3>
                    <p class="mt-1 text-xs text-gray-500">{{ expeditions.length }} ekspedisi terdaftar</p>
                </div>
                <span class="px-3 py-1 text-xs font-bold text-green-700 bg-green-50 rounded-full">{{ activeCount }} aktif</span>
            </div>

            <template v-if="expeditions.length">
                <template v-for="expedition in expeditions">
                    <form :key="'edit-' + expedition.id" method="POST" :action="routes.update.replace('__ID__', expedition.id)" class="grid grid-cols-1 gap-3 p-4 mb-3 border border-gray-200 rounded-xl md:grid-cols-3">
                        <input type="hidden" name="_token" :value="csrf">
                        <input type="hidden" name="_method" value="PUT">
                        <label class="block md:col-span-2">
                            <span class="block mb-2 text-xs font-bold text-gray-700">Nama ekspedisi</span>
                            <input type="text" name="name" :value="expedition.name" required class="w-full px-3 py-2.5 text-sm border border-gray-200 rounded-lg focus:border-yellow-500 focus:outline-none">
                        </label>
                        <label class="block">
                            <span class="block mb-2 text-xs font-bold text-gray-700">Status</span>
                            <select name="is_active" required class="w-full px-3 py-2.5 text-sm border border-gray-200 rounded-lg focus:border-yellow-500 focus:outline-none">
                                <option value="1" :selected="expedition.is_active">Aktif</option>
                                <option value="0" :selected="!expedition.is_active">Nonaktif</option>
                            </select>
                        </label>
                        <div class="flex items-center justify-between gap-2 md:col-span-3">
                            <span class="text-xs font-semibold" :class="expedition.is_active ? 'text-green-700' : 'text-gray-500'">{{ expedition.is_active ? '● Aktif di form PO' : '○ Tidak ditampilkan' }}</span>
                            <div class="flex gap-2">
                                <button type="submit" class="px-4 py-2 text-xs font-bold text-gray-900 bg-yellow-300 rounded-lg hover:bg-yellow-200">Simpan</button>
                                <button type="submit" :form="'delete-expedition-' + expedition.id" class="px-4 py-2 text-xs font-bold text-red-700 bg-red-50 border border-red-100 rounded-lg hover:bg-red-100">Hapus</button>
                            </div>
                        </div>
                    </form>

                    <form :key="'delete-' + expedition.id" :id="'delete-expedition-' + expedition.id" method="POST" :action="routes.destroy.replace('__ID__', expedition.id)" :data-confirm="'Hapus ekspedisi ' + expedition.name + '?'" data-confirm-title="Hapus ekspedisi?" data-confirm-button="Ya, hapus">
                        <input type="hidden" name="_token" :value="csrf">
                        <input type="hidden" name="_method" value="DELETE">
                    </form>
                </template>
            </template>

            <div v-else class="py-10 text-center">
                <p class="text-sm font-semibold text-gray-700">Belum ada data ekspedisi.</p>
                <p class="mt-1 text-xs text-gray-500">Jalankan seeder atau tambahkan ekspedisi melalui formulir di atas.</p>
            </div>
        </section>
    </div>
</template>

<script>
export default
{
    props: {
        expeditions: {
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
            return this.expeditions.filter(expedition => expedition.is_active).length;
        }
    }
};
</script>
