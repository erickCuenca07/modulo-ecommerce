<template>
    <Transition name="modal-fade">
        <div v-if="isOpenSuccessModal" class="fixed inset-0 z-50 overflow-y-auto">
            <div class="fixed inset-0 dark overlay" @click="closeModal"></div>

            <div class="flex min-h-full items-center justify-center p-4 hs-overlay-animation-target">
                <div class="relative w-full max-w-md transform overflow-hidden rounded-lg bg-white shadow-xl transition-all">
                    <div class="flex items-center justify-between p-6 border-b">
                        <h3 class="text-lg font-semibold text-gray-900">
                            {{ $t('payment.success.title') }}
                        </h3>
                        <button @click="closeModal" class="text-gray-400 hover:text-gray-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>

                    <div class="p-6">
                        <div class="text-center mb-6">
                            <div v-if="order">
                                <div class="p-4 rounded-lg ">
                                    <h3 class="text-base sm:text-lg font-medium text-gray-900 mb-2">{{ $t('payment.success.order_details') }}</h3>
                                    <div class="space-y-2 text-sm sm:text-base">
                                        <div class="flex flex-col sm:flex-row sm:justify-between gap-1 sm:gap-0">
                                            <span class="text-gray-600">{{ $t('payment.success.order_number') }}:</span>
                                            <span class="font-medium">#{{ order.id }}</span>
                                        </div>
                                        <div class="flex flex-col sm:flex-row sm:justify-between gap-1 sm:gap-0">
                                            <span class="text-gray-600">{{ $t('payment.success.order_total') }}:</span>
                                            <span class="font-medium">{{ order.total }} €</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="space-y-3">
                            <button @click="closeModal" class="w-full flex justify-center py-3 px-4 border border-transparent cursor-pointer rounded-lg text-sm sm:text-base font-medium bg-blue-600 text-white hover:bg-blue-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
                                {{ $t('payment.success.back_to_home') }}
                            </button>
                            
                            <Link href="/user/orders" class="w-full flex justify-center py-3 px-4 border border-transparent cursor-pointer rounded-lg text-sm sm:text-base font-medium bg-blue-600 text-white hover:bg-blue-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
                                {{ $t('payment.success.back_to_orders') }}
                            </Link>
                        </div>

                    </div>

                </div>
            </div>
        </div>
    </Transition>
</template>

<script setup>
import { useI18n } from 'vue-i18n';
import { Link } from '@inertiajs/vue3';
import { computed } from 'vue';
const { t } = useI18n();

const props = defineProps({
    isOpenSuccessModal: {
        type: Boolean,
        default: false
    },
    order: {
        type: Object,
        required: false
    }
})

const emit = defineEmits(['close']);

const closeModal = () => {
    emit('close');

    const url = new URL(window.location)
    url.searchParams.delete('payment_success');
    url.searchParams.delete('order_id');
    window.history.replaceState({}, '', url);
}

</script>

<style>
.modal-fade-enter-active, .modal-fade-leave-active {
  transition: opacity 0.2s, transform 0.2s;
}
.modal-fade-enter-from, .modal-fade-leave-to {
  opacity: 0;
  transform: scale(0.95);
}
.modal-fade-enter-to, .modal-fade-leave-from {
  opacity: 1;
  transform: scale(1);
}

</style>
