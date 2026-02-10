<template>
    <UserLayout>
        <div class="space-y-6">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">{{ $t('user_panel.menu.settings') }}</h1>
                <p class="mt-2 text-gray-600">{{ $t('settings.description') || 'Configura tus preferencias de cuenta' }}</p>
            </div>

            <div class="bg-white rounded-lg shadow-sm border">
                <div class="p-12 text-center">
                    <div class="mx-auto flex items-center justify-center h-24 w-24 rounded-full bg-purple-100 mb-6">
                        <svg class="h-12 w-12 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>
                    <div class="flex items-center justify-center space-x-2 text-sm text-gray-500">
                        <svg class="h-8 w-8 animate-pulse" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <h2 class="text-2xl font-semibold text-gray-900 mb-2">{{ $t('common.coming_soon') }}</h2>
                    </div>
                    <p class="text-gray-600 mb-6 max-w-md mx-auto">
                        {{ $t('settings.coming_soon_message') || $t('common.coming_soon_message') }}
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
    name: 'Settings',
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
