<template>
    <UserLayout>
        <div class="space-y-6">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">{{ $t('user_panel.menu.coupons') }}</h1>
                <p class="mt-2 text-gray-600">{{ $t('coupons.description') || 'Gestiona tus cupones y descuentos' }}</p>
            </div>

            <div class="bg-white rounded-lg shadow-sm border">
                <div class="p-12 text-center">
                    <div class="mx-auto flex items-center justify-center h-24 w-24 rounded-full bg-green-100 mb-6">
                        <svg class="h-12 w-12 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z" />
                        </svg>
                    </div>
                    <div class="flex items-center justify-center space-x-2 text-sm text-gray-500">
                        <svg class="h-8 w-8 animate-pulse" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <h2 class="text-2xl font-semibold text-gray-900 mb-2">{{ $t('common.coming_soon') }}</h2>
                    </div>
                    <p class="text-gray-600 mb-6 max-w-md mx-auto">
                        {{ $t('coupons.coming_soon_message') || $t('common.coming_soon_message') }}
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
    name: 'Coupons',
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
