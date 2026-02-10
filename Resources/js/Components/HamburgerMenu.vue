<template>
    <div>

        <button @click="toggleMenu" class="p-2 rounded-md " :class="{ 'modal': isOpen }">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                class="transition-transform duration-200" :class="{ 'rotate-90': isOpen }">
                <line x1="4" x2="20" y1="6" y2="6" />
                <line x1="4" x2="20" y1="12" y2="12" />
                <line x1="4" x2="20" y1="18" y2="18" />
            </svg>
        </button>

        <div v-if="isOpen" @click="closeMenu" class="fixed inset-0 z-40"></div>

        <div class="fixed left-0 top-0 h-full w-80 shadow-xl z-50 card transform transition-transform duration-300 ease-in-out"
            :class="{ '-translate-x-full': !isOpen, 'translate-x-0': isOpen }">

            <div class="flex items-center justify-between p-4 border-b ">
                <h2 class="text-lg font-semibold ">{{ t('navbar.categories') }}</h2>
                <button @click="closeMenu" class="p-2 rounded-md transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="18" y1="6" x2="6" y2="18" />
                        <line x1="6" y1="6" x2="18" y2="18" />
                    </svg>
                </button>
            </div>

            <div class="p-4 overflow-y-auto h-full">
                <div v-if="isLoadingCategories" class="py-8">
                    <SkeletonLoader v-for="i in 6" :key="i" variant="category" class="mb-2" />
                </div>

                <div v-else-if="error" class="text-center py-8 text-danger">
                    {{ error }}
                </div>

                <div v-else class="space-y-2">
                    <CategoryItem v-for="category in categories" :key="category.id" :category="category" />
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, onMounted, computed } from 'vue';
import { useI18n } from 'vue-i18n';
import { useCategoriesStore } from '@Ecommerce/Stores/categories';
import CategoryItem from '@Ecommerce/Components/CategoryItem.vue';
import SkeletonLoader from '@Ecommerce/Components/SkeletonLoader.vue';

const { t } = useI18n();
const categoriesStore = useCategoriesStore();

const isOpen = ref(false);
const categories = computed(() => categoriesStore.categories);
const isLoadingCategories = computed(() => categoriesStore.isLoading);
const error = computed(() => categoriesStore.error);

function toggleMenu() {
    isOpen.value = !isOpen.value;
    if (isOpen.value && !categoriesStore.isLoading && (!categoriesStore.hasCategories || !categoriesStore.isCacheValid)) {
        categoriesStore.fetchCategories();
    }
}

function closeMenu() {
    isOpen.value = false;
}

onMounted(async () => {
    if (!categoriesStore.hasCategories || categoriesStore.categories.length === 0) {
        categoriesStore.clearCache();
        await categoriesStore.fetchCategories();
    }
});
</script>

<style scoped>
.category-item {
    border-bottom: 1px solid #e5e7eb;
}

.category-item:last-child {
    border-bottom: none;
}

.dark .category-item {
    border-bottom-color: #374151;
}
</style>
