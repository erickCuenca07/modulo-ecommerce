<template>
    <UserLayout>
        <div class="space-y-6">

            <div>
                <h1 class="text-3xl font-bold text-gray-900">{{ $t('user_panel.menu.orders') }}</h1>
                <p class="mt-2 text-gray-600">{{ $t('orders.description') }}</p>
            </div>

            <div class="bg-white rounded-lg shadow-sm border p-4">
                <div class="flex flex-wrap gap-4">

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            {{ $t('orders.filter_by_status') }}
                        </label>
                        <select v-model="filters.status" @change="handleFilterChange"
                            class="px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option value="">{{ $t('orders.all_statuses') }}</option>
                            <option value="pending">{{ $t('order.status.pending') }}</option>
                            <option value="processing">{{ $t('order.status.processing') }}</option>
                            <option value="shipped">{{ $t('order.status.shipped') }}</option>
                            <option value="delivered">{{ $t('order.status.delivered') }}</option>
                            <option value="completed">{{ $t('order.status.completed') || 'Completado' }}</option>
                            <option value="cancelled">{{ $t('order.status.cancelled') }}</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            {{ $t('orders.filter_by_date') }}
                        </label>
                        <select v-model="filters.dateRange" @change="handleFilterChange"
                            class="px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option value="">{{ $t('orders.all_dates') }}</option>
                            <option value="last_30_days">{{ $t('orders.last_30_days') }}</option>
                            <option value="last_3_months">{{ $t('orders.last_3_months') }}</option>
                            <option value="last_6_months">{{ $t('orders.last_6_months') }}</option>
                            <option value="last_year">{{ $t('orders.last_year') }}</option>
                        </select>
                    </div>

                    <div class="flex-1 min-w-[200px]">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            {{ $t('orders.search_orders') }}
                        </label>
                        <input v-model="filters.search" @input="debounceSearch" type="text"
                            :placeholder="$t('orders.search_placeholder') || 'Buscar por número de pedido...'"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" />
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-sm border">
                <div class="px-6 py-4 border-b border-gray-200">
                    <div class="flex justify-between items-center">
                        <h2 class="text-lg font-medium text-gray-900">
                            {{ $t('orders.your_orders') }} ({{ pagination.total }})
                        </h2>
                        <div v-if="pagination.total > 0" class="text-sm text-gray-600">
                            {{ $t('orders.showing') }} {{ pagination.from }}-{{ pagination.to }} {{ $t('orders.of') }}
                            {{ pagination.total }}
                        </div>
                    </div>
                </div>

                <div class="p-6">
                    <div v-if="isLoading" class="text-center py-12">
                        <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600 mx-auto"></div>
                        <p class="mt-2 text-gray-600">{{ $t('common.loading') }}</p>
                    </div>

                    <div v-else-if="orders.length === 0" class="text-center py-12">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                        </svg>
                        <p class="mt-2 text-gray-500">{{ $t('orders.no_orders') }}</p>
                        <Link href="/" class="mt-4 inline-block text-blue-600 hover:text-blue-700 font-medium">
                        {{ $t('orders.start_shopping') }}
                        </Link>
                    </div>

                    <div v-else class="space-y-4">
                        <div v-for="order in orders" :key="order.id"
                            class="border border-gray-200 rounded-lg p-6 hover:bg-gray-50 transition-colors">
                            <div class="flex justify-between items-start mb-4">
                                <div>
                                    <h3 class="text-lg font-medium text-gray-900">{{ order.order_number }}</h3>
                                    <p class="text-sm text-gray-600">{{ formatDate(order.created_at) }}</p>
                                </div>
                                <div class="text-right">
                                    <div class="text-lg font-bold text-gray-900">{{ order.total }} €</div>
                                    <span :class="getStatusClass(order.status)"
                                        class="mt-1 inline-block px-2 py-1 text-xs rounded-full">
                                        {{ getStatusText(order.status) }}
                                    </span>
                                </div>
                            </div>

                            <div class="mb-4">
                                <div class="flex flex-wrap gap-2">
                                    <div v-for="item in order.items" :key="item.id"
                                        class="flex items-center space-x-2 bg-gray-100 rounded-lg px-3 py-2">
                                        <img :src="getImage(item.product.image)" :alt="item.product.name"
                                            class="w-8 h-8 object-cover rounded" @error="handleImageError" />
                                        <span class="text-sm text-gray-700">{{ item.product.name }}</span>
                                        <span class="text-xs text-gray-500">x{{ item.quantity }}</span>
                                    </div>
                                    <div v-if="order.items_count > order.items.length"
                                        class="text-sm text-gray-500 flex items-center px-3 py-2">
                                        +{{ order.items_count - order.items.length }} {{ $t('orders.more_items') || 'más productos' }}
                                    </div>
                                </div>
                            </div>

                            <div class="flex justify-between items-center pt-4 border-t border-gray-200">
                                <div class="text-sm text-gray-600">
                                    {{ order.items_count }} {{ $t('orders.items') }}
                                </div>
                                <div class="flex space-x-2">
                                    <button @click="viewOrderDetails(order)"
                                        class="px-4 py-2 text-sm bg-blue-600 text-white rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-colors">
                                        {{ $t('orders.view_details') }}
                                    </button>
                                    <button
                                        v-if="order.status === 'delivered' || order.status === 'completed' || order.status === 'paid'"
                                        @click="downloadInvoice(order.id)" :disabled="invoiceLoading"
                                        class="px-4 py-2 text-sm bg-green-600 text-white rounded-md hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition-colors">
                                        {{ invoiceLoading ? $t('common.loading') : $t('orders.download_invoice') }}
                                        <span v-if="invoiceLoading"
                                            class="animate-spin rounded-full h-4 w-4 border-b-2 border-white mx-2"></span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div v-if="pagination.last_page > 1" class="mt-6 flex justify-center">
                        <nav class="flex space-x-2">
                            <button @click="changePage(pagination.current_page - 1)"
                                :disabled="pagination.current_page === 1"
                                class="px-3 py-2 text-sm border border-gray-300 rounded-md hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed transition-colors">
                                {{ $t('common.previous') }}
                            </button>

                            <button v-for="page in getPageNumbers()" :key="page" @click="changePage(page)" :class="[
                                'px-3 py-2 text-sm border rounded-md transition-colors',
                                page === pagination.current_page
                                    ? 'bg-blue-600 text-white border-blue-600'
                                    : 'border-gray-300 hover:bg-gray-50'
                            ]">
                                {{ page }}
                            </button>

                            <button @click="changePage(pagination.current_page + 1)"
                                :disabled="pagination.current_page === pagination.last_page"
                                class="px-3 py-2 text-sm border border-gray-300 rounded-md hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed transition-colors">
                                {{ $t('common.next') }}
                            </button>
                        </nav>
                    </div>
                </div>
            </div>
        </div>

        <OrderDetailModal v-if="selectedOrder" :order="selectedOrder" @close="selectedOrder = null" />
    </UserLayout>
</template>

<script>
import { ref, onMounted } from 'vue';
import { useAuthStore } from '@Ecommerce/Stores/auth';
import { useI18n } from 'vue-i18n';
import { Link, router } from '@inertiajs/vue3';
import axios from 'axios';
import UserLayout from '@Ecommerce/Components/User/UserLayout.vue';
import OrderDetailModal from '@Ecommerce/Components/User/OrderDetailModal.vue';

export default {
    name: 'Orders',
    components: {
        UserLayout,
        Link,
        OrderDetailModal
    },
    props: {
        user: {
            type: Object,
            required: true
        }
    },
    setup() {
        const { t } = useI18n();
        const authStore = useAuthStore();

        const orders = ref([]);
        const selectedOrder = ref(null);
        const isLoading = ref(false);
        const invoiceLoading = ref(false);
        const filters = ref({
            status: '',
            dateRange: '',
            search: ''
        });
        const pagination = ref({
            current_page: 1,
            last_page: 1,
            per_page: 5,
            total: 0,
            from: 0,
            to: 0
        });
        let searchTimeout = null;

        const loadOrders = async (page = null) => {

            const currentPage = page !== null ? page : pagination.value.current_page;

            isLoading.value = true;

            try {
                const params = {
                    page: currentPage,
                    per_page: pagination.value.per_page,
                };

                if (filters.value.status) {
                    params.status = filters.value.status;
                }
                if (filters.value.dateRange) {
                    params.dateRange = filters.value.dateRange;
                }
                if (filters.value.search) {
                    params.search = filters.value.search;
                }

                const response = await axios.get(`/api/orders`, {
                    params: params
                });

                if (response.status === 200) {
                    const data = response.data;
                    orders.value = data.orders.data || [];
                    pagination.value = {
                        current_page: data.orders.current_page,
                        last_page: data.orders.last_page,
                        per_page: data.orders.per_page,
                        total: data.orders.total,
                        from: data.orders.from,
                        to: data.orders.to,
                    };
                } else if (response.status === 401) {
                    authStore.logout();
                    router.visit('/');
                }
            } catch (error) {
                console.error('Error loading orders:', error);
                if (error.response?.status === 401) {
                    authStore.logout();
                    router.visit('/');
                }
            } finally {
                isLoading.value = false;
            }
        };

        const debounceSearch = () => {
            if (searchTimeout) clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                pagination.value.current_page = 1;
                loadOrders(1);
            }, 500);
        };

        const handleFilterChange = () => {
            pagination.value.current_page = 1;
            loadOrders(1);
        };

        const changePage = (page) => {
            if (page >= 1 && page <= pagination.value.last_page) {
                loadOrders(page);
                // Scroll al inicio de la lista
                window.scrollTo({ top: 0, behavior: 'smooth' });
            }
        };

        const getPageNumbers = () => {
            const pages = [];
            const current = pagination.value.current_page;
            const last = pagination.value.last_page;

            const start = Math.max(1, current - 2);
            const end = Math.min(last, current + 2);

            for (let i = start; i <= end; i++) {
                pages.push(i);
            }

            return pages;
        };

        onMounted(() => {
            loadOrders();
        });

        const viewOrderDetails = (order) => {
            selectedOrder.value = order;
        };

        const downloadInvoice = async (orderId) => {
            try {
                invoiceLoading.value = true;
                window.location.href = (`orders/${orderId}/invoice`);

                setTimeout(() => {
                    invoiceLoading.value = false;
                }, 3000);
            } catch (error) {
                console.error('Error downloading invoice:', error);
            }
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

        const handleImageError = (event) => {
            event.target.src = '/img/default.webp';
        };

        return {
            authStore,
            orders,
            selectedOrder,
            isLoading,
            invoiceLoading,
            filters,
            pagination,
            loadOrders,
            debounceSearch,
            handleFilterChange,
            changePage,
            getPageNumbers,
            viewOrderDetails,
            downloadInvoice,
            formatDate,
            getStatusClass,
            getStatusText,
            getImage,
            handleImageError
        };
    }
};
</script>
