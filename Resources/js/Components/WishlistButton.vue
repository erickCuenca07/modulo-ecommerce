<template>
    <button @click="toggleWishlist" :disabled="loading"
        class="wishlist-button relative p-2 rounded-full transition-all duration-300 hover:scale-110 focus:outline-none focus:ring-2 focus:ring-red-500"
        :class="[
            isInWishlist ? 'text-red-500 bg-red-50 dark:bg-red-900/20' : 'text-gray-400 hover:text-red-500 bg-gray-50 dark:bg-gray-800 hover:bg-red-50 dark:hover:bg-red-900/20'
        ]">
        <svg v-if="loading" class="w-5 h-5 animate-spin" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" fill="none" />
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z" />
        </svg>

        <svg v-else class="w-5 h-5 transition-all duration-300" fill="currentColor" viewBox="0 0 24 24">
            <path v-if="isInWishlist"
                d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z" />
            <path v-else
                d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"
                fill="none" stroke="currentColor" stroke-width="2" />
        </svg>

        <div v-if="showTooltip"
            class="absolute bottom-full left-1/2 transform -translate-x-1/2 mb-2 px-2 py-1 text-xs text-white bg-gray-900 rounded opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none whitespace-nowrap">
            {{ isInWishlist ? t('wishlist.remove_from_wishlist') : t('wishlist.add_to_wishlist') }}
        </div>
    </button>
</template>

<script setup>
import { computed, onMounted } from 'vue';
import { useI18n } from 'vue-i18n';
import { useWishlistStore } from '@Ecommerce/Stores/wishlist';
import { useNotificationStore } from '@Ecommerce/Stores/notifications';

const props = defineProps({
    productId: {
        type: [Number, String],
        required: true
    },
    showTooltip: {
        type: Boolean,
        default: true
    }
});

const { t } = useI18n();
const wishlistStore = useWishlistStore();
const notificationsStore = useNotificationStore();

const loading = computed(() => wishlistStore.isProductLoading(props.productId));
const isInWishlist = computed(() => wishlistStore.isInWishlist(props.productId));

async function toggleWishlist() {
    try {
        await wishlistStore.toggleWishlist(props.productId);
    } catch {
        notificationsStore.error(t('wishlist.update_error'));
    }
}

onMounted(() => {
    if (wishlistStore.wishlistItems.length === 0) {
        wishlistStore.fetchWishlist();
    }
});
</script>

<style scoped>
.wishlist-button {
    position: relative;
}

.wishlist-button:hover {
    transform: scale(1.1);
}

.wishlist-button:active {
    transform: scale(0.95);
}
</style>
