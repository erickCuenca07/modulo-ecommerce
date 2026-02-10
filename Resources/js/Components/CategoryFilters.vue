<template>
  <div class="flex flex-wrap gap-4 items-end mb-6">
    <div class="w-full md:w-64">
      <label class="block text-sm font-medium mb-1">{{ t('filters.brands') }}</label>
      <div class="relative">
        <button
          type="button"
          class="w-full px-3 py-2 text-sm bg-white border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-800 dark:border-gray-600 dark:text-white"
          @click="toggleBrandsDropdown"
        >
          <span v-if="selectedBrands.length === 0" class="text-gray-500">{{ t('filters.all_brands') }}</span>
          <span v-else-if="selectedBrands.length === 1" class="text-gray-900 dark:text-white">
            {{ getBrandName(selectedBrands[0]) }}
          </span>
          <span v-else class="text-gray-900 dark:text-white">
            {{ selectedBrands.length }} {{ t('filters.brands_selected') }}
          </span>
          <svg class="absolute right-3 top-1/2 transform -translate-y-1/2 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
          </svg>
        </button>

        <div v-if="showBrandsDropdown" class="absolute z-50 w-full mt-1 bg-white border border-gray-300 rounded-lg shadow-lg dark:bg-gray-800 dark:border-gray-600">
          <div class="p-2">
            <input
              type="text"
              v-model="brandSearch"
              :placeholder="t('filters.search_brands')"
              class="w-full px-3 py-2 text-sm border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white"
            />

            <div class="mt-2 max-h-48 overflow-y-auto">
              <label
                v-for="brand in filteredBrands"
                :key="brand.id"
                class="flex items-center px-3 py-2 text-sm hover:bg-gray-100 dark:hover:bg-gray-700 cursor-pointer"
              >
                <input
                  type="checkbox"
                  :value="brand.id"
                  :checked="selectedBrands.includes(brand.slug)"
                  @change="toggleBrand(brand.slug)"
                  class="mr-3 rounded border-gray-300 text-blue-600 focus:ring-blue-500 dark:border-gray-600 cursor-pointer"
                />
                <span class="text-gray-900 dark:text-white">{{ brand.name }}</span>
              </label>
            </div>

            <div v-if="selectedBrands.length > 0" class="mt-2 pt-2 border-t border-gray-200 dark:border-gray-600">
              <button
                @click="clearAllBrands"
                class="w-full px-3 py-2 text-sm text-red-600 hover:bg-red-50 dark:hover:bg-red-900/20 rounded-md"
              >
                {{ t('filters.clear_all') }}
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div>
      <label class="block text-sm font-medium mb-1">{{ t('filters.price') }}</label>
      <div class="flex items-center gap-2">
        <input
          type="number"
          v-model.number="localPriceMin"
          :placeholder="t('filters.min')"
          class="form-input w-20 rounded border-gray-300 dark:bg-gray-800 dark:text-white"
          @input="debouncedPriceChange"
          min="0"
        />
        <span class="text-gray-500">-</span>
        <input
          type="number"
          v-model.number="localPriceMax"
          :placeholder="t('filters.max')"
          class="form-input w-20 rounded border-gray-300 dark:bg-gray-800 dark:text-white"
          @input="debouncedPriceChange"
          min="0"
        />
      </div>
    </div>

    <slot />
  </div>
</template>

<script setup>
import { ref, computed, watch, onMounted, onBeforeUnmount } from 'vue';
import { useI18n } from 'vue-i18n';

function debounce(func, wait) {
  let timeout;
  return function executedFunction(...args) {
    clearTimeout(timeout);
    timeout = setTimeout(() => {
      func(...args);
    }, wait);
  };
}

const props = defineProps({
  brands: {
    type: Array,
    default: () => []
  },
  currentFilters: {
    type: Object,
    default: () => ({})
  },
  mode: {
    type: String,
    default: 'category',
    validator: value => ['category', 'search'].includes(value)
  },
  title: {
    type: String,
    default: 'Filtros'
  },
  showOrder: {
    type: Boolean,
    default: true
  }
});

const emit = defineEmits(['filter', 'price-change']);

const { t } = useI18n();

const selectedBrands = ref([]);
const showBrandsDropdown = ref(false);
const brandSearch = ref('');
const localPriceMin = ref('');
const localPriceMax = ref('');

const filteredBrands = computed(() => {
  if (!brandSearch.value) return props.brands;
  return props.brands.filter(brand =>
    brand.name.toLowerCase().includes(brandSearch.value.toLowerCase())
  );
});

const filterTitle = computed(() => {
  return props.title || (props.mode === 'search' ? t('filters.search_filters') : t('filters.title'));
});

const debouncedPriceChange = debounce(() => {
  emit('price-change', localPriceMin.value, localPriceMax.value);
}, 500);

function toggleBrandsDropdown() {
  showBrandsDropdown.value = !showBrandsDropdown.value;
}

function handleClickOutside(event) {
  if (!event.target.closest('.relative')) {
    showBrandsDropdown.value = false;
  }
}

function toggleBrand(brandSlug) {
  const index = selectedBrands.value.findIndex(slug => slug === brandSlug);
  if (index > -1) {
    selectedBrands.value.splice(index, 1);
  } else {
    selectedBrands.value.push(brandSlug);
  }
  emit('filter', { brand: selectedBrands.value.join(',') });
}

function clearAllBrands() {
  selectedBrands.value = [];
  emit('filter', { brand: '' });
}

function getBrandName(brandSlug) {
  const brand = props.brands.find(b => b.slug === brandSlug);
  return brand ? brand.name : '';
}

watch(() => props.currentFilters, (newFilters) => {
  if (newFilters?.brand) {
    selectedBrands.value = newFilters.brand.split(',').filter(Boolean);
  } else {
    selectedBrands.value = [];
  }
  localPriceMin.value = newFilters?.price_min ?? '';
  localPriceMax.value = newFilters?.price_max ?? '';
}, { immediate: true, deep: true });

onMounted(() => {
  document.addEventListener('click', handleClickOutside);
});

onBeforeUnmount(() => {
  document.removeEventListener('click', handleClickOutside);
});
</script>

<style scoped>
.form-input, .form-select {
  min-width: 80px;
}
</style>
