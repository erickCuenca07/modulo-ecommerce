<template>
    <app>
        <div class="max-w-screen-2xl mx-auto py-8 px-4">
            <div class="mb-8">
                <h1 class="text-3xl font-bold mb-2">
                    {{ t('search.results_title') }}
                </h1>
                <p class="text-gray-600">
                    {{ products.total }} {{ t('search.products_found', products.total) }} {{ t('search.for') }} "{{
                    searchQuery }}"
                </p>
            </div>

            <div class="flex flex-col md:flex-row gap-8">
                <aside class="hidden md:block w-64 flex-shrink-0">
                    <CategoryFilters :brands="brands" :current-filters="serverFilters" @filter="applyFilter"
                        :show-order="false" @price-change="handlePriceChange" />
                </aside>

                <div class="md:hidden mb-4">
                    <button @click="showFilters = true" class="btn-secondary px-4 py-2 rounded">{{ t('category.filter')
                        }}</button>
                    <div v-if="showFilters" class="fixed inset-0 z-50 bg-black bg-opacity-30 flex justify-end">
                        <div class="bg-white dark:bg-gray-900 w-3/4 h-full p-4 shadow-lg">
                            <div class="flex justify-between items-center mb-4">
                                <h3 class="text-lg font-bold">{{ t('filters.title') }}</h3>
                                <button @click="showFilters = false" class="text-2xl">&times;</button>
                            </div>
                            <CategoryFilters :brands="brands" :current-filters="serverFilters" @filter="applyFilter"
                                mode="search" title="Filtros de búsqueda" :show-order="true" />
                        </div>
                    </div>
                </div>

                <div class="flex-1 relative">
                    <ActiveFilters :filters="serverFilters" :brands="brands" @remove-brand="handleRemoveBrand"
                        @clear-price="handleClearPrice" @clear-all="handleClearAllFilters" />
                    <div class="flex flex-col md:flex-row md:items-end md:justify-between mb-4 gap-4">
                        <div class="flex gap-2 items-center">
                            <span class="text-sm font-medium mr-2">{{ t('category.view') }}:</span>
                            <button v-for="n in [2, 3, 4, 5]" :key="n" @click="setColumns(n)"
                                :class="['px-3 py-1 rounded border', columns === n ? 'bg-blue-600 text-white border-blue-600' : 'bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-200 border-gray-300 dark:border-gray-700']">
                                <svg v-if="n === 2" xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <rect x="3" y="4" width="7" height="7" rx="2" />
                                    <rect x="14" y="4" width="7" height="7" rx="2" />
                                    <rect x="3" y="13" width="7" height="7" rx="2" />
                                    <rect x="14" y="13" width="7" height="7" rx="2" />
                                </svg>
                                <svg v-else-if="n === 3" xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <rect x="2" y="4" width="6" height="6" rx="2" />
                                    <rect x="9" y="4" width="6" height="6" rx="2" />
                                    <rect x="16" y="4" width="6" height="6" rx="2" />
                                    <rect x="2" y="14" width="6" height="6" rx="2" />
                                    <rect x="9" y="14" width="6" height="6" rx="2" />
                                    <rect x="16" y="14" width="6" height="6" rx="2" />
                                </svg>
                                <svg v-else-if="n === 4" xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <rect x="2" y="4" width="4" height="4" rx="1" />
                                    <rect x="7" y="4" width="4" height="4" rx="1" />
                                    <rect x="12" y="4" width="4" height="4" rx="1" />
                                    <rect x="17" y="4" width="4" height="4" rx="1" />
                                    <rect x="2" y="10" width="4" height="4" rx="1" />
                                    <rect x="7" y="10" width="4" height="4" rx="1" />
                                    <rect x="12" y="10" width="4" height="4" rx="1" />
                                    <rect x="17" y="10" width="4" height="4" rx="1" />
                                </svg>
                                <svg v-else-if="n === 5" xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <rect x="2" y="4" width="3" height="3" rx="0.5" />
                                    <rect x="6" y="4" width="3" height="3" rx="0.5" />
                                    <rect x="10" y="4" width="3" height="3" rx="0.5" />
                                    <rect x="14" y="4" width="3" height="3" rx="0.5" />
                                    <rect x="18" y="4" width="3" height="3" rx="0.5" />
                                    <rect x="2" y="8" width="3" height="3" rx="0.5" />
                                    <rect x="6" y="8" width="3" height="3" rx="0.5" />
                                    <rect x="10" y="8" width="3" height="3" rx="0.5" />
                                    <rect x="14" y="8" width="3" height="3" rx="0.5" />
                                    <rect x="18" y="8" width="3" height="3" rx="0.5" />
                                </svg>
                                <span class="ml-1">{{ n }}</span>
                            </button>
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">{{ t('category.sort_by') }}</label>
                            <select v-model="localFilters.order"
                                class="form-select rounded border-gray-300 dark:bg-gray-800 dark:text-white">
                                <option value="">{{ t('category.sort_default') }}</option>
                                <option value="price_asc">{{ t('category.sort_price_asc') }}</option>
                                <option value="price_desc">{{ t('category.sort_price_desc') }}</option>
                                <option value="name_asc">{{ t('category.sort_name_asc') }}</option>
                                <option value="name_desc">{{ t('category.sort_name_desc') }}</option>
                            </select>
                        </div>
                    </div>

                    <div v-if="isLoadingProducts" class="my-10">
                        <SkeletonGrid variant="product-card" :count="6" :columns="1" :md-columns="2" :lg-columns="4"
                            :xl-columns="5" />
                    </div>

                    <div v-else-if="products.data && products.data.length > 0" :class="productGridClass + ' gap-6'">
                        <ProductCard v-for="product in sortedProducts" :key="product.id" :product="product" />
                    </div>

                    <div v-else class="text-center py-12">
                        <div class="text-6xl mb-4">🔍</div>
                        <h2 class="text-xl font-semibold mb-2">{{ t('search.no_results_title') }}</h2>
                        <p class="text-gray-600 mb-6">
                            {{ t('search.no_results_message') }} "{{ searchQuery }}"
                        </p>
                        <Link href="/" class="btn-cart px-6 py-2 rounded-lg">
                        {{ t('search.back_to_home') }}
                        </Link>
                    </div>

                    <div ref="loadMoreIntersect" class="h-20 flex justify-center items-center mt-4">
                        <div v-if="loadingMore"
                            class="animate-spin h-8 w-8 border-4 border-blue-500 border-t-transparent rounded-full">
                        </div>
                        <span v-else-if="!nextPageUrl && sortedProducts.length > 0" class="text-gray-500 text-sm">
                            {{ t('category.no_more_products') }}
                        </span>
                    </div>

                </div>
            </div>
        </div>
    </app>
</template>

<script setup>
import { ref, watch, computed, onMounted, onUnmounted } from 'vue';
import { useI18n } from 'vue-i18n';
import { router } from '@inertiajs/vue3';
import app from '@Ecommerce/Layouts/App.vue';
import ProductCard from '@Ecommerce/Components/ProductCard.vue';
import SkeletonGrid from '@Ecommerce/Components/SkeletonGrid.vue';
import CategoryFilters from '@Ecommerce/Components/CategoryFilters.vue';
import ActiveFilters from '@Ecommerce/Components/ActiveFilters.vue';

const props = defineProps({
    products: Object,
    searchQuery: String,
    brands: Array,
    filters: Object
});

const { t } = useI18n();

const isLoadingProducts = ref(!props.products?.data?.length);
const showFilters = ref(false);
const columns = ref(3);
const allProducts = ref([...(props.products?.data ?? [])]);
const nextPageUrl = ref(props.products?.next_page_url ?? null);
const loadingMore = ref(false);
const loadMoreIntersect = ref(null);
const observerRef = ref(null);

const serverFilters = ref({
    brand: props.filters?.brand ?? '',
    price_min: props.filters?.price_min ?? '',
    price_max: props.filters?.price_max ?? '',
});

const localFilters = ref({
    order: props.filters?.order ?? ''
});

function setColumns(n) {
    columns.value = n;
}

const productGridClass = computed(() => {
    const c = columns.value;
    return `grid grid-cols-1 sm:grid-cols-${c} md:grid-cols-${c} lg:grid-cols-${c} xl:grid-cols-${c} 2xl:grid-cols-${c}`;
});

const sortedProducts = computed(() => {
    const products = [...(allProducts.value ?? [])];
    const order = localFilters.value.order;

    switch (order) {
        case 'price_asc':
            return products.sort((a, b) => a.price - b.price);
        case 'price_desc':
            return products.sort((a, b) => b.price - a.price);
        case 'name_asc':
            return products.sort((a, b) => (a.name ?? '').localeCompare(b.name ?? ''));
        case 'name_desc':
            return products.sort((a, b) => (b.name ?? '').localeCompare(a.name ?? ''));
        default:
            return products;
    }
});

function handlePriceChange(priceMin, priceMax) {
    applyFilter({
        price_min: priceMin ?? '',
        price_max: priceMax ?? ''
    });
}

function applyFilter(newFilters) {
    const updatedFilters = { ...serverFilters.value, ...newFilters };

    Object.keys(updatedFilters).forEach(key => {
        const v = updatedFilters[key];
        if (v === '' || v === null || v === undefined || (Array.isArray(v) && v.length === 0)) {
            delete updatedFilters[key];
        }
    });

    if (Array.isArray(updatedFilters.brand)) {
        updatedFilters.brand = updatedFilters.brand.join(',');
    }

    allProducts.value = [];
    nextPageUrl.value = null;
    loadingMore.value = false;

    router.visit(`/search?q=${encodeURIComponent(props.searchQuery)}`, {
        data: updatedFilters,
        preserveState: false,
        replace: true,
        onBefore: () => {
            allProducts.value = [];
            nextPageUrl.value = null;
            loadingMore.value = false;
        }
    });
}

function loadMore() {
    if (!nextPageUrl.value || loadingMore.value) return;

    loadingMore.value = true;

    router.get(nextPageUrl.value, {}, {
        preserveScroll: true,
        preserveState: true,
        replace: true,
        only: ['products'],
        onSuccess: (page) => {
            allProducts.value = [...allProducts.value, ...(page.props.products?.data ?? [])];
            nextPageUrl.value = page.props.products?.next_page_url ?? null;
            loadingMore.value = false;
        },
        onError: () => {
            loadingMore.value = false;
        }
    });
}

function handleRemoveBrand(newBrands) {
    applyFilter({ brand: newBrands.join(',') });
}

function handleClearPrice() {
    applyFilter({ price_min: '', price_max: '' });
}

function handleClearAllFilters() {
    applyFilter({ brand: '', price_min: '', price_max: '' });
}

onMounted(() => {
    observerRef.value = new IntersectionObserver((entries) => {
        const entry = entries[0];
        if (entry?.isIntersecting && nextPageUrl.value && !loadingMore.value) {
            loadMore();
        }
    }, { rootMargin: '200px' });

    if (loadMoreIntersect.value) {
        observerRef.value.observe(loadMoreIntersect.value);
    }
});

onUnmounted(() => {
    observerRef.value?.disconnect();
});

watch(() => props.products, (newProducts) => {
    if (newProducts?.current_page === 1) {
        allProducts.value = [...(newProducts.data ?? [])];
        nextPageUrl.value = newProducts.next_page_url ?? null;
    }
}, { immediate: true, deep: true });

watch(() => props.products, (newVal) => {
    isLoadingProducts.value = !newVal?.data?.length;
}, { immediate: true, deep: true });

watch(() => props.filters, (newFilters) => {
    if (newFilters) {
        localFilters.value.order = newFilters.order ?? '';
        serverFilters.value = {
            brand: newFilters.brand ?? '',
            price_min: newFilters.price_min ?? '',
            price_max: newFilters.price_max ?? '',
        };
    }
}, { immediate: true, deep: true });
</script>

<style scoped></style>
