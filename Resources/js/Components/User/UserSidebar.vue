<template>
    <LoadingSpinner v-if="isLoading && !isInfiniteScroll" />
    <aside
        :class="[
            'hidden lg:flex flex-col fixed left-0 top-[73px] bottom-0 bg-white border-r border-gray-200 z-30 transition-all duration-300',
            isCollapsed ? 'w-16' : 'w-64'
        ]"
    >
        <div class="p-4 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <div v-if="!isCollapsed" class="flex items-center space-x-2">
                    <h2 class="text-lg font-bold text-gray-900">{{ t('user_panel.title') }}</h2>
                </div>
                <button
                    @click="emit('toggle-collapse')"
                    class="p-1 rounded-md text-gray-600 hover:text-gray-900 hover:bg-gray-100"
                >
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path
                            v-if="!isCollapsed"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M11 19l-7-7 7-7m8 14l-7-7 7-7"
                        />
                        <path
                            v-else
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M13 5l7 7-7 7M5 5l7 7-7 7"
                        />
                    </svg>
                </button>
            </div>
        </div>

        <nav class="flex-1 overflow-y-auto py-4">
            <ul class="space-y-1 px-2">
                <li v-for="item in menuItems" :key="item.name">
                    <Link
                        :href="item.route"
                        :class="[
                            'flex items-center space-x-3 px-3 py-2 rounded-md text-sm font-medium transition-colors',
                            isActiveRoute(item.route)
                                ? 'bg-blue-50 text-blue-700'
                                : 'text-gray-700 hover:bg-gray-100 hover:text-gray-900',
                            isCollapsed ? 'justify-center' : ''
                        ]"
                        :title="isCollapsed ? item.label : ''"
                    >
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" :d="item.icon" />
                        </svg>
                        <span v-if="!isCollapsed" class="flex-1">{{ item.label }}</span>
                    </Link>
                </li>
            </ul>
        </nav>

        <div v-if="!isCollapsed" class="p-4 border-t border-gray-200">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 bg-blue-600 text-white rounded-full flex items-center justify-center text-sm font-medium">
                    {{ authStore.userInitials }}
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-gray-900 truncate">{{ authStore.user?.name }}</p>
                    <p class="text-xs text-gray-500 truncate">{{ authStore.user?.email }}</p>
                </div>
            </div>
        </div>
    </aside>

    <aside
        :class="[
            'lg:hidden fixed left-0 top-[73px] bottom-0 bg-white border-r border-gray-200 z-50 transform transition-transform duration-300 w-64',
            isMobileDrawerOpen ? 'translate-x-0' : '-translate-x-full'
        ]"
    >
        <div class="p-4 border-b border-gray-200 flex items-center justify-between">
            <h2 class="text-lg font-bold text-gray-900">{{ t('user_panel.title') }}</h2>
            <button
                @click="emit('close-mobile-drawer')"
                class="p-1 rounded-md text-gray-600 hover:text-gray-900 hover:bg-gray-100"
            >
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <nav class="flex-1 overflow-y-auto py-4">
            <ul class="space-y-1 px-2">
                <li v-for="item in menuItems" :key="item.name">
                    <Link
                        :href="item.route"
                        @click="emit('close-mobile-drawer')"
                        :class="[
                            'flex items-center space-x-3 px-3 py-2 rounded-md text-sm font-medium transition-colors',
                            isActiveRoute(item.route)
                                ? 'bg-blue-50 text-blue-700'
                                : 'text-gray-700 hover:bg-gray-100 hover:text-gray-900'
                        ]"
                    >
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" :d="item.icon" />
                        </svg>
                        <span class="flex-1">{{ item.label }}</span>
                    </Link>
                </li>
            </ul>
        </nav>

        <div class="p-4 border-t border-gray-200">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 bg-blue-600 text-white rounded-full flex items-center justify-center text-sm font-medium">
                    {{ authStore.userInitials }}
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-gray-900 truncate">{{ authStore.user?.name }}</p>
                    <p class="text-xs text-gray-500 truncate">{{ authStore.user?.email }}</p>
                </div>
            </div>
        </div>
    </aside>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { useI18n } from 'vue-i18n';
import { Link, router } from '@inertiajs/vue3';
import { useUserPanel } from '@Ecommerce/Composables/useUserPanel';
import LoadingSpinner from '@Ecommerce/Components/LoadingSpinner.vue';

const props = defineProps({
    isCollapsed: {
        type: Boolean,
        default: false
    },
    isMobileDrawerOpen: {
        type: Boolean,
        default: false
    }
});

const emit = defineEmits(['toggle-collapse', 'close-mobile-drawer']);

const { t } = useI18n();
const { menuItems, isActiveRoute, authStore } = useUserPanel();

const isLoading = ref(false);
const isInfiniteScroll = ref(false);

onMounted(() => {
    router.on('start', (event) => {
        const isScrollRequest = event.detail.visit.only && event.detail.visit.only.includes('products');
        isInfiniteScroll.value = isScrollRequest;
        if (!isScrollRequest) {
            isLoading.value = true;
        }
    });
    router.on('finish', () => {
        isLoading.value = false;
        isInfiniteScroll.value = false;
    });
});
</script>

