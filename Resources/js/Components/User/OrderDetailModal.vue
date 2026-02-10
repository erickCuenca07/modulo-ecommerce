<template>
    <div class="fixed inset-0 overlay flex items-center justify-center z-50 p-4" @click.self="emit('close')">
        <div class="bg-white rounded-lg max-w-4xl w-full max-h-[90vh] overflow-y-auto">
            <div class="sticky top-0 bg-white border-b border-gray-200 px-6 py-4 z-10">
                <div class="flex justify-between items-center">
                    <h2 class="text-lg font-semibold text-gray-900">
                        {{ t('orders.order_details') }} {{ order?.order_number ?? '' }}
                    </h2>
                    <button @click="emit('close')" class="text-gray-400 hover:text-gray-600 transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>

            <div v-if="isLoading" class="p-12 text-center">
                <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600 mx-auto"></div>
                <p class="mt-2 text-gray-600">{{ t('common.loading') }}</p>
            </div>

            <div v-else-if="error" class="p-12 text-center">
                <svg class="mx-auto h-12 w-12 text-red-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <p class="mt-2 text-gray-600">{{ error }}</p>
                <button @click="loadOrderDetails"
                    class="mt-4 px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                    {{ t('common.retry') || 'Reintentar' }}
                </button>
            </div>

            <div v-else-if="order" class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div class="bg-gray-50 rounded-lg p-4">
                        <h3 class="text-sm font-medium text-gray-700 mb-3">{{ t('orders.order_info') }}</h3>
                        <div class="space-y-2 text-sm">
                            <div class="flex justify-between">
                                <span class="text-gray-600">{{ t('orders.order_date') }}:</span>
                                <span class="font-medium text-gray-900">{{ formatDate(order.created_at) }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">{{ t('orders.status') }}:</span>
                                <span :class="getStatusClass(order.status)" class="px-2 py-1 text-xs rounded-full">
                                    {{ getStatusText(order.status) }}
                                </span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">{{ t('orders.total') }}:</span>
                                <span class="font-medium text-gray-900">{{ order.total }} €</span>
                            </div>
                        </div>
                    </div>

                    <div class="bg-gray-50 rounded-lg p-4">
                        <h3 class="text-sm font-medium text-gray-700 mb-3">{{ t('orders.shipping_address') }}</h3>
                        <div class="text-sm text-gray-600">
                            <p v-if="order.address" class="whitespace-pre-line">{{ order.address.line1 }}</p>
                            <p v-if="order.address" class="whitespace-pre-line">{{ order.address.line2 }}</p>
                            <p v-if="order.address" class="whitespace-pre-line">{{ order.address.city }}</p>
                            <p v-if="order.address" class="whitespace-pre-line">{{ order.address.postal_code }}</p>
                            <p v-if="order.address" class="whitespace-pre-line">{{ order.address.country }}</p>
                            <p v-else class="text-gray-400">{{ t('orders.no_address') || 'No hay dirección registrada' }}</p>
                        </div>
                    </div>
                </div>

                <div v-if="order.shipment" class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div v-if="order.shipment" class="bg-gray-50 rounded-lg p-4">
                        <h3 class="text-sm font-medium text-gray-700 mb-3">{{ t('orders.shipment_info') || 'Información de envío' }}</h3>
                        <div class="space-y-2 text-sm">
                            <div v-if="order.shipment.shipping_method" class="flex justify-between">
                                <span class="text-gray-600">{{ t('orders.shipping_method') || 'Método de envío' }}:</span>
                                <span class="font-medium text-gray-900">{{ order.shipment.shipping_method }}</span>
                            </div>
                            <div v-if="order.shipment.tracking_number" class="flex justify-between">
                                <span class="text-gray-600">{{ t('orders.tracking_number') || 'Número de seguimiento' }}:</span>
                                <span class="font-medium text-gray-900">{{ order.shipment.tracking_number }}</span>
                            </div>
                            <div v-if="order.shipment.status" class="flex justify-between">
                                <span class="text-gray-600">{{ t('orders.shipment_status') || 'Estado' }}:</span>
                                <span :class="getStatusClass(order.shipment.status)"
                                    class="px-2 py-1 text-xs rounded-full">{{ getStatusText(order.shipment.status) }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div>
                    <h3 class="text-sm font-medium text-gray-700 mb-4">{{ t('orders.order_items') }}</h3>
                    <div class="space-y-4">
                        <div v-for="item in order.items" :key="item.id"
                            class="flex items-center space-x-4 border border-gray-200 rounded-lg p-4 hover:bg-gray-50 transition-colors">
                            <img :src="getImage(item.product.image)" :alt="item.product.name"
                                class="w-16 h-16 object-cover rounded" @error="handleImageError" />
                            <div class="flex-1">
                                <h4 class="font-medium text-gray-900">{{ item.product.name }}</h4>
                                <div class="mt-1 flex items-center space-x-4 text-sm text-gray-600">
                                    <span>{{ t('orders.quantity') }}: {{ item.quantity }}</span>
                                    <span>{{ t('orders.price') }}: {{ item.price }} €</span>
                                </div>
                            </div>
                            <div class="text-right">
                                <div class="font-medium text-gray-900">{{ item.subtotal }} €</div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-6 pt-6 border-t border-gray-200">
                        <div class="flex justify-between items-center">
                            <span class="text-lg font-semibold text-gray-900">{{ t('orders.total') }}:</span>
                            <span class="text-2xl font-bold text-gray-900">{{ order.total }} €</span>
                        </div>
                    </div>
                </div>

                <div class="mt-6 pt-6 border-t border-gray-200 flex justify-end space-x-3">
                    <button @click="emit('close')"
                        class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition-colors">
                        {{ t('common.close') }}
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, onMounted, onUnmounted } from 'vue';
import { useI18n } from 'vue-i18n';

const props = defineProps({
    order: {
        type: Object,
        required: true
    }
});

const emit = defineEmits(['close']);

const { t } = useI18n();

const isLoading = ref(false);
const error = ref(null);

function loadOrderDetails() {
    isLoading.value = true;
    error.value = null;
    isLoading.value = false;
}

function formatDate(dateString) {
    return new Date(dateString).toLocaleDateString('es-ES', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });
}

const STATUS_CLASSES = {
    pending: 'bg-yellow-100 text-yellow-800',
    processing: 'bg-blue-100 text-blue-800',
    shipped: 'bg-purple-100 text-purple-800',
    delivered: 'bg-green-100 text-green-800',
    completed: 'bg-green-100 text-green-800',
    cancelled: 'bg-red-100 text-red-800',
    failed: 'bg-red-100 text-red-800',
    paid: 'bg-green-100 text-green-800'
};

function getStatusClass(status) {
    return STATUS_CLASSES[status] ?? 'bg-gray-100 text-gray-800';
}

function getStatusText(status) {
    return t(`order.status.${status}`) ?? status;
}

function getImage(image) {
    if (!image) return '/img/default.webp';
    if (image.startsWith('http')) return image;
    if (image.startsWith('/storage')) return image;
    return '/storage/' + image.replace(/^\//, '');
}

function handleImageError(event) {
    event.target.src = '/img/default.webp';
}

function handleEsc(e) {
    if (e.key === 'Escape') {
        emit('close');
    }
}

onMounted(() => {
    document.addEventListener('keydown', handleEsc);
});

onUnmounted(() => {
    document.removeEventListener('keydown', handleEsc);
});
</script>
