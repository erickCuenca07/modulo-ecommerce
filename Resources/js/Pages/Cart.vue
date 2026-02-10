<template>
    <app>

        <div v-if="showConfirmClearCart" class="fixed inset-0 z-50 flex items-center justify-center overlay p-4">
            <div class="rounded-lg shadow-lg p-6 sm:p-8 max-w-sm w-full text-center dark overlay">
                <h2 class="text-lg sm:text-xl font-bold mb-4">{{ t('cart.clear_cart_title') }}</h2>
                <p class="mb-6 text-sm sm:text-base">{{ t('cart.clear_cart_message') }}</p>
                <div class="flex flex-col sm:flex-row justify-center gap-3 sm:gap-4">
                    <button @click="showConfirmClearCart = false" class="px-4 py-2 rounded order-2 sm:order-1">{{
                        t('common.cancel')
                        }}</button>
                    <button @click="confirmClearCart" class="px-4 py-2 rounded order-1 sm:order-2">{{ t('cart.clear')
                        }}</button>
                </div>
            </div>
        </div>

        <PaymentCancel
            :isOpenCancelModal="showPaymentCancelModal"
            @close="closePaymentCancelModal"
        />

        <PaymentSuccess
            :isOpenSuccessModal="showPaymentSuccessModal"
            :order="order"
            @close="closePaymentSuccessModal"
        />

        <div class="max-w-5xl mx-auto mt-4 sm:mt-6 lg:mt-10 p-3 sm:p-4">
            <h1 class="text-2xl sm:text-3xl font-bold mb-6 sm:mb-8 text-center">🛒 {{ t('cart.title') }}</h1>

            <div v-if="cart.getIsLoading" class="my-10">
                <SkeletonGrid variant="product-card" :count="3" :columns="1" :md-columns="2" :lg-columns="3" />
            </div>

            <div v-else-if="!cart.getIsLoading && cart.getCartItems.length === 0"
                class="text-center py-8 sm:py-12 px-4">
                <div class="text-4xl sm:text-6xl mb-4">🛍️</div>
                <h2 class="text-lg sm:text-xl font-semibold mb-2">{{ t('cart.empty_title') }}</h2>
                <p class="text-gray-600 mb-6 text-sm sm:text-base">{{ t('cart.empty_message') }}</p>

                <Motion :animate="{ scale: isBumping ? 1.15 : 1 }" :transition="{ type: 'spring', stiffness: 300 }"
                    class="inline-block btn-cart px-3 py-2 rounded-lg">
                    <button class="inline-block btn-cart px-3 py-2 rounded-lg" @click="goToHome">
                        {{ t('cart.continue_shopping') }}
                    </button>
                </Motion>
            </div>
            <div v-else class="space-y-4 sm:space-y-6">
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 sm:gap-6">

                    <div class="lg:col-span-2">
                        <div class="bg-white rounded-lg shadow-md overflow-hidden">
                            <div class="p-4 sm:p-6 border-b border-gray-200 flex items-center justify-between">
                                <h2 class="text-lg sm:text-xl font-semibold">{{ t('cart.items_in_cart') }}</h2>
                                <button @click="clearCart" class="hover:opacity-70 transition-opacity">
                                    <span ref="trashIconGlobal" class="inline-block">
                                        <svg width="32" height="32" viewBox="0 0 32 32" fill="none"
                                            xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 sm:w-8 sm:h-8">
                                            <g ref="trashLidGlobal" style="transform-origin: 16px 7px;">
                                                <rect x="8" y="4" width="16" height="6" rx="2" fill="#888" />
                                            </g>
                                            <rect x="8" y="10" width="16" height="16" rx="3" fill="#bbb" />
                                            <rect x="12" y="14" width="2" height="8" rx="1" fill="#999" />
                                            <rect x="18" y="14" width="2" height="8" rx="1" fill="#999" />
                                        </svg>
                                    </span>
                                </button>
                            </div>

                            <div>
                                <div v-for="item in cart.getCartItems.filter(i => !removingItems.includes(i.product.id))"
                                    :key="item.id" class="p-4 sm:p-6 border-b border-gray-100 last:border-b-0">

                                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

                                        <div class="flex items-center gap-4 flex-1 min-w-0">
                                            <img :src="item.product.image" :alt="item.product.name" :id="`cart-img-${item.product.id}`"
                                                class="w-16 h-16 sm:w-24 sm:h-24 object-cover rounded-lg flex-shrink-0">
                                            <div class="truncate">
                                                <h3 class="text-sm sm:text-base font-semibold cursor-pointer hover:text-blue-600 truncate"
                                                    @click="navigateToItem(item.product)">
                                                    {{ getTranslatedName(item.product) }}
                                                </h3>
                                                <p class="text-gray-600 text-xs sm:text-sm">
                                                    {{ item.product.price }} {{ t('cart.currency_symbol') }}
                                                </p>
                                            </div>
                                        </div>

                                        <div class="flex items-center justify-between sm:justify-end w-full sm:w-auto flex-wrap gap-3 sm:gap-6 mt-2 sm:mt-0">

                                            <div class="border border-gray-300 rounded-lg flex items-center">
                                                <button @click="decrementQuantity(item.product.id)"
                                                    class="px-3 py-2 text-gray-600 hover:bg-gray-100 transition-colors rounded-l-lg"
                                                    :class="{ 'opacity-50 cursor-not-allowed': item.quantity <= 1 }">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2" d="M20 12H4" />
                                                    </svg>
                                                </button>

                                                <span class="px-4 font-semibold text-sm sm:text-base">
                                                    <Motion :key="item.quantity" :initial="{ y: 10, opacity: 0 }"
                                                        :animate="{ y: 0, opacity: 1 }" :transition="{ duration: 0.2 }"
                                                        class="inline-block">
                                                        {{ item.quantity }}
                                                    </Motion>
                                                </span>

                                                <button @click="incrementQuantity(item.product.id)"
                                                    class="px-3 py-2 text-gray-600 hover:bg-gray-100 transition-colors rounded-r-lg"
                                                    :class="{ 'opacity-50 cursor-not-allowed': item.quantity >= 99 }">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2" d="M12 4v16m8-8H4" />
                                                    </svg>
                                                </button>
                                            </div>

                                            <div class="text-right">
                                                <p class="font-bold text-base sm:text-lg">
                                                    {{ (item.quantity * item.product.price).toFixed(2) }} {{
                                                    t('cart.currency_symbol') }}
                                                </p>
                                                <p class="text-xs sm:text-sm text-gray-500">
                                                    {{ item.quantity }} × {{ item.product.price }} {{
                                                    t('cart.currency_symbol') }}
                                                </p>
                                            </div>

                                            <button @click="removeItem(item.product.id)"
                                                class="text-red-500 hover:text-red-600 p-2 sm:p-3 flex-shrink-0"
                                                :title="t('cart.remove_product')">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                                    </path>
                                                </svg>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="lg:col-span-1">
                        <div class="bg-white rounded-lg shadow-md overflow-hidden lg:sticky lg:top-4">
                            <div class="p-4 sm:p-4 border-b border-gray-200">
                                <h3 class="text-base sm:text-lg font-semibold">{{ t('cart.order_summary') }}</h3>
                                <span class="text-gray-600 text-sm">{{ cart.getCartCount }} {{ t('cart.product',
                                    cart.getCartCount) }}</span>
                            </div>

                            <div class="p-4 sm:p-4 space-y-4">
                                <div class="flex items-center justify-between text-sm">
                                    <span class="text-gray-600">{{ t('cart.subtotal') }}</span>
                                    <span class="font-medium">{{ cart.getCartTotal.toFixed(2) }} {{
                                        t('cart.currency_symbol') }}</span>
                                </div>

                                <div v-if="authStore.isAuthenticated" class="space-y-3">
                                    <label class="block text-sm font-medium text-gray-700">
                                        {{ t('cart.shipping_method') }}
                                    </label>

                                    <div v-if="cart.getIsLoadingShippingMethods" class="text-sm text-gray-500">
                                        {{ t('cart.loading_shipping_methods') }}
                                    </div>

                                    <div v-else-if="cart.getShippingMethods.length > 0" class="space-y-2">
                                        <div
                                            v-for="method in cart.getShippingMethods"
                                            :key="method.id"
                                            @click="cart.selectShippingMethod(method)"
                                            :class="[
                                                'border-2 rounded-lg p-3 cursor-pointer transition-all',
                                                cart.getSelectedShippingMethod?.id === method.id
                                                    ? 'border-blue-500 bg-blue-50'
                                                    : 'border-gray-200 hover:border-gray-300'
                                            ]"
                                        >
                                            <div class="flex items-center justify-between">
                                                <div class="flex-1">
                                                    <div class="font-medium text-sm">{{ method.name }}</div>
                                                    <div class="text-xs text-gray-500 mt-1">
                                                        {{ t('cart.estimated_delivery') }}: {{ method.estimated_delivery_days }} {{ t('cart.days') }}
                                                    </div>
                                                    <div v-if="method.free_shipping_threshold && !method.is_free" class="text-xs text-gray-500 mt-1">
                                                        {{ t('cart.free_shipping_from') }} {{ method.free_shipping_threshold.toFixed(2) }} {{ t('cart.currency_symbol') }}
                                                    </div>
                                                </div>
                                                <div class="ml-3 text-right">
                                                    <span v-if="method.is_free" class="font-bold text-green-600 text-sm">
                                                        {{ t('cart.free') }}
                                                    </span>
                                                    <span v-else class="font-medium text-sm">
                                                        {{ method.calculated_price.toFixed(2) }} {{ t('cart.currency_symbol') }}
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div v-else class="text-sm text-gray-500">
                                        {{ t('cart.no_shipping_methods') }}
                                    </div>
                                </div>


                                <div class="border-t border-gray-200 pt-4">
                                    <div class="flex items-center justify-between">
                                        <span class="text-base sm:text-lg font-semibold">{{ t('cart.total') }}</span>
                                        <span class="text-xl sm:text-2xl font-bold text-blue-600">
                                            {{ cart.getTotalWithShipping.toFixed(2) }} {{ t('cart.currency_symbol') }}
                                        </span>
                                    </div>
                                </div>

                                <button @click="handleCheckout"
                                    :disabled="cart.getIsLoadingCheckout || !cart.getSelectedShippingMethod || cart.getCartItems.length === 0"
                                    class="w-full btn-cart font-semibold py-3 sm:py-4 px-6 rounded-lg transition-colors shadow-sm hover:shadow-md disabled:opacity-50 disabled:cursor-not-allowed">
                                    <span v-if="cart.getIsLoadingCheckout" class="flex items-center justify-center">
                                        <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                        </svg>
                                        {{ t('cart.processing') }}
                                    </span>
                                    <span v-else>
                                        {{ t('cart.proceed_to_checkout') }}
                                    </span>
                                </button>

                                <button @click="showModalClearCart"
                                    class="w-full bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium py-2 sm:py-3 px-6 rounded-lg transition-colors">
                                    {{ t('cart.clear_cart') }}
                                </button>

                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </app>
</template>

<script setup>
import { ref, onMounted, nextTick } from 'vue';
import { useCartStore } from '@Ecommerce/Stores/cart';
import app from '@Ecommerce/Layouts/App.vue';
import { Motion } from 'motion-v';
import gsap from 'gsap';
import SkeletonGrid from '@Ecommerce/Components/SkeletonGrid.vue';
import PaymentCancel from '@Ecommerce/Pages/Payment/Cancel.vue';
import { useI18n } from 'vue-i18n';
import { router } from '@inertiajs/vue3';
import { useProductTranslations } from '@Ecommerce/Composables/useProductTranslations';
import { useAuthStore } from '@Ecommerce/Stores/auth';
import PaymentSuccess from '@Ecommerce/Pages/Payment/Success.vue';

const { t } = useI18n();
const cart = useCartStore();
const { getTranslatedName, navigateToItem } = useProductTranslations();
const authStore = useAuthStore();

const removingItems = ref([]);
const isBumping = ref(false);
const showConfirmClearCart = ref(false);
const showPaymentCancelModal = ref(false);
const showPaymentSuccessModal = ref(false);
const order = ref(null);
const trashIconGlobal = ref(null);

function goToHome() {
    isBumping.value = true;
    router.visit('/');
    setTimeout(() => { isBumping.value = false; }, 300);
}

async function removeItem(productId) {
    if (!removingItems.value.includes(productId)) {
        removingItems.value.push(productId);
    }

    const img = document.getElementById('cart-img-' + productId);
    const trashIconEl = Array.isArray(trashIconGlobal.value) ? trashIconGlobal.value[0] : trashIconGlobal.value;
    let trashLid = null;
    if (trashIconEl?.querySelector) {
        const svg = trashIconEl.querySelector('svg');
        trashLid = svg?.querySelector('g') ?? null;
    }

    if (!img || !trashIconEl || !trashLid) {
        await cart.removeItem(productId);
        removingItems.value = removingItems.value.filter(id => id !== productId);
        return;
    }

    const imgRect = img.getBoundingClientRect();
    const trashRect = trashIconEl.getBoundingClientRect();

    let imgWidth = imgRect.width;
    let imgHeight = imgRect.height;
    let imgX = imgRect.left;
    let imgY = imgRect.top;

    if (imgWidth === 0 || imgHeight === 0) {
        const computedStyle = window.getComputedStyle(img);
        imgWidth = parseFloat(computedStyle.width) || 80;
        imgHeight = parseFloat(computedStyle.height) || 80;
        const rect = img.getBoundingClientRect();
        imgX = rect.left;
        imgY = rect.top;
    }

    const flyingImg = img.cloneNode(true);
    flyingImg.style.position = 'fixed';
    flyingImg.style.left = imgX + 'px';
    flyingImg.style.top = imgY + 'px';
    flyingImg.style.width = imgWidth + 'px';
    flyingImg.style.height = imgHeight + 'px';
    flyingImg.style.zIndex = '99999';
    flyingImg.style.pointerEvents = 'none';
    flyingImg.style.borderRadius = '8px';
    flyingImg.style.boxShadow = '0 4px 12px rgba(0,0,0,0.15)';
    flyingImg.style.opacity = '1';
    flyingImg.style.display = 'block';
    document.body.appendChild(flyingImg);

    const deltaX = trashRect.left + trashRect.width / 2 - (imgX + imgWidth / 2);
    const deltaY = trashRect.top + trashRect.height / 2 - (imgY + imgHeight / 2);

    await gsap.to(flyingImg, {
        x: deltaX,
        y: deltaY,
        scale: 0.3,
        duration: 0.8,
        opacity: 0.7,
        ease: 'power2.inOut',
    });

    await gsap.to(trashLid, {
        rotate: -80,
        duration: 0.3,
        transformOrigin: '16px 7px',
        ease: 'power2.out'
    });

    await gsap.to(flyingImg, {
        opacity: 0,
        scale: 0.05,
        duration: 0.4,
        ease: 'power1.in',
    });

    await gsap.to(trashLid, {
        rotate: 0,
        duration: 0.3,
        transformOrigin: '16px 7px',
        ease: 'power2.out'
    });

    flyingImg.remove();
    await cart.removeItem(productId);
    removingItems.value = removingItems.value.filter(id => id !== productId);
}

function confirmClearCart() {
    showConfirmClearCart.value = false;
    cart.clearCart();
}

function showModalClearCart() {
    showConfirmClearCart.value = true;
}

function clearCart() {
    showModalClearCart();
}

function incrementQuantity(productId) {
    cart.incrementQuantity(productId);
}

function decrementQuantity(productId) {
    cart.decrementQuantity(productId);
}

async function handleCheckout() {
    try {
        const result = await cart.createCheckoutSession();
        if (result.success) {
            // checkout redirect or success handling
        } else {
            if (result.message === t('cart.login_required')) {
                window.dispatchEvent(new CustomEvent('open-auth-modal'));
            }
        }
    } catch {
        // unexpected error
    }
}

function closePaymentCancelModal() {
    showPaymentCancelModal.value = false;
}

function closePaymentSuccessModal() {
    showPaymentSuccessModal.value = false;
}

onMounted(() => {
    cart.loadCart();

    nextTick(() => {
        if (cart.getCartTotal > 0) {
            cart.loadShippingMethods();
        }
    });

    const urlParams = new URLSearchParams(window.location.search);

    if (urlParams.get('payment_cancelled') === 'true') {
        showPaymentCancelModal.value = true;
    }

    if (urlParams.get('payment_success') === 'true') {
        cart.clearCart();
        const orderId = urlParams.get('order_id');
        const total = parseFloat(urlParams.get('total') || '0');
        order.value = {
            id: orderId,
            status: 'pending',
            total,
            currency: 'eur',
        };
        showPaymentSuccessModal.value = true;
    }
});
</script>

<style scoped></style>
