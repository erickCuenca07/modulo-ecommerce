<template>
    <div class="skeleton-loader">
        <div v-if="variant === 'product-card'" class="product-card-skeleton">
            <div class="skeleton skeleton-image w-full h-48 rounded-lg mb-4"></div>
            <div class="skeleton skeleton-text w-3/4 mb-2"></div>
            <div class="skeleton skeleton-text w-1/2 mb-2"></div>
            <div class="skeleton skeleton-text w-1/3 mb-4"></div>
            <div class="flex justify-between items-center">
                <div class="skeleton skeleton-text w-16 h-6"></div>
                <div class="skeleton skeleton-circle w-8 h-8"></div>
            </div>
        </div>

        <div v-else-if="variant === 'product-detail'" class="product-detail-skeleton">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="skeleton skeleton-image w-full h-96 rounded-lg"></div>

                <div class="space-y-4">
                    <div class="skeleton skeleton-text w-3/4 h-8"></div>
                    <div class="skeleton skeleton-text w-1/2 h-6"></div>
                    <div class="skeleton skeleton-text w-full h-4"></div>
                    <div class="skeleton skeleton-text w-2/3 h-4"></div>
                    <div class="skeleton skeleton-text w-1/3 h-12 rounded-lg"></div>
                    <div class="flex space-x-2">
                        <div class="skeleton skeleton-circle w-10 h-10"></div>
                        <div class="skeleton skeleton-circle w-10 h-10"></div>
                        <div class="skeleton skeleton-circle w-10 h-10"></div>
                    </div>
                </div>
            </div>
        </div>

        <div v-else-if="variant === 'review'" class="review-skeleton">
            <div class="flex items-start space-x-3">
                <div class="skeleton skeleton-circle w-10 h-10 flex-shrink-0"></div>
                <div class="flex-1 space-y-2">
                    <div class="flex items-center space-x-2">
                        <div class="skeleton skeleton-text w-24 h-4"></div>
                        <div class="skeleton skeleton-text w-16 h-4"></div>
                    </div>
                    <div class="flex space-x-1">
                        <div class="skeleton skeleton-circle w-4 h-4"></div>
                        <div class="skeleton skeleton-circle w-4 h-4"></div>
                        <div class="skeleton skeleton-circle w-4 h-4"></div>
                        <div class="skeleton skeleton-circle w-4 h-4"></div>
                        <div class="skeleton skeleton-circle w-4 h-4"></div>
                    </div>
                    <div class="skeleton skeleton-text w-full h-4"></div>
                    <div class="skeleton skeleton-text w-3/4 h-4"></div>
                </div>
            </div>
        </div>

        <div v-else-if="variant === 'wishlist'" class="wishlist-skeleton">
            <div class="flex items-center space-x-4">
                <div class="skeleton skeleton-image w-16 h-16 rounded-lg flex-shrink-0"></div>
                <div class="flex-1 space-y-2">
                    <div class="skeleton skeleton-text w-3/4 h-4"></div>
                    <div class="skeleton skeleton-text w-1/2 h-4"></div>
                </div>
                <div class="skeleton skeleton-circle w-6 h-6 flex-shrink-0"></div>
            </div>
        </div>

        <div v-else-if="variant === 'navbar'" class="navbar-skeleton">
            <div class="flex items-center justify-between">
                <div class="skeleton skeleton-text w-32 h-8"></div>
                <div class="flex items-center space-x-4">
                    <div class="skeleton skeleton-text w-20 h-6"></div>
                    <div class="skeleton skeleton-circle w-8 h-8"></div>
                    <div class="skeleton skeleton-circle w-8 h-8"></div>
                </div>
            </div>
        </div>

        <div v-else-if="variant === 'form'" class="form-skeleton">
            <div class="space-y-4">
                <div class="space-y-2">
                    <div class="skeleton skeleton-text w-20 h-4"></div>
                    <div class="skeleton skeleton-text w-full h-10 rounded-lg"></div>
                </div>
                <div class="space-y-2">
                    <div class="skeleton skeleton-text w-24 h-4"></div>
                    <div class="skeleton skeleton-text w-full h-10 rounded-lg"></div>
                </div>
                <div class="space-y-2">
                    <div class="skeleton skeleton-text w-16 h-4"></div>
                    <div class="skeleton skeleton-text w-full h-20 rounded-lg"></div>
                </div>
                <div class="skeleton skeleton-text w-24 h-10 rounded-lg"></div>
            </div>
        </div>

        <div v-else-if="variant === 'category'" class="category-skeleton">
            <div class="flex items-center justify-between p-3">
                <div class="skeleton skeleton-text w-32 h-5"></div>
                <div class="skeleton skeleton-circle w-4 h-4"></div>
            </div>
        </div>

        <div v-else class="generic-skeleton">
            <div v-for="i in lines" :key="i" :class="[
                'skeleton skeleton-text',
                i === lines ? 'w-3/4' : 'w-full'
            ]"></div>
        </div>
    </div>
</template>

<script setup>
import { computed } from 'vue'

const props = defineProps({
    variant: {
        type: String,
        default: 'generic',
        validator: (value) => [
            'product-card',
            'product-detail',
            'review',
            'wishlist',
            'navbar',
            'form',
            'category',
            'generic'
        ].includes(value)
    },
    lines: {
        type: Number,
        default: 3
    },
    class: {
        type: String,
        default: ''
    }
})

const skeletonClasses = computed(() => {
    return `skeleton-loader ${props.class}`
})
</script>

<style scoped>
.skeleton-loader {
    width: 100%;
}

.product-card-skeleton {
    padding: 1rem;
    border-radius: 0.5rem;
    background-color: transparent;
}

.product-detail-skeleton {
    padding: 1rem;
}

.review-skeleton {
    padding: 1rem;
    border-bottom: 1px solid var(--color-bg-light-border);
}

.dark .review-skeleton {
    border-bottom-color: var(--color-bg-dark-border);
}

.wishlist-skeleton {
    padding: 1rem;
    border-bottom: 1px solid var(--color-bg-light-border);
}

.dark .wishlist-skeleton {
    border-bottom-color: var(--color-bg-dark-border);
}

.navbar-skeleton {
    padding: 1rem;
}

.form-skeleton {
    padding: 1rem;
}

.generic-skeleton {
    padding: 1rem;
}

.skeleton-image {
    background: linear-gradient(90deg,
            var(--color-skeleton-base) 25%,
            var(--color-skeleton-highlight) 50%,
            var(--color-skeleton-base) 75%);
    background-size: 200% 100%;
    animation: skeleton-loading 1.5s infinite;
}
</style>
