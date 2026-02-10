<template>
    <div class="min-h-screen bg-gray-50 flex flex-col">
        <Navbar />

        <div
            v-if="isMobileDrawerOpen"
            class="fixed inset-0 bg-black bg-opacity-50 z-40 lg:hidden"
            style="top: 73px;"
            @click="closeMobileDrawer"
        ></div>

        <div class="flex flex-1">
            <UserSidebar
                :is-collapsed="isSidebarCollapsed"
                :is-mobile-drawer-open="isMobileDrawerOpen"
                @toggle-collapse="toggleSidebar"
                @close-mobile-drawer="closeMobileDrawer"
            />

            <div
                :class="[
                    'flex-1 transition-all duration-300',
                    isSidebarCollapsed ? 'lg:ml-16' : 'lg:ml-64'
                ]"
            >

                <main class="p-4 sm:p-6 lg:p-8">
                    <slot />
                </main>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, onMounted, onUnmounted } from 'vue';
import { useAuthStore } from '@Ecommerce/Stores/auth';
import UserSidebar from './UserSidebar.vue';
import Navbar from '@Ecommerce/Components/Navbar.vue';

const authStore = useAuthStore();
const isSidebarCollapsed = ref(false);
const isMobileDrawerOpen = ref(false);

function toggleSidebar() {
    isSidebarCollapsed.value = !isSidebarCollapsed.value;
}

function openMobileDrawer() {
    isMobileDrawerOpen.value = true;
}

function closeMobileDrawer() {
    isMobileDrawerOpen.value = false;
}

function handleResize() {
    if (window.innerWidth >= 1024) {
        isMobileDrawerOpen.value = false;
    }
}

onMounted(() => {
    window.addEventListener('resize', handleResize);
});

onUnmounted(() => {
    window.removeEventListener('resize', handleResize);
});

defineExpose({
    openMobileDrawer,
    authStore
});
</script>

