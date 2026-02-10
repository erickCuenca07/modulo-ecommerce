<template>
    <UserLayout>
        <div class="space-y-6">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">{{ $t('user_panel.welcome') }}, {{ user.name }}!</h1>
                <p class="mt-2 text-gray-600">{{ $t('dashboard.description') }}</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-white rounded-lg shadow-sm border p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600">{{ $t('dashboard.total_orders') }}</p>
                            <p class="mt-2 text-3xl font-bold text-gray-900">{{ stats.total_orders }}</p>
                        </div>
                        <div class="p-3 bg-blue-100 rounded-full">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow-sm border p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600">{{ $t('dashboard.total_spent') }}</p>
                            <p class="mt-2 text-3xl font-bold text-gray-900">{{ stats.total_spent }} €</p>
                        </div>
                        <div class="p-3 bg-green-100 rounded-full">
                            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow-sm border p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600">{{ $t('dashboard.wishlist_items') }}</p>
                            <p class="mt-2 text-3xl font-bold text-gray-900">{{ stats.wishlist_count }}</p>
                        </div>
                        <div class="p-3 bg-red-100 rounded-full">
                            <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow-sm border p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600">{{ $t('dashboard.active_coupons') }}</p>
                            <p class="mt-2 text-3xl font-bold text-gray-900">0</p>
                        </div>
                        <div class="p-3 bg-yellow-100 rounded-full">
                            <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z" />
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <div class="lg:col-span-2 bg-white rounded-lg shadow-sm border">
                    <div class="p-6 border-b border-gray-200">
                        <h2 class="text-lg font-semibold text-gray-900">{{ $t('dashboard.recent_orders') }}</h2>
                    </div>
                    <div class="p-6">
                        <div v-if="!recentOrders || recentOrders.length === 0" class="text-center py-8">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                            </svg>
                            <p class="mt-2 text-gray-500">{{ $t('dashboard.no_recent_orders') }}</p>
                            <Link href="/" class="mt-2 inline-block text-blue-600 hover:text-blue-700">
                            {{ $t('dashboard.start_shopping') }}
                            </Link>
                        </div>
                        <div v-else class="space-y-4">
                            <div v-for="order in recentOrders" :key="order.id"
                                class="border border-gray-200 rounded-lg p-4 hover:bg-gray-50 transition-colors">
                                <div class="flex justify-between items-start mb-3">
                                    <div>
                                        <h3 class="font-medium text-gray-900">{{ order.order_number }}</h3>
                                        <p class="text-sm text-gray-600">{{ formatDate(order.created_at) }}</p>
                                    </div>
                                    <div class="text-right">
                                        <p class="font-semibold text-gray-900">{{ order.total }} €</p>
                                        <span :class="getStatusClass(order.status)"
                                            class="mt-1 inline-block px-2 py-1 text-xs rounded-full">
                                            {{ getStatusText(order.status) }}
                                        </span>
                                    </div>
                                </div>
                                <div class="flex items-center justify-between">
                                    <div class="flex -space-x-2">
                                        <img v-for="(item, idx) in order.items.slice(0, 3)" :key="item.id"
                                            :src="getImage(item.product.image)" :alt="item.product.name"
                                            class="w-8 h-8 rounded-full border-2 border-white object-cover" />
                                        <div v-if="order.items.length > 3"
                                            class="w-8 h-8 rounded-full border-2 border-white bg-gray-100 flex items-center justify-center text-xs text-gray-600">
                                            +{{ order.items.length - 3 }}
                                        </div>
                                    </div>
                                    <Link :href="`/user/orders`"
                                        class="text-sm text-blue-600 hover:text-blue-700 font-medium">
                                    {{ $t('orders.view_details') }}
                                    </Link>
                                </div>
                            </div>
                            <div class="pt-4 border-t border-gray-200">
                                <Link href="/user/orders"
                                    class="block text-center text-sm font-medium text-blue-600 hover:text-blue-700">
                                {{ $t('profile.view_all_orders') }}
                                </Link>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="space-y-6">
                    <div class="bg-white rounded-lg shadow-sm border">
                        <div class="p-6 border-b border-gray-200">
                            <h2 class="text-lg font-semibold text-gray-900">{{ $t('dashboard.quick_actions') }}</h2>
                        </div>
                        <div class="p-6 space-y-3">
                            <Link href="/user/orders"
                                class="flex items-center justify-between p-3 rounded-lg border border-gray-200 hover:bg-gray-50 transition-colors">
                            <span class="text-sm font-medium text-gray-700">{{ $t('dashboard.view_orders') }}</span>
                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 5l7 7-7 7" />
                            </svg>
                            </Link>
                            <Link href="/user/addresses"
                                class="flex items-center justify-between p-3 rounded-lg border border-gray-200 hover:bg-gray-50 transition-colors">
                            <span class="text-sm font-medium text-gray-700">{{ $t('dashboard.manage_addresses')
                                }}</span>
                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 5l7 7-7 7" />
                            </svg>
                            </Link>
                            <Link href="/user/wishlist"
                                class="flex items-center justify-between p-3 rounded-lg border border-gray-200 hover:bg-gray-50 transition-colors">
                            <span class="text-sm font-medium text-gray-700">{{ $t('dashboard.view_wishlist') }}</span>
                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 5l7 7-7 7" />
                            </svg>
                            </Link>
                        </div>
                    </div>

                    <div class="bg-white rounded-lg shadow-sm border">
                        <div class="p-6 border-b border-gray-200">
                            <h2 class="text-lg font-semibold text-gray-900">{{ $t('dashboard.account_info') }}</h2>
                        </div>
                        <div class="p-6 space-y-4">
                            <div>
                                <p class="text-sm font-medium text-gray-600">{{ $t('dashboard.member_since') }}</p>
                                <p class="mt-1 text-sm text-gray-900">{{ formatDate(user.created_at) }}</p>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-600">{{ $t('dashboard.email_status') }}</p>
                                <div class="mt-1 flex items-center space-x-2">
                                    <span
                                        :class="user.email_verified_at ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800'"
                                        class="px-2 py-1 text-xs rounded-full">
                                        {{ user.email_verified_at ? $t('navbar.email_verified') :
                                        $t('navbar.email_not_verified') }}
                                    </span>
                                </div>
                            </div>
                            <Link href="/user/personal-data"
                                class="block w-full text-center px-4 py-2 text-sm font-medium text-blue-600 hover:text-blue-700 border border-blue-600 rounded-lg hover:bg-blue-50 transition-colors">
                            {{ $t('user_panel.menu.personal_data') }}
                            </Link>
                        </div>
                    </div>
                </div>
            </div>

            <div v-if="recentlyViewedProducts.length > 0" class="bg-white rounded-lg shadow-sm border">
                <div class="p-6 border-b border-gray-200 flex justify-between items-center">
                    <h2 class="text-lg font-semibold text-gray-900">{{ $t('dashboard.recently_viewed') }}</h2>
                    <button @click="clearRecentlyViewed" class="text-sm text-gray-500 hover:text-gray-700">
                        {{ $t('dashboard.clear_recently_viewed') }}
                    </button>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
                        <ProductCard v-for="product in recentlyViewedProducts" :key="product.id" :product="product" />
                    </div>
                </div>
            </div>
        </div>
    </UserLayout>
</template>

<script>
import { Link, router } from '@inertiajs/vue3';
import { useI18n } from 'vue-i18n';
import { onMounted, ref } from 'vue';
import UserLayout from '@Ecommerce/Components/User/UserLayout.vue';
import { useRecentlyViewed } from '@Ecommerce/Composables/useRecentlyViewed.js';
import ProductCard from '@Ecommerce/Components/ProductCard.vue';
export default {
    name: 'Dashboard',
    components: {
        UserLayout,
        Link,
        ProductCard
    },
    props: {
        user: {
            type: Object,
            required: true
        },
        stats: {
            type: Object,
            required: true
        },
        recentOrders: {
            type: Array,
            required: true,
            default: () => []
        }
    },
    setup(props) {
        const { t } = useI18n();
        const { getRecentlyViewed, clearRecentlyViewed: clearRecentlyViewedStore } = useRecentlyViewed();
        const recentlyViewedProducts = ref([]);

        const clearRecentlyViewed = () => {
            clearRecentlyViewedStore();
            recentlyViewedProducts.value = [];
        };

        const goToProduct = (slug) => {
            router.visit(`/product/${slug}`);
        };

        const formatDate = (dateString) => {
            return new Date(dateString).toLocaleDateString('es-ES', {
                year: 'numeric',
                month: 'long',
                day: 'numeric'
            });
        };

        const getStatusClass = (status) => {
            const classes = {
                'pending': 'bg-yellow-100 text-yellow-800',
                'processing': 'bg-blue-100 text-blue-800',
                'shipped': 'bg-purple-100 text-purple-800',
                'delivered': 'bg-green-100 text-green-800',
                'completed': 'bg-green-100 text-green-800',
                'cancelled': 'bg-red-100 text-red-800',
                'failed': 'bg-red-100 text-red-800',
                'paid': 'bg-green-100 text-green-800'
            };
            return classes[status] || 'bg-gray-100 text-gray-800';
        };

        const getStatusText = (status) => {
            return t(`order.status.${status}`) || status;
        };

        const getImage = (image) => {
            if (!image) return '/img/default.webp';
            if (image.startsWith('http')) return image;
            if (image.startsWith('/storage')) return image;
            return '/storage/' + image.replace(/^\//, '');
        };

        onMounted(() => {
            recentlyViewedProducts.value = getRecentlyViewed(6);
        });

        return {
            formatDate,
            getStatusClass,
            getStatusText,
            getImage,
            recentlyViewedProducts,
            clearRecentlyViewed,
            goToProduct
        };
    }
};
</script>

<style scoped></style>
