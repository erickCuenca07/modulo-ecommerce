<template>
    <UserLayout>
        <div class="space-y-6">
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">{{ $t('user_panel.menu.wishlist') }}</h1>
                    <p class="mt-2 text-gray-600">{{ $t('wishlist.my_wishlist') }}</p>
                </div>
                <button v-if="wishlistItems.length > 0" @click="showClearModal = true" :disabled="loading"
                    class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed transition-colors flex items-center space-x-2">
                    <svg v-if="loading" class="w-5 h-5 animate-spin" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"
                            fill="none" />
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z" />
                    </svg>
                    <svg v-else class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                    <span>{{ $t('wishlist.clear_list') }}</span>
                </button>
            </div>

            <div v-if="loading && wishlistItems.length === 0"
                class="bg-white rounded-lg shadow-sm border p-12 text-center">
                <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600 mx-auto"></div>
                <p class="mt-2 text-gray-600">{{ $t('common.loading') }}</p>
            </div>

            <div v-else-if="wishlistItems.length === 0" class="bg-white rounded-lg shadow-sm border p-12 text-center">
                <svg class="mx-auto h-24 w-24 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                </svg>
                <h3 class="text-lg font-medium text-gray-900 mb-2">{{ $t('wishlist.empty_title') }}</h3>
                <p class="text-gray-500 mb-6">{{ $t('wishlist.empty_message') }}</p>
                <Link href="/"
                    class="inline-block px-6 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-colors">
                {{ $t('wishlist.explore_products') }}
                </Link>
            </div>

            <div v-else class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                <div v-for="item in wishlistItems" :key="item.id"
                    class="bg-white rounded-lg shadow-sm border overflow-hidden hover:shadow-md transition-shadow flex flex-col">
                    <div class="relative">
                        <img :src="getImage(item.product?.image)" :alt="item.product?.name"
                            class="w-full h-64 object-cover cursor-pointer" @click="goToProduct(item.product?.slug)"
                            @error="handleImageError" />

                        <button @click="confirmRemove(item)" :disabled="loading"
                            class="absolute top-2 right-2 p-2 rounded-full bg-white/90 hover:bg-red-50 text-red-500 hover:text-red-600 transition-colors z-10">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>

                        <div v-if="item.product?.tags && item.product.tags.length > 0"
                            class="absolute top-2 left-2 z-10 flex flex-wrap gap-1">
                            <span v-for="tag in item.product.tags" :key="tag.id"
                                class="text-xs px-2 py-1 rounded-full text-white"
                                :style="{ backgroundColor: tag.color || '#6B7280' }">
                                {{ getTranslatedTagName(tag) }}
                            </span>
                        </div>
                    </div>

                    <div class="p-4 flex-1 flex flex-col">
                        <div v-if="item.product?.category" class="text-xs text-gray-500 mb-1">
                            {{ item.product.category.name }}
                        </div>

                        <h3 class="text-md font-semibold min-h-[48px] line-clamp-2 cursor-pointer hover:text-blue-600 mb-2"
                            @click="goToProduct(item.product?.slug)">
                            {{ item.product?.name }}
                        </h3>

                        <div v-if="item.product?.brand" class="text-xs text-gray-600 mb-2">
                            {{ item.product.brand.name }}
                        </div>

                        <p class="text-lg font-bold text-blue-600 mt-auto mb-4">
                            {{ item.product?.price }} €
                        </p>

                        <div class="flex gap-2 mt-auto">
                            <Link :href="`/product/${item.product?.slug}`"
                                class="flex-1 py-2 mt-3 rounded-md text-sm bg-gray-100 text-gray-700 hover:bg-gray-200 text-center transition-colors">
                            {{ $t('product.view_more') }}
                            </Link>
                            <AddToCartButton :product="item.product" :img-ref="item.product?.image" class="flex-1" />
                        </div>
                    </div>
                </div>
            </div>

            <div v-if="showRemoveModal" class="fixed inset-0 overlay flex items-center justify-center z-50 p-4"
                @click.self="closeRemoveModal">
                <div class="bg-white rounded-lg max-w-md w-full p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">{{ $t('common.confirm') }}</h3>
                    <p class="text-gray-600 mb-6">
                        {{ $t('wishlist.remove_confirm_message') || '¿Estás seguro de que quieres eliminar este producto de tu lista de deseos?' }}
                    </p>
                    <div class="flex justify-end space-x-3">
                        <button @click="closeRemoveModal"
                            class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition-colors">
                            {{ $t('common.cancel') }}
                        </button>
                        <button @click="handleRemove" :disabled="loading"
                            class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed transition-colors">
                            <span v-if="loading">{{ $t('common.loading') }}</span>
                            <span v-else>{{ $t('common.remove') }}</span>
                        </button>
                    </div>
                </div>
            </div>

            <div v-if="showClearModal" class="fixed inset-0 overlay flex items-center justify-center z-50 p-4"
                @click.self="closeClearModal">
                <div class="bg-white rounded-lg max-w-md w-full p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">{{ $t('common.confirm') }}</h3>
                    <p class="text-gray-600 mb-6">{{ $t('wishlist.clear_confirm') }}</p>
                    <div class="flex justify-end space-x-3">
                        <button @click="closeClearModal"
                            class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition-colors">
                            {{ $t('common.cancel') }}
                        </button>
                        <button @click="handleClear" :disabled="loading"
                            class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed transition-colors">
                            <span v-if="loading">{{ $t('common.loading') }}</span>
                            <span v-else>{{ $t('wishlist.clear_list') }}</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </UserLayout>
</template>

<script>
import { ref, computed, onMounted, watch } from 'vue';
import { useI18n } from 'vue-i18n';
import { router, Link } from '@inertiajs/vue3';
import { useWishlistStore } from '@Ecommerce/Stores/wishlist';
import AddToCartButton from '@Ecommerce/Components/AddToCartButton.vue';
import UserLayout from '@Ecommerce/Components/User/UserLayout.vue';
import { useAuthStore } from '@Ecommerce/Stores/auth';
import { useTagTranslations } from '@Ecommerce/Composables/useTagTranslations.js';

export default {
    name: 'UserWishlist',
    components: {
        UserLayout,
        AddToCartButton,
        Link
    },
    props: {
        user: {
            type: Object,
            required: true
        }
    },
    setup(props) {
        const { t } = useI18n();
        const wishlistStore = useWishlistStore();
        const authStore = useAuthStore();
        const { getTranslatedName: getTranslatedTagName } = useTagTranslations();

        const wishlistItems = computed(() => wishlistStore.wishlistItems);
        const loading = computed(() => wishlistStore.loading);
        const showRemoveModal = ref(false);
        const showClearModal = ref(false);
        const itemToRemove = ref(null);

        const getImage = (image) => {
            if (!image) return '/img/default.webp';
            if (image.startsWith('http')) return image;
            if (image.startsWith('/storage')) return image;
            return '/storage/' + image.replace(/^\//, '');
        };

        const handleImageError = (event) => {
            event.target.src = '/img/default.webp';
        };

        const goToProduct = (slug) => {
            if (slug) {
                router.visit(`/product/${slug}`);
            }
        };

        const confirmRemove = (item) => {
            itemToRemove.value = item;
            showRemoveModal.value = true;
        };

        const closeRemoveModal = () => {
            showRemoveModal.value = false;
            itemToRemove.value = null;
        };

        const handleRemove = async () => {
            if (!itemToRemove.value) return;

            try {
                await wishlistStore.removeFromWishlist(itemToRemove.value.product_id);
                closeRemoveModal();
            } catch (error) {
                console.error('Error removing from wishlist:', error);
            }
        };

        const closeClearModal = () => {
            showClearModal.value = false;
        };

        const handleClear = async () => {
            try {
                await wishlistStore.clearWishlist();
                closeClearModal();
            } catch (error) {
                console.error('Error clearing wishlist:', error);
            }
        };

        onMounted(() => {
            if (wishlistStore.wishlistItems.length === 0 || !wishlistStore.initialized) {
                wishlistStore.fetchWishlist();
            }
        });

        watch(authStore.isAuthenticated, () => {
            if (authStore.isAuthenticated) {
                wishlistStore.fetchWishlist();
            }
        });

        return {
            wishlistItems,
            loading,
            showRemoveModal,
            showClearModal,
            getImage,
            handleImageError,
            goToProduct,
            confirmRemove,
            closeRemoveModal,
            handleRemove,
            closeClearModal,
            handleClear,
            getTranslatedTagName,
            t
        };
    }
};
</script>

<style scoped>
.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>
