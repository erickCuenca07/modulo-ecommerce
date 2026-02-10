<template>
    <div class="space-y-4">
        <div class="flex items-center justify-between">
            <h3 class="text-lg font-semibold text-gray-900">
                {{ $t('product.reviews') }} ({{ reviews.total || 0 }})
            </h3>
        </div>

        <div v-if="isLoadingReviews" class="space-y-6">
            <SkeletonLoader v-for="i in 3" :key="i" variant="review" />
        </div>

        <div v-else-if="reviews.data && reviews.data.length > 0" class="space-y-6">
            <div v-for="review in reviews.data" :key="review.id" class="bg-white border border-gray-200 rounded-lg p-4">
                <div class="flex items-start justify-between mb-3">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-gray-300 rounded-full flex items-center justify-center">
                            <span class="text-sm font-medium text-gray-600">
                                {{ review.user?.name?.charAt(0).toUpperCase() || 'U' }}
                            </span>
                        </div>

                        <div>
                            <p class="font-medium text-gray-900">{{ review.user?.name ||
                                $t('product.review.anonymous_user') }}</p>
                            <p class="text-sm text-gray-500">
                                {{ formatDate(review.created_at) }}
                            </p>
                        </div>
                    </div>

                    <div v-if="isAuthor(review)" class="flex items-center space-x-2">
                        <button @click="editReview(review)"
                            class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                            {{ $t('common.edit') }}
                        </button>
                        <button @click="openDeleteModal(review.id)"
                            class="text-red-600 hover:text-red-800 text-sm font-medium">
                            {{ $t('common.delete') }}
                        </button>
                    </div>
                </div>

                <div class="flex items-center mb-3">
                    <template v-for="i in 5" :key="i">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"
                            :style="{ color: i <= review.ranking ? '#fbbf24' : '#fde68a' }">
                            <path
                                d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.967a1 1 0 00.95.69h4.178c.969 0 1.371 1.24.588 1.81l-3.385 2.46a1 1 0 00-.364 1.118l1.287 3.966c.3.922-.755 1.688-1.54 1.118l-3.385-2.46a1 1 0 00-1.175 0l-3.385 2.46c-.784.57-1.838-.196-1.54-1.118l1.287-3.966a1 1 0 00-.364-1.118l-3.385-2.46c-.783-.57-.38-1.81.588-1.81h4.178a1 1 0 00.95-.69l1.286-3.967z" />
                        </svg>
                    </template>
                </div>

                <p class="text-gray-700 leading-relaxed">{{ review.comment }}</p>
                <div v-if="review.images && review.images.length" class="flex flex-wrap gap-2 mt-3">
                    <a v-for="img in review.images" :key="img.id" :href="img.url" target="_blank" rel="noopener"
                        class="block w-16 h-16 rounded-lg overflow-hidden border border-gray-200 hover:opacity-90">
                        <img :src="img.url" :alt="'Foto opinión'" class="w-full h-full object-cover" />
                    </a>
                </div>
            </div>

            <div v-if="lastPage > 1" class="flex justify-center">
                <nav class="flex items-center space-x-2">
                    <button @click="changePage(currentPage - 1)" :disabled="currentPage === 1"
                        class="px-3 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-md hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed">
                        {{ $t('common.previous') }}
                    </button>

                    <span class="px-3 py-2 text-sm text-gray-700">
                        {{ $t('common.page') }} {{ currentPage }} {{ $t('common.of') }} {{ lastPage }}
                    </span>

                    <button @click="changePage(currentPage + 1)"
                        :disabled="currentPage === lastPage"
                        class="px-3 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-md hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed">
                        {{ $t('common.next') }}
                    </button>
                </nav>
            </div>
        </div>

        <div v-else class="text-center py-8">
            <div class="text-gray-400 mb-2">
                <svg class="w-12 h-12 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z">
                    </path>
                </svg>
            </div>
            <p class="text-gray-500">{{ $t('product.review.be_first') }}</p>
        </div>

        <div v-if="showDeleteModal" class="fixed inset-0 overlay flex items-center justify-center z-50 p-4"
            @click.self="closeDeleteModal">
            <div class="bg-white rounded-lg max-w-md w-full p-6 shadow-xl">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">{{ $t('common.confirm') }}</h3>
                <p class="text-gray-600 mb-6">{{ $t('product.review.delete_confirm') }}</p>
                <div class="flex justify-end space-x-3">
                    <button @click="closeDeleteModal"
                        class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition-colors">
                        {{ $t('common.cancel') }}
                    </button>
                    <button @click="confirmDeleteReview" :disabled="isDeleting"
                        class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed transition-colors">
                        <span v-if="isDeleting">{{ $t('common.loading') }}</span>
                        <span v-else>{{ $t('common.delete') }}</span>
                    </button>
                </div>
            </div>
        </div>

    </div>
</template>

<script setup>
import { ref, onMounted, watch } from 'vue'
import { useI18n } from 'vue-i18n'
import { useNotificationStore } from '@Ecommerce/Stores/notifications.js'
import SkeletonLoader from './SkeletonLoader.vue'

const { t } = useI18n()

const props = defineProps({
    productId: { type: [Number, String], required: true },
    authUser: { type: Object, defaul: null }
})

const emit = defineEmits(['edit-review'])

const notificationsStore = useNotificationStore()
const reviews = ref({ data: [], average: 0 })
const isLoadingReviews = ref(false)
const currentPage = ref(1)
const lastPage = ref(1)
const showDeleteModal = ref(false)
const reviewIdToDelete = ref(null)
const isDeleting = ref(false)

const loadReviews = async (page = 1) => {
    isLoadingReviews.value = true
    try {
        const response = await axios.get(`/api/product/${props.productId}/reviews?page=${page}`)
        const data = response.data
        reviews.value = data.reviews
        reviews.value.average = data.average
        currentPage.value = data.reviews.current_page
        lastPage.value = data.reviews.last_page
    } catch (error) {
        notificationsStore.error(t('product.review.load_error'))
    } finally {
        isLoadingReviews.value = false
    }
}

const changePage = (page) => {
    if (page >= 1 && page <= lastPage.value) {
        loadReviews(page)
    }
}

const isAuthor = (review) => {
    return props.authUser && props.authUser.id === review.user_id
}

const editReview = (review) => {
    emit('edit-review', review)
}

const openDeleteModal = (reviewId) => {
    reviewIdToDelete.value = reviewId
    showDeleteModal.value = true
}

const closeDeleteModal = () => {
    showDeleteModal.value = false
    reviewIdToDelete.value = null
}

const confirmDeleteReview = async () => {
    if (!reviewIdToDelete.value) return
    isDeleting.value = true
    try {
        await axios.delete(`/api/reviews/${reviewIdToDelete.value}`)
        notificationsStore.success(t('product.review.deleted_success'))
        closeDeleteModal()
        await loadReviews(currentPage.value)
    } catch (error) {
        notificationsStore.error(t('product.review.delete_error'))
    } finally {
        isDeleting.value = false
    }
}

const formatDate = (dateString) => {
    const date = new Date(dateString)
    return date.toLocaleDateString('es-ES', {
        year: 'numeric',
        month: 'long',
        day: 'numeric'
    })
}

onMounted(() => {
    loadReviews()
})

defineExpose({ loadReviews })
</script>
