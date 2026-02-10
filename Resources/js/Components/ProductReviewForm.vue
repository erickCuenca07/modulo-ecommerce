<template>
    <div class="bg-white border border-gray-200 rounded-lg p-6">
        <div class="mb-6">
            <h3 class="text-lg font-semibold text-gray-900">
                {{ isEditing ? $t('product.review.edit_review') : $t('product.review.leave_review') }}
            </h3>
            <p class="text-sm text-gray-600 mt-1">
                {{ isEditing ? $t('product.review.edit_description') : $t('product.review.share_experience') }}
            </p>
        </div>

        <div v-if="!authUser" class="text-center py-8">
            <div class="text-gray-400 mb-4">
                <svg class="w-12 h-12 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                </svg>
            </div>
            <p class="text-gray-600 mb-4">{{ $t('product.review.login_required') }}</p>
            <button @click="openAuthModal"
                class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-md hover:bg-blue-700 transition-colors">
                {{ $t('auth.login') }}
            </button>
        </div>

        <form v-else @submit.prevent="submitReview" class="space-y-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-3">
                    {{ $t('product.rating') }} *
                </label>
                <div class="flex items-center space-x-1">
                    <template v-for="i in 5" :key="i">
                        <button type="button" @click="form.ranking = i" @mouseenter="hoverRanking = i"
                            @mouseleave="hoverRanking = 0" class="focus:outline-none transition-colors">
                            <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 20 20" :style="{
                                color: i <= (hoverRanking || form.ranking) ? '#fbbf24' : '#fde68a'
                            }">
                                <path
                                    d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.967a1 1 0 00.95.69h4.178c.969 0 1.371 1.24.588 1.81l-3.385 2.46a1 1 0 00-.364 1.118l1.287 3.966c.3.922-.755 1.688-1.54 1.118l-3.385-2.46a1 1 0 00-1.175 0l-3.385 2.46c-.784.57-1.838-.196-1.54-1.118l1.287-3.966a1 1 0 00-.364-1.118l-3.385-2.46c-.783-.57-.38-1.81.588-1.81h4.178a1 1 0 00.95-.69l1.286-3.967z" />
                            </svg>
                        </button>
                    </template>
                </div>
                <p class="text-sm text-gray-500 mt-2">
                    {{ getRankingText(form.ranking) }}
                </p>
            </div>

            <div>
                <label for="comment" class="block text-sm font-medium text-gray-700 mb-2">
                    {{ $t('product.review.comment') }} *
                </label>
                <textarea id="comment" v-model="form.comment" rows="4"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent dark:bg-gray-800"
                    :placeholder="$t('product.review.comment_placeholder')"
                    :class="{ 'border-red-500': form.errors.comment }"></textarea>
                <p v-if="form.errors.comment" class="text-sm text-red-600 mt-1 dark:text-red-400">
                    {{ form.errors.comment }}
                </p>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    {{ $t('product.review.photos') }} ({{ $t('product.review.optional') }})
                </label>
                <p class="text-sm text-gray-500 mb-2">
                    {{ $t('product.review.photos_help') }}
                </p>
                <div class="flex flex-wrap gap-3 items-start">
                    <div
                        v-for="(item, idx) in imageItems"
                        :key="item.type === 'existing' ? 'existing-' + item.id : 'file-' + idx"
                        class="relative w-20 h-20 rounded-lg overflow-hidden border border-gray-200 bg-gray-50"
                    >
                        <img :src="item.url" alt="" class="w-full h-full object-cover" />
                        <button type="button" @click="removeImage(idx)"
                            class="absolute top-1 right-1 w-6 h-6 rounded-full bg-red-500 text-white flex items-center justify-center text-xs hover:bg-red-600">
                            ×
                        </button>
                    </div>
                    <label v-if="imageItems.length < maxImages"
                        class="w-20 h-20 rounded-lg border-2 border-dashed border-gray-300 flex flex-col items-center justify-center cursor-pointer hover:border-blue-500 hover:bg-gray-50 transition-colors">
                        <input type="file" accept="image/jpeg,image/png,image/gif,image/webp" multiple
                            class="hidden" @change="onFileSelect" />
                        <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        <span class="text-xs text-gray-500 mt-1">{{ $t('product.review.add_photo') }}</span>
                    </label>
                </div>
                <p v-if="form.errors.imagePreviews" class="text-sm text-red-600 mt-1">{{ form.errors.imagePreviews }}</p>
            </div>

            <div class="flex items-center justify-end space-x-3">
                <button v-if="isEditing" type="button" @click="cancelEdit"
                    class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50 transition-colors">
                    {{ $t('common.cancel') }}
                </button>
                <button type="submit" :disabled="isSubmittingReview"
                    class="px-6 py-2 bg-blue-600 text-white text-sm font-medium rounded-md hover:bg-blue-700 disabled:opacity-50 disabled:cursor-not-allowed transition-colors">
                    <span v-if="isSubmittingReview" class="flex items-center">
                        <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4">
                            </circle>
                            <path class="opacity-75" fill="currentColor"
                                d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                            </path>
                        </svg>
                        {{ isEditing ? $t('product.review.updating') : $t('product.review.sending') }}
                    </span>
                    <span v-else>
                        {{ isEditing ? $t('product.review.update_review') : $t('product.review.send_review') }}
                    </span>
                </button>
            </div>
        </form>
    </div>
    <AuthModal :is-open="showAuthModal" @close="closeAuthModal" @success="handleAuthSuccess" />
</template>

<script setup>
import { ref, computed, watch } from 'vue'
import { useAuthStore } from '@Ecommerce/Stores/auth.js'
import { useI18n } from 'vue-i18n'
import { useNotificationStore } from '@Ecommerce/Stores/notifications.js'
import AuthModal from '@Ecommerce/Components/AuthModal.vue'
import axios from 'axios'
import { useForm, router } from '@inertiajs/vue3'

const { t } = useI18n()

const props = defineProps({
    productId: { type: [Number, String], required: true },
    authUser: { type: Object, default: null },
    existingReview: { type: Object, default: null }
})

const emit = defineEmits(['review-submitted', 'review-updated', 'edit-cancelled'])

const notificationsStore = useNotificationStore()
const hoverRanking = ref(0)
const maxImages = 10
const isSubmittingReview = ref(false)
const showAuthModal = ref(false);
const authStore = useAuthStore()
const isEditing = computed(() => !!props.existingReview)

const form = useForm({
    ranking: 0,
    comment: '',
    imagePreviews: [],
    images: [],
})

const imageItems = ref([])

const imageIdsToDelete = ref([])

function getImageUrl(path) {
    if (!path) return '/img/default.webp'
    if (path.startsWith('http')) return path
    if (path.startsWith('/storage')) return path
    return '/storage/' + path.replace(/^\//, '')
}

watch(() => props.existingReview, (review) => {
    if (review) {
        form.ranking = review.ranking ?? 0
        form.comment = review.comment ?? ''
        imageIdsToDelete.value = []
        imageItems.value = (review.images || []).map((img) => ({
            type: 'existing',
            id: img.id,
            url: img.url || getImageUrl(img.path)
        }))
    } else {
        resetForm()
    }
}, { immediate: true })

function onFileSelect(event) {
    const files = Array.from(event.target.files || [])
    const remaining = maxImages - imageItems.value.length
    const toAdd = files.slice(0, remaining)
    for (const file of toAdd) {
        if (!file.type.startsWith('image/')) continue
        const url = URL.createObjectURL(file)
        imageItems.value.push({ type: 'file', file, url })
    }
    event.target.value = ''
}

function removeImage(index) {
    const item = imageItems.value[index]
    if (item.type === 'existing') {
        imageIdsToDelete.value.push(item.id)
    } else {
        URL.revokeObjectURL(item.url)
    }
    imageItems.value.splice(index, 1)
}

const getRankingText = (ranking) => {
    const texts = {
        1: t('product.review.ranking_1'),
        2: t('product.review.ranking_2'),
        3: t('product.review.ranking_3'),
        4: t('product.review.ranking_4'),
        5: t('product.review.ranking_5')
    }
    return texts[ranking] || t('product.review.select_ranking')
}

const openAuthModal = () => {
    showAuthModal.value = true;
}

const submitReview = async () => {
    form.errors = {}

    const validations = [
        { condition: !form.ranking, field: 'ranking', message: t('product.review.ranking_required') },
        { condition: !form.comment?.trim(), field: 'comment', message: t('product.review.comment_required') },
        { condition: form.comment?.trim().length < 10, field: 'comment', message: t('product.review.comment_min_length') },
        { condition: imageItems.value.length > maxImages, field: 'imagePreviews', message: t('product.review.max_images_reached') },
    ]

    for (const validation of validations) {
        if (validation.condition) {
            form.errors[validation.field] = validation.message
            return
        }
    }

    isSubmittingReview.value = true

    const url = isEditing.value ? `/api/reviews/${props.existingReview.id}` : `/api/product/${props.productId}/reviews`

    const formData = new FormData()
    formData.append('ranking', form.ranking)
    formData.append('comment', form.comment)

    if (isEditing.value) {
        formData.append('_method', 'PUT')
        imageIdsToDelete.value.forEach((id) => {
            formData.append('delete_image_ids[]', id)
        })
    }

    imageItems.value
        .filter((item) => item.type === 'file')
        .forEach((item) => {
            formData.append('images[]', item.file)
        })

    try {
        const config = { headers: { 'Accept': 'application/json' } }
        const response = await axios.post(url, formData, config)
        const data = response.data || response
        if (data.success && data.review) {
            if (isEditing.value) {
                notificationsStore.success(t('product.review.updated_success'))
                emit('review-updated', data.review)
            } else {
                notificationsStore.success(t('product.review.sent_success'))
                emit('review-submitted', data.review)
                resetForm()
            }
        }
    } catch (error) {
        if (error.response?.status === 409) {
            notificationsStore.error(t('product.review.already_reviewed'))
            resetForm()
        } else if (error.response?.status === 422 && error.response?.data?.errors) {
            const err = error.response.data.errors
            form.errors.imagePreviews = Object.values(err).flat().join(' ') || err
        } else {
            notificationsStore.error(error.response?.data?.error || t('product.review.send_error'))
        }
    } finally {
        isSubmittingReview.value = false
    }
}

function resetForm() {
    form.ranking = 0
    form.comment = ''
    imageItems.value = []
    imageIdsToDelete.value = []
}

const cancelEdit = () => {
    emit('edit-cancelled')
}

const closeAuthModal = () => {
    showAuthModal.value = false;
};

const handleAuthSuccess = () => {
    showAuthModal.value = false
    router.reload()
}
</script>
