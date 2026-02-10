<template>
    <Motion :animate="{ scale: isBumping ? 1.15 : 1 }" :transition="{ type: 'spring', stiffness: 300 }"
        class="w-full mt-3 py-2 rounded-lg text-md btn-cart">
        <button class="btn-cart w-full" :disabled="disabled || isAdded" @click="onAddToCartClick">
            <span v-if="isAdded" class="flex items-center justify-center gap-1 font-semibold btn-cart">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                </svg>
                {{ t('product.added') }}
            </span>
            <span v-else>
                {{ t('product.add_to_cart') }}
            </span>
        </button>
    </Motion>
</template>

<script setup>
import { ref, nextTick } from 'vue';
import { Motion, animate } from 'motion-v';
import { useI18n } from 'vue-i18n';
import { useCartStore } from '@Ecommerce/Stores/cart';

const props = defineProps({
    product: { type: Object, required: true },
    imgRef: { type: [Object, Function], default: null },
    disabled: { type: Boolean, default: false },
    quantity: { type: Number }
});

const { t } = useI18n();
const cart = useCartStore();

const isBumping = ref(false);
const isAdded = ref(false);

async function flyToCart() {
    await nextTick();
    const img = props.imgRef?.$el ?? props.imgRef?.value ?? props.imgRef;
    const cartIcon = document.getElementById('cart-icon');
    if (!img || !cartIcon) return;

    const imgRect = img.getBoundingClientRect();
    const cartRect = cartIcon.getBoundingClientRect();

    const flyingImg = img.cloneNode(true);
    flyingImg.style.position = 'fixed';
    flyingImg.style.left = imgRect.left + 'px';
    flyingImg.style.top = imgRect.top + 'px';
    flyingImg.style.width = imgRect.width + 'px';
    flyingImg.style.height = imgRect.height + 'px';
    flyingImg.style.zIndex = '9999';
    flyingImg.style.pointerEvents = 'none';
    document.body.appendChild(flyingImg);

    const deltaX = cartRect.left + cartRect.width / 2 - (imgRect.left + imgRect.width / 2);
    const deltaY = cartRect.top + cartRect.height / 2 - (imgRect.top + imgRect.height / 2);

    await animate(
        flyingImg,
        {
            transform: [
                'translate(0px, 0px) scale(1)',
                `translate(${deltaX}px, ${deltaY}px) scale(0.2)`
            ],
            opacity: [0.5, 0.5, 0.5]
        },
        { duration: 0.6, easing: 'ease-in-out' }
    ).finished;

    await animate(
        flyingImg,
        {
            transform: [
                `translate(${deltaX}px, ${deltaY}px) scale(0.2)`,
                `translate(${deltaX}px, ${deltaY - 10}px) scale(0.25)`,
                `translate(${deltaX}px, ${deltaY}px) scale(0.2)`
            ],
            opacity: [0.2, 0.8, 0]
        },
        { duration: 0.3, easing: 'ease-out' }
    ).finished;

    flyingImg.remove();
    window.dispatchEvent(new CustomEvent('cart-bump'));
}

function onAddToCartClick() {
    cart.addToCart(props.product, props.quantity ?? 1);
    isBumping.value = true;
    isAdded.value = true;
    setTimeout(() => {
        isBumping.value = false;
        isAdded.value = false;
    }, 1500);
    flyToCart();
    window.dispatchEvent(new CustomEvent('cart-bump'));
}
</script>

<style scoped></style>
