<template>
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="max-w-2xl">
            <p class="text-sm font-bold tracking-widest uppercase text-yellow-700">Kaffah Store</p>
            <h1 class="mt-3 text-3xl md:text-4xl font-extrabold text-gray-900">{{ heading }}</h1>
            <p class="mt-3 text-gray-500">{{ description }}</p>
        </div>

        <div class="mt-8 grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
            <article v-for="product in products" :key="product.id" class="bg-white rounded-2xl border border-gray-100 overflow-hidden">
                <img v-if="product.cover_image" :src="product.cover_image" :alt="product.name" class="w-full h-52 object-cover">
                <div v-else class="w-full h-52 bg-gray-100 flex items-center justify-center text-sm text-gray-400">{{ catalogType === 'book' ? 'Sampul buku' : 'Foto produk' }}</div>
                <div class="p-4">
                    <p v-if="product.product_code" class="text-xs font-bold uppercase tracking-wide text-yellow-700">{{ product.product_code }}</p>
                    <p v-if="product.category" class="mt-1 text-xs text-gray-400">{{ product.category }}</p>
                    <h2 class="mt-1 font-semibold text-gray-900">{{ product.name }}</h2>
                    <p v-if="product.description" class="mt-2 text-sm text-gray-500">{{ product.description }}</p>

                    <template v-if="catalogType === 'book'">
                        <p v-if="product.details.author" class="mt-2 text-xs text-gray-500">Penulis: {{ product.details.author }}</p>
                        <p v-if="product.details.publisher" class="mt-1 text-xs text-gray-500">Penerbit: {{ product.details.publisher }}</p>
                    </template>
                    <template v-else>
                        <p v-if="specifications(product).length" class="mt-2 text-xs leading-relaxed text-gray-500">{{ specifications(product).join(' · ') }}</p>
                        <p v-if="product.details.request" class="mt-2 text-xs text-gray-500">{{ product.details.request }}</p>
                    </template>

                    <div v-if="product.variants.length" class="mt-3 space-y-2 border-t border-gray-100 pt-3">
                        <p class="text-xs font-bold text-gray-700">Pilihan tersedia</p>
                        <div v-for="variant in product.variants" :key="variant.id" class="text-xs text-gray-500">
                            <span class="font-semibold text-gray-700">{{ variant.label }}</span>
                            <span v-if="variant.attributes.length"> · {{ variant.attributes.join(' · ') }}</span>
                            <span v-if="variant.price > 0" class="block mt-1 font-bold text-yellow-700">{{ formatPrice(variant.price) }}</span>
                        </div>
                    </div>

                    <p v-if="product.price > 0" class="mt-3 text-lg font-extrabold text-yellow-700">{{ formatPrice(product.price) }}</p>
                </div>
            </article>

            <div v-if="!products.length" class="col-span-full rounded-2xl border border-dashed border-gray-300 bg-white p-12 text-center text-gray-500">
                Belum ada produk yang ditampilkan.
            </div>
        </div>

        <div v-if="paginationHtml" class="max-w-7xl mx-auto pb-12" v-html="paginationHtml"></div>
    </section>
</template>

<script>
export default
{
    props: {
        heading: {
            type: String,
            required: true
        },
        description: {
            type: String,
            default: ''
        },
        catalogType: {
            type: String,
            default: 'fashion'
        },
        products: {
            type: Array,
            default: () => []
        },
        paginationHtml: {
            type: String,
            default: ''
        }
    },
    methods: {
        specifications(product)
        {
            return [
                product.details.material,
                product.details.dimension,
                product.details.model
            ].filter(Boolean);
        },
        formatPrice(value)
        {
            return 'Rp ' + new Intl.NumberFormat('id-ID').format(Number(value || 0));
        }
    }
};
</script>
