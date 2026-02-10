import { defineStore } from 'pinia';
import { ref, computed } from 'vue';
import axios from 'axios';
import { useAuthStore } from './auth.js';
import { useNotificationStore } from './notifications.js';
import { useI18n } from 'vue-i18n';
import { getCurrentLocale } from '../i18n.js';

export const useCartStore = defineStore('cart', () => {
    const authStore = useAuthStore();
    const notificationStore = useNotificationStore();
    const { t } = useI18n();
    const currentLocale = getCurrentLocale();
    const cartItems = ref([]);
    const cartTotal = ref(0);
    const cartCount = ref(0);
    const isLoading = ref(false);
    const isLoadingCheckout = ref(false);
    const shippingMethods = ref([]);
    const selectedShippingMethod = ref(null);
    const isLoadingShippingMethods = ref(false);

    const getCartItems = computed(() => cartItems.value);
    const getCartTotal = computed(() => cartTotal.value);
    const getCartCount = computed(() => cartCount.value);
    const getIsLoading = computed(() => isLoading.value);
    const getIsLoadingCheckout = computed(() => isLoadingCheckout.value);
    const getShippingMethods = computed(() => shippingMethods.value);
    const getSelectedShippingMethod = computed(() => selectedShippingMethod.value);
    const getIsLoadingShippingMethods = computed(() => isLoadingShippingMethods.value);

    const getTotalWithShipping = computed(() => {
        const subtotal = cartTotal.value;
        const shippingPrice = selectedShippingMethod.value?.calculated_price || 0;
        return subtotal + shippingPrice;
    });

    const getLocalStorageCart = () => {
        try {
            const cart = localStorage.getItem('cart');
            return cart ? JSON.parse(cart) : [];
        } catch (error) {
            console.error('Error reading cart from localStorage:', error);
            return [];
        }
    };

    const saveLocalStorageCart = (items) => {
        try {
            localStorage.setItem('cart', JSON.stringify(items));
        } catch (error) {
            console.error('Error saving cart to localStorage:', error);
        }
    };

    const syncCartToBackend = async () => {
        if (!authStore.isAuthenticated) return;
        const items = cartItems.value;
        if (items.length > 0) {
            const payload = items.map(item => ({
                product_id: item.product.id,
                quantity: item.quantity,
            }));
            try {
                await axios.post('/api/v1/cart/sync', { items: payload });
            } catch (err) {
                console.warn('Cart sync failed:', err?.response?.status);
            }
        }
        return;
    };

    const updateStats = () => {
        cartCount.value = cartItems.value.reduce((total, item) => total + item.quantity, 0);
        const newTotal = cartItems.value.reduce((total, item) => {
            return total + (parseFloat(item.product.price) * item.quantity);
        }, 0);

        const totalChanged = Math.abs(cartTotal.value - newTotal) > 0.01;
        cartTotal.value = newTotal;

        if (cartTotal.value > 0 && totalChanged) {
            loadShippingMethods();
        }
    };

    const removeItem = async (productID) => {
        const items = getLocalStorageCart();
        const filteredItems = items.filter(item => item.product.id !== productID);

        if (filteredItems.length === 0) {
            clearCart();
        }
        cartItems.value = filteredItems;
        notificationStore.success(t('cart.product_removed_from_cart'));
        saveLocalStorageCart(filteredItems);
        updateStats();
        syncCartToBackend();
    };

    const addToCart = async (product, quantity) => {
        const items = getLocalStorageCart();

        const existingItem = items.find(item => item.product.id === product.id);

        if (existingItem) {
            existingItem.quantity += quantity || 1;
        } else {
            items.push({
                product: product,
                quantity: quantity || 1,
            });
        }
        cartItems.value = items;
        saveLocalStorageCart(items);
        updateStats();
        syncCartToBackend();
    };

    const incrementQuantity = async (productID, quantity = 1) => {
        const items = getLocalStorageCart();
        const existingItem = items.find(item => item.product.id === productID);

        if (existingItem) {
            existingItem.quantity += quantity;
        } else {
            items.push({
                product: product,
                quantity: quantity,
            });
        }
        cartItems.value = items;
        saveLocalStorageCart(items);
        updateStats();
        syncCartToBackend();
    };

    const decrementQuantity = async (productID, quantity = 1) => {
        const items = getLocalStorageCart();
        const item = items.find(item => item.product.id === productID);

        if (item && item.quantity > quantity) {
            item.quantity -= quantity;
        } else if (item && item.quantity <= quantity) {
            items.splice(items.indexOf(item), 1);
            notificationStore.success(t('cart.product_removed_from_cart'));
        }
        cartItems.value = items;
        saveLocalStorageCart(items);
        updateStats();
        syncCartToBackend();
    };

    const clearCart = async () => {
        localStorage.removeItem('cart');
        cartItems.value = [];
        cartTotal.value = 0;
        cartCount.value = 0;
        syncCartToBackend();
    };

    const loadShippingMethods = async () => {
        if (cartTotal.value <= 0) {
            shippingMethods.value = [];
            selectedShippingMethod.value = null;
            return;
        }

        isLoadingShippingMethods.value = true;

        try {
            const response = await axios.get('/api/v1/shipping-methods', {
                params: {
                    cart_total: cartTotal.value
                },
                headers: {
                    'Content-Type': 'application/json'
                }
            });

            if (response.data.shipping_methods) {
                shippingMethods.value = response.data.shipping_methods;

                if (!selectedShippingMethod.value && shippingMethods.value.length > 0) {
                    selectedShippingMethod.value = shippingMethods.value[0];
                } else if (selectedShippingMethod.value) {
                    const updatedMethod = shippingMethods.value.find(
                        m => m.id === selectedShippingMethod.value.id
                    );
                    if (updatedMethod) {
                        selectedShippingMethod.value = updatedMethod;
                    }
                }
            }
        } catch (error) {
            console.error('Error loading shipping methods:', error);
        } finally {
            isLoadingShippingMethods.value = false;
        }
    };

    const selectShippingMethod = (method) => {
        selectedShippingMethod.value = method;
    };

    const createCheckoutSession = async () => {
        if (!authStore.isAuthenticated) {
            notificationStore.error(t('cart.login_required'), t('cart.authentication_required'));
            return { success: false, message: t('cart.login_required') };
        }

        if (cartItems.value.length === 0) {
            notificationStore.error(t('cart.empty_cart'), t('cart.cart_error'));
            return { success: false, message: t('cart.empty_cart') };
        }

        if (!selectedShippingMethod.value) {
            notificationStore.error(t('cart.shipping_method_required'), t('cart.shipping_error'));
            return { success: false, message: t('cart.shipping_method_required') };
        }

        isLoadingCheckout.value = true;

        try {
            const successUrl = 'cart.getCart';
            const cancelUrl = 'cart.getCart';
            const items = cartItems.value.map(item => ({
                product_id: item.product.id,
                quantity: item.quantity,
                successUrl: successUrl,
                cancelUrl: cancelUrl,
                locale: currentLocale,
            }));

            const response = await axios.post('/api/v1/create-checkout-session', {
                items: items,
                shipping_method_id: selectedShippingMethod.value.id
            }, {
                headers: {
                    'Content-Type': 'application/json'
                }
            });

            if (response.data.url) {
                window.location.href = response.data.url;
                return { success: true, url: response.data.url };
            } else {
                notificationStore.error(t('cart.checkout_error'), t('cart.payment_error'));
                return { success: false, message: t('cart.checkout_error') };
            }

        } catch (error) {
            console.error('Error creating checkout session:', error);
            const errorMessage = error.response?.data?.error || t('cart.checkout_error');
            notificationStore.error(errorMessage, t('cart.payment_error'));
            return { success: false, message: errorMessage };
        } finally {
            isLoadingCheckout.value = false;
        }
    };

    const loadCart = async () => {
        isLoading.value = true;

        try {
            await new Promise(resolve => setTimeout(resolve, 500));

            if (authStore.isAuthenticated) {
                try {
                    const response = await axios.get('/api/v1/cart', {
                        headers: { 'Accept': 'application/json' }
                    });
                    const items = response.data?.items ?? [];
                    cartItems.value = items;
                    saveLocalStorageCart(items);
                    updateStats();
                } catch (err) {
                    console.warn('Could not load cart from API:', err?.response?.status);
                }finally {
                    isLoading.value = false;
                }
            }

            const items = getLocalStorageCart();
            cartItems.value = items;

            if (items.length > 0 && items[0].product?.price) {
                updateStats();
            } else {
                cartTotal.value = 0;
            }
            updateStats();
            syncCartToBackend();
        } finally {
            isLoading.value = false;
        }
    };

    return {
        // Estado
        cartItems,
        cartTotal,
        cartCount,
        isLoading,
        isLoadingCheckout,
        shippingMethods,
        selectedShippingMethod,
        isLoadingShippingMethods,
        // Getters
        getCartItems,
        getCartTotal,
        getCartCount,
        getIsLoading,
        getIsLoadingCheckout,
        getShippingMethods,
        getSelectedShippingMethod,
        getIsLoadingShippingMethods,
        getTotalWithShipping,
        // Métodos
        loadCart,
        incrementQuantity,
        decrementQuantity,
        removeItem,
        addToCart,
        clearCart,
        loadShippingMethods,
        selectShippingMethod,
        createCheckoutSession,
        syncCartToBackend,
    };
});
