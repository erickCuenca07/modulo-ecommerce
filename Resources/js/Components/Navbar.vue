<template>
    <header class="shadow-sm">
        <div class="mx-auto max-w-screen-xl px-4 py-3 flex items-center justify-between">

            <HamburgerMenu @category-selected="handleCategorySelected" />

            <Link href="/" class="text-xl">{{ $t('navbar.home') }}</Link>

            <div class="relative flex-1 max-w-lg mx-4">
                <input v-model="searchQuery" @input="onSearchInput" @keydown.down.prevent="moveSelection(1)"
                    @keydown.up.prevent="moveSelection(-1)" @keydown.enter.prevent="goToSelectedProduct"
                    @focus="showDropdown = true" type="text" :placeholder="$t('navbar.search_placeholder')"
                    class="w-full px-4 py-2 rounded-lg border card shadow-sm" />
                <div v-if="showDropdown && (searchResults.length > 0 || isSearching || searchQuery)"
                    class="btn-menu absolute left-0 right-0 mt-2 rounded-lg shadow-lg z-50 max-h-80 overflow-y-auto">
                    <div v-if="isSearching" class="p-4 text-center text-gray-500">
                        {{ $t('navbar.searching') }}
                    </div>
                    <div v-else-if="searchResults.length === 0 && searchQuery" class="p-4 text-center text-gray-400">
                        {{ $t('navbar.no_results') }}
                    </div>
                    <ul v-else>
                        <li v-for="(product, idx) in searchResults" :key="product.id"
                            :class="['px-4 py-3 cursor-pointer flex items-center gap-3', { 'modal-search': idx === selectedIndex }]"
                            @mousedown.prevent="goToProduct(product)" @mouseenter="selectedIndex = idx">
                            <img :src="getImage(product.image)" alt="" class="w-10 h-10 object-cover rounded" />
                            <div class="flex-1">
                                <div class="font-medium">{{ getTranslatedName(product) }}</div>
                                <div class="text-xs ">{{ product.price }} €</div>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="space-x-2 flex justify-center align-middle">
                <button @click="goToWishlist" class="relative" id="wishlist-icon">
                <Motion :animate="{ scale: isWishlistBumping ? 1.2 : 1 }"
                    :transition="{ type: 'spring', stiffness: 300 }" style="display: inline-block">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        class="lucide lucide-heart">
                        <path
                            d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z" />
                    </svg>
                    <Motion v-if="wishlistCount > 0" :animate="{ scale: isWishlistBumping ? 1.3 : 1 }"
                        :transition="{ type: 'spring', stiffness: 400 }"
                        class="absolute -top-1 -right-1 bg-red-500 text-white text-xs px-1 rounded-full min-w-[18px] h-[18px] flex items-center justify-center"
                        style="display: inline-block">
                        {{ wishlistCount }}
                    </Motion>
                </Motion>
                </button>

                <Link href="/cart" class="relative" id="cart-icon">
                <Motion :animate="{ scale: isCartBumping ? 1.2 : 1 }" :transition="{ type: 'spring', stiffness: 300 }"
                    style="display: inline-block">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        class="lucide lucide-shopping-cart-icon lucide-shopping-cart">
                        <circle cx="8" cy="21" r="1" />
                        <circle cx="19" cy="21" r="1" />
                        <path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12" />
                    </svg>
                    <Motion v-if="cart.getCartCount > 0" :animate="{ scale: isCartBumping ? 1.3 : 1 }"
                        :transition="{ type: 'spring', stiffness: 400 }"
                        class="absolute top-0 right-0 bg-red-500 text-white text-xs px-1 rounded-full"
                        style="display: inline-block">
                        {{ cart.getCartCount }}
                    </Motion>
                </Motion>
                </Link>

                <a type="button" @click="changeTheme('dark')"
                    class="hs-dark-mode-active:hidden block hs-dark-mode font-medium rounded-full cursor-pointer"
                    data-hs-theme-click-value="dark">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        class="lucide lucide-moon-icon lucide-moon">
                        <path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z" />
                    </svg>
                </a>
                <a type="button" @click="changeTheme('light')"
                    class="hs-dark-mode-active:block hidden hs-dark-mode font-medium rounded-full cursor-pointer"
                    data-hs-theme-click-value="light">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        class="lucide lucide-sun-icon lucide-sun">
                        <circle cx="12" cy="12" r="4" />
                        <path d="M12 2v2" />
                        <path d="M12 20v2" />
                        <path d="m4.93 4.93 1.41 1.41" />
                        <path d="m17.66 17.66 1.41 1.41" />
                        <path d="M2 12h2" />
                        <path d="M20 12h2" />
                        <path d="m6.34 17.66-1.41 1.41" />
                        <path d="m19.07 4.93-1.41 1.41" />
                    </svg>
                </a>
            </div>

            <div class="flex items-center space-x-2">
                <div v-if="!authStore.isAuthenticated">
                    <button @click="openAuthModal" class="text-sm text-blue-600 hover:text-blue-700">
                        {{ $t('navbar.login') }}
                    </button>
                </div>
                <div v-else class="flex items-center space-x-2">
                    <div class="relative">
                        <button @click="showUserMenu = !showUserMenu" class="flex items-center space-x-1 text-sm">
                            <div
                                class="w-8 h-8 bg-blue-600 text-white rounded-full flex items-center justify-center text-xs font-medium">
                                {{ authStore.userInitials }}
                            </div>
                            <span class="hidden md:block">{{ authStore.user?.name }}</span>
                        </button>
                        <div v-if="showUserMenu"
                            class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 z-50">
                            <Link href="/user/dashboard"
                                class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                            {{ $t('navbar.account_management') }}
                            </Link>
                            <div class="border-t border-gray-100">
                                <button @click="handleLogout"
                                    class="block w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50">
                                    {{ $t('navbar.logout') }}
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <LanguageSelector />
            </div>
        </div>
    </header>

    <AuthModal :is-open="showAuthModal" @close="closeAuthModal" @success="handleAuthSuccess" />
</template>


<script>
import { useCartStore } from '@Ecommerce/Stores/cart';
import { useWishlistStore } from '@Ecommerce/Stores/wishlist';
import { useAuthStore } from '@Ecommerce/Stores/auth';
import { ref, onMounted, onUnmounted, computed, watch } from 'vue';
import { useI18n } from 'vue-i18n';
import { Motion } from 'motion-v'
import HamburgerMenu from '@Ecommerce/Components/HamburgerMenu.vue'
import AuthModal from '@Ecommerce/Components/AuthModal.vue'
import LanguageSelector from '@Ecommerce/Components/LanguageSelector.vue'
import { router } from '@inertiajs/vue3'
import { useProductTranslations } from '@Ecommerce/Composables/useProductTranslations';
import { useNotificationStore } from '@Ecommerce/Stores/notifications.js';

export default {
    name: 'Navbar',
    components: {
        Motion,
        HamburgerMenu,
        AuthModal,
        LanguageSelector
    },
    setup() {
        const { t, locale } = useI18n();
        const cart = useCartStore();
        const wishlist = useWishlistStore();
        const authStore = useAuthStore();
        const notificationsStore = useNotificationStore();
        const { getTranslatedName } = useProductTranslations();
        const isCartBumping = ref(false);
        const isWishlistBumping = ref(false);
        const showAuthModal = ref(false);
        const showUserMenu = ref(false);

        const wishlistCount = computed(() => wishlist.wishlistCount);

        const searchQuery = ref("");
        const searchResults = ref([]);
        const isSearching = ref(false);
        const showDropdown = ref(false);
        const selectedIndex = ref(-1);
        let searchTimeout = null;

        const handleClickOutside = (e) => {
            if (!e.target.closest('.max-w-lg')) {
                showDropdown.value = false;
                selectedIndex.value = -1;
            }
        };

        onMounted(() => {
            window.addEventListener('cart-bump', handleCartBump);
            window.addEventListener('wishlist-bump', handleWishlistBump);
            window.addEventListener('open-auth-modal', openAuthModal);

            authStore.init().then(() => {
                if (authStore.isAuthenticated && !wishlist.initialized) {
                    wishlist.fetchWishlist();
                }
                cart.loadCart();
            });
            document.addEventListener('click', handleClickOutside);
        });
        onUnmounted(() => {
            window.removeEventListener('cart-bump', handleCartBump);
            window.removeEventListener('wishlist-bump', handleWishlistBump);
            window.removeEventListener('open-auth-modal', openAuthModal);
            document.removeEventListener('click', handleClickOutside);
        });
        const changeTheme = (theme) => {
            const html = document.querySelector('html');
            localStorage.setItem('hs_theme', theme);

            if (theme === 'light') {
                html.classList.remove('dark');
                html.classList.add('light');
            } else if (theme === 'dark') {
                html.classList.remove('light');
                html.classList.add('dark');
            } else if (theme === 'auto') {
                if (window.matchMedia('(prefers-color-scheme: dark)').matches) {
                    html.classList.remove('light');
                    html.classList.add('dark');
                } else {
                    html.classList.remove('dark');
                    html.classList.add('light');
                }
            }
        };

        const handleCategorySelected = (category) => {
            router.visit(`/category/${category.slug}`);
        };

        const handleCartBump = () => {
            isCartBumping.value = true;
            setTimeout(() => isCartBumping.value = false, 300);
        };

        const handleWishlistBump = () => {
            isWishlistBumping.value = true;
            setTimeout(() => isWishlistBumping.value = false, 300);
        };

        const openAuthModal = () => {
            showAuthModal.value = true;
        };

        const closeAuthModal = () => {
            showAuthModal.value = false;
        };

        const handleAuthSuccess = () => {
            wishlist.initWishlist();
            cart.loadCart();
        };

        const handleLogout = async () => {
            await authStore.logout();
            await cart.clearCart();
            wishlist.resetWishlist();
            router.reload();
        };

        const goToWishlist = () => {
            if (!authStore.isAuthenticated) {
                notificationsStore.warning(t('common.login_required'));
                return;
            }
            router.visit('/user/wishlist');
        };

        const performSearch = async () => {
            const query = searchQuery.value?.trim();
            if (!query) {
                searchResults.value = [];
                return;
            }
            isSearching.value = true;
            try {
                const res = await fetch(`/api/products/search?q=${encodeURIComponent(query)}&locale=${encodeURIComponent(locale.value)}`);
                const data = await res.json();
                searchResults.value = data;
            } catch (e) {
                searchResults.value = [];
            } finally {
                isSearching.value = false;
            }
        };

        const onSearchInput = () => {
            if (searchTimeout) clearTimeout(searchTimeout);

            if (!searchQuery.value) {
                searchResults.value = [];
                isSearching.value = false;
                return;
            }

            isSearching.value = true;
            searchTimeout = setTimeout(performSearch, 300);
        };

        watch(locale, () => {
            if (searchQuery.value?.trim()) {
                if (searchTimeout) clearTimeout(searchTimeout);
                performSearch();
            }
        });

        const goToProduct = (product) => {
            showDropdown.value = false;
            selectedIndex.value = -1;
            router.visit(`/product/${product.slug}`);
        };

        const moveSelection = (dir) => {
            if (!showDropdown.value || searchResults.value.length === 0) return;
            let next = selectedIndex.value + dir;
            if (next < 0) next = searchResults.value.length - 1;
            if (next >= searchResults.value.length) next = 0;
            selectedIndex.value = next;
        };

        const goToSelectedProduct = () => {
            if (selectedIndex.value >= 0 && selectedIndex.value < searchResults.value.length) {
                goToProduct(searchResults.value[selectedIndex.value]);
            } else if (searchQuery.value.trim()) {
                showDropdown.value = false;
                selectedIndex.value = -1;
                router.visit(`/search?q=${encodeURIComponent(searchQuery.value.trim())}`);
            }
        };

        watch(searchQuery, (val) => {
            if (!val) {
                showDropdown.value = false;
                searchResults.value = [];
                selectedIndex.value = -1;
            } else {
                showDropdown.value = true;
            }
        });

        const getImage = (image) => {
            if (!image) return '/img/default.webp';
            if (image.startsWith('http')) return image;
            if (image.startsWith('/storage')) return image;
            return '/storage/' + image.replace(/^\//, '');
        };

        return {
            getTranslatedName,
            changeTheme,
            cart,
            wishlist,
            wishlistCount,
            isCartBumping,
            isWishlistBumping,
            handleCategorySelected,
            handleCartBump,
            handleWishlistBump,
            authStore,
            showAuthModal,
            showUserMenu,
            openAuthModal,
            closeAuthModal,
            handleAuthSuccess,
            handleLogout,
            searchQuery,
            searchResults,
            isSearching,
            showDropdown,
            selectedIndex,
            onSearchInput,
            goToProduct,
            moveSelection,
            goToSelectedProduct,
            getImage,
            goToWishlist,
        };
    },
};
</script>

<style lang="css" scoped></style>
