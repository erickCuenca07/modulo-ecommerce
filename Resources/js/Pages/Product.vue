<template>
    <app>
        <section v-if="isLoadingProduct" class="max-w-7xl mx-auto py-10 px-4">
            <SkeletonLoader variant="product-detail" />
        </section>

        <section v-else class="max-w-7xl mx-auto py-10 px-4">
            <nav class="mb-8">
                <ol class="flex items-center space-x-2 text-sm ">
                    <li>
                        <Link href="/">{{ $t('common.home') }}</Link>
                    </li>
                    <li><span>/</span></li>
                    <li>
                        <Link :href="`/category/${getTranslatedCategorySlug(product.category)}`">{{
                            getTranslatedCategoryName(product.category) }}</Link>
                    </li>
                    <li><span>/</span></li>
                    <li class="text-gray-900 font-medium">{{ getTranslatedName(product) }}</li>
                </ol>
            </nav>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
                <div class="space-y-6">
                    <div class="relative group">
                        <img :src="getImage(currentImage)" :alt="getTranslatedName(product)"
                            class="w-full object-cover rounded-2xl shadow-lg cursor-zoom-in transition-transform duration-300 group-hover:scale-105"
                            ref="productImgRef" @click="openImageModal" />
                    </div>

                    <div v-if="allImages.length > 1" class="space-y-4">
                        <div class="flex justify-between items-center">
                            <button @click="previousImage" :disabled="currentIndex === 0"
                                class="flex items-center justify-center w-10 h-10 rounded-full bg-white shadow-lg hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed transition-all">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 19l-7-7 7-7"></path>
                                </svg>
                            </button>

                            <span class="text-sm text-gray-500">{{ currentIndex + 1 }} / {{ allImages.length }}</span>

                            <button @click="nextImage" :disabled="currentIndex === allImages.length - 1"
                                class="flex items-center justify-center w-10 h-10 rounded-full bg-white shadow-lg hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed transition-all">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 5l7 7-7 7"></path>
                                </svg>
                            </button>
                        </div>

                        <div class="flex gap-3 overflow-x-auto pb-2">
                            <div v-for="(img, index) in allImages" :key="img.id" @click="goToImage(index)"
                                class="flex-shrink-0 relative group cursor-pointer">
                                <img :src="getImage(img.url)" :alt="getTranslatedName(product)"
                                    class="w-20 h-20 object-cover rounded-lg border-2 transition-all duration-200"
                                    :class="{
                                        'border-blue-500 shadow-lg scale-110': index === currentIndex,
                                        'border-gray-200 hover:border-gray-300': index !== currentIndex
                                    }" />
                            </div>
                        </div>
                    </div>
                </div>

                <div class="space-y-8">
                    <div class="space-y-4">
                        <div class="flex flex-wrap gap-2">
                            <span v-for="tag in product.tags" :key="tag.id"
                                class="text-xs px-3 py-1 rounded-full font-medium"
                                :style="{ backgroundColor: tag.color + '20', color: tag.color }">
                                {{ getTranslatedTagName(tag) }}
                            </span>
                        </div>

                        <h1 class="text-4xl font-bold text-gray-900 leading-tight">{{ getTranslatedName(product) }}</h1>

                        <div class="flex items-center gap-2">
                            <span class="text-lg text-gray-600">{{ getTranslatedBrandName(product.brand) }}</span>
                            <span class="text-gray-400">•</span>
                            <span class="text-lg text-gray-600">{{ getTranslatedCategoryName(product.category) }}</span>
                        </div>

                        <div class="flex items-baseline gap-3">
                            <span class="text-4xl font-bold text-blue-600">{{ product.price }} €</span>
                            <span v-if="product.original_price && product.original_price > product.price"
                                class="text-xl text-gray-400 line-through">{{ product.original_price }} €</span>
                        </div>

                        <div class="flex items-center gap-3">
                            <div class="flex items-center gap-1">
                                <div class="flex">
                                    <svg v-for="star in 5" :key="star" class="w-5 h-5"
                                        :class="star <= (parseInt(product.reviews_avg_ranking) || 0) ? 'text-yellow-400' : 'text-gray-300'"
                                        fill="currentColor" viewBox="0 0 20 20">
                                        <path
                                            d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                    </svg>
                                </div>
                                <span class="text-sm text-gray-600 ml-1">{{ (parseInt(product.reviews_avg_ranking) || 0)
                                    }}</span>
                            </div>
                            <span class="text-gray-400">•</span>
                            <span class="text-sm text-gray-600">{{ product.reviews_count || 0 }} {{
                                $t('product.reviews') }}</span>
                        </div>
                    </div>

                    <div class="space-y-6">
                        <div class="space-y-3">
                            <label class="text-sm font-medium text-gray-700">{{ $t('product.quantity') }}</label>
                            <div class="flex items-center gap-3">
                                <div class="flex items-center border border-gray-300 rounded-lg">
                                    <button @click="decreaseQuantity" :disabled="quantity <= 1"
                                        class="px-4 py-2 text-gray-600 hover:text-gray-800 disabled:opacity-50 disabled:cursor-not-allowed transition-colors">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M20 12H4"></path>
                                        </svg>
                                    </button>
                                    <input v-model.number="quantity" type="number" min="1" max="50"
                                        class="w-16 text-center border-0 focus:ring-0 text-lg font-medium" />
                                    <button @click="increaseQuantity" :disabled="quantity >= 50"
                                        class="px-4 py-2 text-gray-600 hover:text-gray-800 disabled:opacity-50 disabled:cursor-not-allowed transition-colors">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 4v16m8-8H4"></path>
                                        </svg>
                                    </button>
                                </div>
                                <span class="text-sm text-gray-500">{{ $t('product.inStock') }}</span>
                            </div>
                        </div>

                        <div class="flex flex-col sm:flex-row gap-4">
                            <AddToCartButton :product="product" :img-ref="productImgRef" :quantity="quantity" />
                            <WishlistButton :product-id="product.id" />
                        </div>
                    </div>

                    <div class="space-y-4 pt-6 border-t border-gray-200">
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-600">{{ $t('product.availability') }}</span>
                            <span class="text-sm font-medium text-green-600">{{ $t('product.inStock') }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-600">{{ $t('product.shipping') }}</span>
                            <span class="text-sm font-medium">{{ $t('product.freeShipping') }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-16">
                <div class="bg-white rounded-2xl p-8 shadow-sm border border-gray-100">
                    <h2 class="text-2xl font-bold mb-6">{{ $t('product.description') }}</h2>
                    <div class="prose prose-lg max-w-none">
                        <p class="text-gray-700 leading-relaxed whitespace-pre-line">{{
                            getTranslatedDescription(product) }}</p>
                    </div>
                </div>
            </div>

            <div class="mt-16 space-y-8">
                <div class="bg-white rounded-2xl p-8 shadow-sm border border-gray-100">
                    <ProductReviewSummary :average="parseInt(product.reviews_avg_ranking) || 0" :count="product.reviews_count"
                        size="lg" />
                </div>

                <div ref="reviewFormSectionRef"
                    class="bg-white rounded-2xl p-8 shadow-sm border border-gray-100 transition-all duration-500"
                    :class="{ 'ring-2 ring-blue-400 ring-offset-4 shadow-lg': isFormHighlighted }">
                    <ProductReviewForm
                        :product-id="product.id"
                        :auth-user="authUser"
                        :existing-review="reviewToEdit"
                        @review-submitted="onReviewSubmitted"
                        @review-updated="onReviewUpdated"
                        @edit-cancelled="onEditCancelled"
                    />
                </div>

                <div class="bg-white rounded-2xl p-8 shadow-sm border border-gray-100">
                    <ProductReviewsList
                        ref="reviewsListRef"
                        :product-id="product.id"
                        :auth-user="authUser"
                        @edit-review="setReviewToEdit"
                    />
                </div>
            </div>
        </section>

        <ImageModal :show="showImageModal" :images="allImages" :current-index="currentIndex"
            :alt="getTranslatedName(product)" @close="closeImageModal" @update:current-index="updateModalIndex" />
    </app>
</template>

<script setup>
import app from '@Ecommerce/Layouts/App.vue'
import AddToCartButton from '@Ecommerce/Components/AddToCartButton.vue'
import WishlistButton from '@Ecommerce/Components/WishlistButton.vue'
import ImageModal from '@Ecommerce/Components/ImageModal.vue'
import ProductReviewSummary from '@Ecommerce/Components/ProductReviewSummary.vue'
import ProductReviewsList from '@Ecommerce/Components/ProductReviewsList.vue'
import ProductReviewForm from '@Ecommerce/Components/ProductReviewForm.vue'
import SkeletonLoader from '@Ecommerce/Components/SkeletonLoader.vue'
import { ref, computed, watch, onMounted, onUnmounted, nextTick } from 'vue'
import { useI18n } from 'vue-i18n'
import { Link } from '@inertiajs/vue3'
import { useTranslations } from '../Composables/useTranslations.js'
import { useProductTranslations } from '@Ecommerce/Composables/useProductTranslations.js'
import { useCategoryTranslations } from '@Ecommerce/Composables/useCategoryTranslations.js'
import { useBrandTranslations } from '@Ecommerce/Composables/useBrandTranslations.js'
import { useTagTranslations } from '@Ecommerce/Composables/useTagTranslations.js'
import { useRecentlyViewed } from '@Ecommerce/Composables/useRecentlyViewed.js'

useI18n()

const props = defineProps({
    product: { type: Object, required: true },
    authUser: { type: Object, default: null }
})

const { handleLanguageChange } = useTranslations()
const { getTranslatedName, getTranslatedDescription, getTranslatedSlug } = useProductTranslations()
const { getTranslatedName: getTranslatedCategoryName, getTranslatedSlug: getTranslatedCategorySlug } = useCategoryTranslations()
const { getTranslatedName: getTranslatedBrandName } = useBrandTranslations()
const { getTranslatedName: getTranslatedTagName } = useTagTranslations()
const { addProduct } = useRecentlyViewed()

const productImgRef = ref(null)
const reviewsListRef = ref(null)
const currentImage = ref(props.product?.image ?? '')
const currentIndex = ref(0)
const showImageModal = ref(false)
const isLoadingProduct = ref(!props.product || Object.keys(props.product).length === 0)
const quantity = ref(1)
const reviewToEdit = ref(null)
const reviewFormSectionRef = ref(null)
const isFormHighlighted = ref(false)
let highlightTimeout = null

const allImages = computed(() => {
    const product = props.product
    if (!product) return []
    const images = []
    if (product.image) {
        images.push({
            id: 'product-main',
            url: product.image,
            is_main: true,
            isProductImage: true
        })
    }
    if (product.images?.length) {
        images.push(...product.images)
    }
    return images
})

watch(() => props.product, (newVal) => {
    isLoadingProduct.value = !newVal || Object.keys(newVal).length === 0
    if (newVal?.id) {
        addProduct(newVal)
        if (newVal.image) currentImage.value = newVal.image
    }
}, { immediate: true })

watch(currentImage, (newImage) => {
    const index = allImages.value.findIndex(img => img.url === newImage)
    if (index !== -1) {
        currentIndex.value = index
    }
})

watch(quantity, (newVal) => {
    if (newVal < 1 || isNaN(newVal)) {
        quantity.value = 1
    }
})

function handleLanguageChangeFromComposable() {
    handleLanguageChange(props.product)
}

function getImage(image) {
    if (!image) return '/img/default.webp'
    if (image.startsWith('http')) return image
    if (image.startsWith('/storage')) return image
    return '/storage/' + image.replace(/^\//, '')
}

function nextImage() {
    if (currentIndex.value < allImages.value.length - 1) {
        currentIndex.value++
        currentImage.value = allImages.value[currentIndex.value].url
    }
}

function previousImage() {
    if (currentIndex.value > 0) {
        currentIndex.value--
        currentImage.value = allImages.value[currentIndex.value].url
    }
}

function goToImage(index) {
    currentIndex.value = index
    currentImage.value = allImages.value[index].url
}

function openImageModal() {
    showImageModal.value = true
}

function closeImageModal() {
    showImageModal.value = false
}

function updateModalIndex(index) {
    currentIndex.value = index
    currentImage.value = allImages.value[index].url
}

function increaseQuantity() {
    if (quantity.value < 50) quantity.value++
}

function decreaseQuantity() {
    if (quantity.value > 1) quantity.value--
}

async function setReviewToEdit(review) {
    reviewToEdit.value = review
    await nextTick()
    reviewFormSectionRef.value?.scrollIntoView({ behavior: 'smooth', block: 'start' })
    if (highlightTimeout) clearTimeout(highlightTimeout)
    isFormHighlighted.value = true
    highlightTimeout = setTimeout(() => {
        isFormHighlighted.value = false
        highlightTimeout = null
    }, 2500)
}

function onEditCancelled() {
    reviewToEdit.value = null
    isFormHighlighted.value = false
    if (highlightTimeout) clearTimeout(highlightTimeout)
    highlightTimeout = null
}

function onReviewUpdated() {
    reviewToEdit.value = null
    reviewsListRef.value?.loadReviews?.()
    isFormHighlighted.value = false
    if (highlightTimeout) clearTimeout(highlightTimeout)
    highlightTimeout = null
}

function onReviewSubmitted() {
    reviewsListRef.value?.loadReviews?.()
    isFormHighlighted.value = false
    if (highlightTimeout) clearTimeout(highlightTimeout)
    highlightTimeout = null
}

onMounted(() => {
    if (props.product?.id) {
        addProduct(props.product)
    }
    window.addEventListener('language-changed', handleLanguageChangeFromComposable)
})

onUnmounted(() => {
    window.removeEventListener('language-changed', handleLanguageChangeFromComposable)
})
</script>

<style lang="css" scoped></style>
