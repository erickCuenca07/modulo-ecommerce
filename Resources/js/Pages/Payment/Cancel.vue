<template>
    <Transition name="modal-fade">
        <div v-if="isOpenCancelModal" class="fixed inset-0 z-50 overflow-y-auto">
            <div class="fixed inset-0 dark overlay" @click="closeModal"></div>

            <div class="flex min-h-full items-center justify-center p-4 hs-overlay-animation-target">
                <div class="relative w-full max-w-md transform overflow-hidden rounded-lg bg-white shadow-xl transition-all">
                    <div class="flex items-center justify-between p-6 border-b">
                        <h3 class="text-lg font-semibold text-gray-900">
                            {{ $t('payment.cancel.title') }}
                        </h3>
                        <button @click="closeModal" class="text-gray-400 hover:text-gray-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>


                    <div class="p-6">
                        <div class="text-center mb-6">
                            <div
                                class="mx-auto flex items-center justify-center h-12 w-12 sm:h-14 sm:w-14 rounded-full bg-yellow-100/80 backdrop-blur-sm mb-4">
                                <svg class="h-6 w-6 sm:h-7 sm:w-7 text-yellow-600" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z">
                                    </path>
                                </svg>
                            </div>
                            <h2 class="text-xl sm:text-2xl font-extrabold text-gray-900 mb-2">
                                {{ $t('payment.cancel.heading') }}
                            </h2>
                            <p class="text-sm sm:text-base text-gray-600">
                                {{ $t('payment.cancel.description') }}
                            </p>
                        </div>

                        <div class="space-y-6">
                            <div class="p-4 rounded-lg border border-yellow-200 bg-yellow-50">
                                <div class="flex gap-3">
                                    <div class="flex-shrink-0">
                                        <svg class="h-5 w-5 sm:h-6 sm:w-6 text-yellow-400" fill="currentColor"
                                            viewBox="0 0 20 20">
                                            <path fill-rule="evenodd"
                                                d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z"
                                                clip-rule="evenodd"></path>
                                        </svg>
                                    </div>
                                    <div class="flex-1">
                                        <h3 class="text-sm sm:text-base font-medium text-yellow-800 mb-2">
                                            {{ $t('payment.cancel.info_title') }}
                                        </h3>
                                        <div class="text-sm sm:text-base text-yellow-700">
                                            <p>{{ $t('payment.cancel.info_message') }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="space-y-3">
                                <button @click="closeModal"
                                    class="w-full flex justify-center py-3 px-4 border border-transparent cursor-pointer rounded-lg text-sm sm:text-base font-medium bg-blue-600 text-white hover:bg-blue-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
                                    {{ $t('payment.cancel.back_to_cart') }}
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </Transition>
</template>

<script setup>
import { useI18n } from 'vue-i18n';
import { Link, router } from '@inertiajs/vue3';

const { t } = useI18n();

const props = defineProps({
    isOpenCancelModal: {
        type: Boolean,
        default: false
    },
});

const emit = defineEmits(['close']);

const closeModal = () => {
    emit('close');
    // Limpiar el query parameter de la URL
    const url = new URL(window.location)
    url.searchParams.delete('payment_cancelled');
    window.history.replaceState({}, '', url);
};
</script>

<style>
.modal-fade-enter-active,
.modal-fade-leave-active {
    transition: opacity 0.2s, transform 0.2s;
}

.modal-fade-enter-from,
.modal-fade-leave-to {
    opacity: 0;
    transform: scale(0.95);
}

.modal-fade-enter-to,
.modal-fade-leave-from {
    opacity: 1;
    transform: scale(1);
}
</style>
