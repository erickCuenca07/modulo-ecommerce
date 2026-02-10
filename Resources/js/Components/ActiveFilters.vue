<template>
    <div v-if="hasActiveFilters" class="mb-4">
        <div class="flex flex-wrap gap-2 items-center">
            <span class="text-sm font-medium text-gray-700 dark:text-gray-300">{{ t('filters.active_filters')
                }}:</span>

            <div v-for="brandSlug in activeBrands" :key="`brand-${brandSlug}`"
                class="flex items-center gap-1 bg-blue-100 dark:bg-blue-900/30 text-blue-800 dark:text-blue-200 px-2 py-1 rounded-full text-sm">
                <span>{{ getBrandName(brandSlug) }}</span>
                <button @click="removeBrand(brandSlug)"
                    class="ml-1 text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-200">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12">
                        </path>
                    </svg>
                </button>
            </div>

            <div v-if="hasPriceFilter"
                class="flex items-center gap-1 bg-green-100 dark:bg-green-900/30 text-green-800 dark:text-green-200 px-2 py-1 rounded-full text-sm">
                <span>{{ formatPriceRange() }}</span>
                <button @click="clearPriceFilter"
                    class="ml-1 text-green-600 hover:text-green-800 dark:text-green-400 dark:hover:text-green-200">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12">
                        </path>
                    </svg>
                </button>
            </div>

            <button @click="clearAllFilters"
                class="text-sm text-red-600 hover:text-red-800 dark:text-red-400 dark:hover:text-red-200 underline">
                {{ t('filters.clear_all_filters') }}
            </button>
        </div>
    </div>
</template>

<script setup>
import { computed } from 'vue';
import { useI18n } from 'vue-i18n';

const props = defineProps({
    filters: {
        type: Object,
        default: () => ({})
    },
    brands: {
        type: Array,
        default: () => []
    }
});

const emit = defineEmits(['remove-brand', 'clear-price', 'clear-all']);

const { t } = useI18n();

const activeBrands = computed(() => {
    return props.filters.brand ? props.filters.brand.split(',').filter(Boolean) : [];
});

const hasPriceFilter = computed(() => {
    return !!(props.filters.price_min || props.filters.price_max);
});

const hasActiveFilters = computed(() => {
    return activeBrands.value.length > 0 || hasPriceFilter.value;
});

function getBrandName(brandSlug) {
    const brand = props.brands.find(b => b.slug === brandSlug);
    return brand ? brand.name : `Brand ${brandSlug}`;
}

function formatPriceRange() {
    const min = props.filters.price_min;
    const max = props.filters.price_max;
    if (min && max) {
        return t('filters.price_range', { min, max });
    }
    if (min) {
        return t('filters.price_from', { min });
    }
    if (max) {
        return t('filters.price_to', { max });
    }
    return '';
}

function removeBrand(brandSlug) {
    const newBrands = activeBrands.value.filter(slug => slug !== brandSlug);
    emit('remove-brand', newBrands);
}

function clearPriceFilter() {
    emit('clear-price');
}

function clearAllFilters() {
    emit('clear-all');
}
</script>
