<template>
  <div class="category-item">

    <div
      v-if="hasChildren"
      @click="toggleOpen"
      class="flex items-center justify-between p-3 rounded-lg cursor-pointer transition-colors"
    >
      <span class="font-medium ">{{ getTranslatedCategoryName(category) }}</span>
      <svg
        xmlns="http://www.w3.org/2000/svg"
        width="16"
        height="16"
        viewBox="0 0 24 24"
        fill="none"
        stroke="currentColor"
        stroke-width="2"
        stroke-linecap="round"
        stroke-linejoin="round"
        class="transition-transform duration-200"
        :class="{ 'rotate-90': open }"
      >
        <polyline points="6,9 12,15 18,9"/>
      </svg>
    </div>
    <div
      v-if="hasChildren"
      class="ml-4 space-y-1 overflow-hidden transition-all duration-300"
      :class="{ 'max-h-0': !open }"
    >
      <button
        class="block w-full text-left px-2 py-1 btn-menu rounded-md font-semibold transition mb-1"
        @click.stop="goToCategory(category)"
      >
        {{ t('navbar.view_all') }}
      </button>
      <CategoryItem
        v-for="child in category.children"
        :key="child.id"
        :category="child"
        @click="goToCategory(child)"
      />
    </div>
    <div
      v-else
      @click.stop="goToCategory(category)"
      class="p-3 rounded-lg cursor-pointer btn-menu font-medium transition"
    >
      <slot>{{ getTranslatedCategoryName(category) }}</slot>
    </div>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue';
import { useI18n } from 'vue-i18n';
import { useTranslations } from '@Ecommerce/Composables/useTranslations';
import { useCategoryTranslations } from '@Ecommerce/Composables/useCategoryTranslations';

const props = defineProps({
  category: { type: Object, required: true }
});

const { t } = useI18n();
const { navigateToItem } = useTranslations();
const { getTranslatedName: getTranslatedCategoryName } = useCategoryTranslations();

const open = ref(false);

const hasChildren = computed(() => props.category?.children?.length > 0);

function toggleOpen() {
  if (hasChildren.value) {
    open.value = !open.value;
  }
}

function goToCategory(category) {
  navigateToItem(category, 'category');
}
</script>

<style scoped>
.category-item:last-child {
  border-bottom: none;
}
</style>
