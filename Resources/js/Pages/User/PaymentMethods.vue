<template>
    <UserLayout>
        <div class="space-y-6">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">{{ $t('user_panel.menu.payment_methods') }}</h1>
                <p class="mt-2 text-gray-600">{{ $t('payment_methods.description') || 'Gestiona tus métodos de pago' }}</p>
            </div>

            <div class="bg-white rounded-lg shadow-sm border">
                <div class="p-12 text-center">
                    <div class="mx-auto flex items-center justify-center h-24 w-24 rounded-full bg-blue-100 mb-6">
                        <svg class="h-12 w-12 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                        </svg>
                    </div>
                    <div class="flex items-center justify-center space-x-2 text-sm text-gray-500">
                        <svg class="h-8 w-8 animate-pulse" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <h2 class="text-2xl font-semibold text-gray-900 mb-2">{{ $t('common.coming_soon') }}</h2>
                    </div>
                    <p class="text-gray-600 mb-6 max-w-md mx-auto">
                        {{ $t('payment_methods.coming_soon_message') || $t('common.coming_soon_message') }}
                    </p>
                </div>
            </div>
        </div>
    </UserLayout>
</template>

<script>
import UserLayout from '@Ecommerce/Components/User/UserLayout.vue';
import { useI18n } from 'vue-i18n';

export default {
    name: 'PaymentMethods',
    components: {
        UserLayout
    },
    props: {
        user: {
            type: Object,
            required: true
        }
    },
    setup() {
        const { t } = useI18n();
        return { t };
    }
};
</script>
