<template>
    <SkeletonLoader v-if="isLoadingProductCard" variant="product-card" />
    <div v-else
        class="card transition duration-300 cursor-pointer hover:-translate-y-2 shadow-md rounded-2xl overflow-hidden hover:shadow-lg flex flex-col ">
        <div class="relative">
            <img :src="getImage(listProducts.image)" :alt="listProducts.name"
                class="w-full h-50 object-contain bg-gray-50" ref="productImgRef"
                @click="goToProduct(listProducts)">

            <div class="absolute bottom-2 right-2 z-10" @click.stop>
                <WishlistButton :product-id="listProducts.id" />
            </div>

            <div class="absolute top-2 left-2 z-10 flex flex-col gap-1">
                <span v-for="tag in listProducts.tags" :key="tag.id"
                    class="text-xs px-2 py-1 rounded-full text-white font-semibold"
                    :style="{ backgroundColor: tag.color }" @click="goToProduct(listProducts)">
                    {{ getTranslatedTagName(tag) }}
                </span>
            </div>
        </div>

        <div class="p-4">
            <div v-if="listProducts.category" class="text-xs text-gray-500 dark:text-gray-400 mb-1"
                @click="goToProduct(listProducts)">
                {{ getTranslatedCategoryName(listProducts.category) }}
            </div>

            <h3 class="text-md font-semibold min-h-[48px] line-clamp-2" @click="goToProduct(listProducts)">{{
                getTranslatedName(listProducts) }}</h3>

            <div v-if="listProducts.brand" class="text-xs text-gray-600 dark:text-gray-300 mb-2"
                @click="goToProduct(listProducts)">
                {{ getTranslatedBrandName(listProducts.brand) }}
            </div>
            <ProductReviewSummary :average="reviewAverage" :count="reviewCount" size="sm" />
            <p class=" mt-1" @click="goToProduct(listProducts)">{{ listProducts.price }} €</p>

            <div class="flex justify-center gap-2">
                <button @click="goToProduct(listProducts)"
                    class="w-full mt-3 py-2 rounded-lg text-md btn-secondary text-center">{{ t('product.view_more')
                    }}</button>
                <AddToCartButton :product="listProducts" :img-ref="productImgRef" :quantity="1" />
            </div>

        </div>
    </div>
</template>

<script setup>
import { ref, computed, watch } from 'vue';
import { useI18n } from 'vue-i18n';
import { useTranslations } from '@Ecommerce/Composables/useTranslations.js';
import { useProductTranslations } from '@Ecommerce/Composables/useProductTranslations.js';
import { useCategoryTranslations } from '@Ecommerce/Composables/useCategoryTranslations.js';
import { useBrandTranslations } from '@Ecommerce/Composables/useBrandTranslations.js';
import { useTagTranslations } from '@Ecommerce/Composables/useTagTranslations.js';
import AddToCartButton from '@Ecommerce/Components/AddToCartButton.vue';
import WishlistButton from '@Ecommerce/Components/WishlistButton.vue';
import ProductReviewSummary from '@Ecommerce/Components/ProductReviewSummary.vue';
import SkeletonLoader from '@Ecommerce/Components/SkeletonLoader.vue';

const props = defineProps({
    product: Object
});

const { t } = useI18n();
const { navigateToItem } = useTranslations();
const { getTranslatedName } = useProductTranslations();
const { getTranslatedName: getTranslatedCategoryName } = useCategoryTranslations();
const { getTranslatedName: getTranslatedBrandName } = useBrandTranslations();
const { getTranslatedName: getTranslatedTagName } = useTagTranslations();

const listProducts = ref(props.product ?? {});
const productImgRef = ref(null);
const isLoadingProductCard = ref(!props.product || Object.keys(props.product).length === 0);

const reviewAverage = computed(() => listProducts.value?.reviews_avg_rating ?? 0);
const reviewCount = computed(() => listProducts.value?.reviews_count ?? 0);

watch(() => props.product, (newVal) => {
    isLoadingProductCard.value = !newVal || Object.keys(newVal || {}).length === 0;
    listProducts.value = newVal ?? {};
}, { immediate: true, deep: true });

function getImage(image) {
    if (!image) return '/img/default.webp';
    if (image.startsWith('http')) return image;
    if (image.startsWith('/storage')) return image;
    return '/storage/' + image.replace(/^\//, '');
}

function goToProduct(product) {
    navigateToItem(product, 'product');
}
</script>

<style lang="scss" scoped></style>
