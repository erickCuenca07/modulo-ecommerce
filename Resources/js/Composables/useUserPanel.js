import { computed } from 'vue';
import { usePage } from '@inertiajs/vue3';
import { useI18n } from 'vue-i18n';
import { useAuthStore } from '@Ecommerce/Stores/auth';

export function useUserPanel() {
    const { t } = useI18n();
    const authStore = useAuthStore();
    const page = usePage();

    const menuItems = computed(() => [
        {
            name: 'dashboard',
            label: t('user_panel.menu.dashboard'),
            route: '/user/dashboard',
            routeName: 'user.dashboard',
            icon: 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6'
        },
        {
            name: 'personal-data',
            label: t('user_panel.menu.personal_data'),
            route: '/user/personal-data',
            routeName: 'user.personal-data',
            icon: 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z'
        },
        {
            name: 'addresses',
            label: t('user_panel.menu.addresses'),
            route: '/user/addresses',
            routeName: 'user.addresses',
            icon: 'M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z M15 11a3 3 0 11-6 0 3 3 0 016 0z'
        },
        {
            name: 'orders',
            label: t('user_panel.menu.orders'),
            route: '/user/orders',
            routeName: 'user.orders',
            icon: 'M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z'
        },
        {
            name: 'wishlist',
            label: t('user_panel.menu.wishlist'),
            route: '/user/wishlist',
            routeName: 'user.wishlist',
            icon: 'M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z'
        },
        {
            name: 'payment-methods',
            label: t('user_panel.menu.payment_methods'),
            route: '/user/payment-methods',
            routeName: 'user.payment-methods',
            icon: 'M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z'
        },
        {
            name: 'coupons',
            label: t('user_panel.menu.coupons'),
            route: '/user/coupons',
            routeName: 'user.coupons',
            icon: 'M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z'
        },
        {
            name: 'settings',
            label: t('user_panel.menu.settings'),
            route: '/user/settings',
            routeName: 'user.settings',
            icon: 'M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z M15 12a3 3 0 11-6 0 3 3 0 016 0z'
        }
    ]);

    const isActiveRoute = (route) => {
        return page.url.startsWith(route);
    };

    return {
        authStore,
        menuItems,
        isActiveRoute,
        page
    };
}

