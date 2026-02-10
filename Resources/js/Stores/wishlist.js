import { defineStore } from 'pinia';
import { ref, computed } from 'vue';
import { useAuthStore } from './auth.js';
import { useNotificationStore } from '@Ecommerce/Stores/notifications.js';
import axios from 'axios';
import { useI18n } from 'vue-i18n';

export const useWishlistStore = defineStore('wishlist', () => {
    const wishlistItems = ref([]);
    const loading = ref(false);
    const loadingProducts = ref(new Map()); // Estado de carga por producto
    const authStore = useAuthStore();
    const notificationsStore = useNotificationStore();
    const { t } = useI18n();
    const wishlistCount = computed(() => wishlistItems.value.length);
    const isInWishlist = (productId) => wishlistItems.value.some(item => item.product_id === productId);
    const isProductLoading = (productId) => loadingProducts.value.get(productId) || false;

    const fetchWishlist = async () => {
        if (!authStore.isAuthenticated) return;
        if (loading.value) return;

        try {
            loading.value = true;
            const response = await axios.get('/api/wishlist');

            if (response.data) {
                wishlistItems.value = response.data;
            }
        } catch (error) {
            console.error('Error fetching wishlist:', error);

            if (error.response?.status === 401) {
                authStore.logout();
            }
        } finally {
            loading.value = false;
        }
    };

    const addToWishlist = async (productId) => {
        if (!authStore.isAuthenticated) {
            notificationsStore.warning(t('wishlist.login_required'));
            return;
        }

        if (loadingProducts.value.get(productId)) return;

        try {
            loadingProducts.value.set(productId, true);
            const response = await axios.post('/api/wishlist',
                { product_id: productId }
            );

            if (response.data.success) {
                if (!isInWishlist(productId)) {
                    wishlistItems.value.push(response.data.wishlist_item);
                }
                notificationsStore.success(t('wishlist.added_to_wishlist'));
            }
            return response.data;
        } catch (error) {
            console.error('Error adding to wishlist:', error);
            if (error.response?.status === 401) {
                notificationsStore.error(t('auth.session_expired'), t('auth.session_expired_title'));
                authStore.logout();
            } else {
                notificationsStore.error(t('wishlist.update_error'), t('common.error'));
            }
            throw error;
        } finally {
            loadingProducts.value.set(productId, false);
        }
    };

    const removeFromWishlist = async (productId) => {
        if (!authStore.isAuthenticated) return;

        if (loadingProducts.value.get(productId)) return;

        try {
            loadingProducts.value.set(productId, true);
            const response = await axios.delete(`/api/wishlist/${productId}`);

            if (response.data.success) {
                wishlistItems.value = wishlistItems.value.filter(item => item.product_id !== productId);
                notificationsStore.success(t('wishlist.removed_from_wishlist'));
            }
            return response.data;
        } catch (error) {
            console.error('Error removing from wishlist:', error);
            if (error.response?.status === 401) {
                notificationsStore.error(t('auth.session_expired'), t('auth.session_expired_title'));
                authStore.logout();
            } else {
                notificationsStore.error(t('wishlist.update_error'), t('common.error'));
            }
            throw error;
        } finally {
            loadingProducts.value.set(productId, false);
        }
    };

    const toggleWishlist = async (productId) => {
        if (!authStore.isAuthenticated) {
            notificationsStore.warning(t('wishlist.login_required'));
            return;
        }

        if (loadingProducts.value.get(productId)) return;

        if (isInWishlist(productId)) {
            return await removeFromWishlist(productId);
        } else {
            return await addToWishlist(productId);
        }
    };

    const clearWishlist = async () => {
        if (!authStore.isAuthenticated) return;

        if (loading.value) return;
        try {
            loading.value = true;
            const response = await axios.delete('/api/wishlist/clear');

            if (response.data.success) {
                wishlistItems.value = [];
                notificationsStore.success(t('wishlist.clear_success'));
            }
        } catch (error) {
            console.error('Error clearing wishlist:', error);
            if (error.response?.status === 401) {
                notificationsStore.error(t('auth.session_expired'), t('auth.session_expired_title'));
                authStore.logout();
            } else {
                notificationsStore.error(t('wishlist.clear_error'), t('common.error'));
            }
        } finally {
            loading.value = false;
        }
    };

    const initWishlist = async () => {
        if (authStore.isAuthenticated && !loading.value) {
            await fetchWishlist();
        }
    };

    const resetWishlist = () => {
        wishlistItems.value = [];
    };

    return {
        wishlistItems,
        loading,
        loadingProducts,

        wishlistCount,
        isInWishlist,
        isProductLoading,

        fetchWishlist,
        addToWishlist,
        removeFromWishlist,
        toggleWishlist,
        clearWishlist,
        initWishlist,
        resetWishlist,
    };
});
