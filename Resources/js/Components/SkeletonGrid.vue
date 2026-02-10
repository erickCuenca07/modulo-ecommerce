<template>
    <div class="skeleton-grid">
        <div :class="[
            'skeleton-grid-container',
            `grid-cols-${columns}`,
            `md:grid-cols-${mdColumns}`,
            `lg:grid-cols-${lgColumns}`,
            `xl:grid-cols-${xlColumns}`
        ]">
            <SkeletonLoader v-for="i in count" :key="i" :variant="variant" :class="itemClass" />
        </div>
    </div>
</template>

<script setup>
import SkeletonLoader from './SkeletonLoader.vue'

const props = defineProps({
    variant: {
        type: String,
        default: 'product-card',
        validator: (value) => [
            'product-card',
            'product-detail',
            'review',
            'wishlist',
            'navbar',
            'form',
            'generic'
        ].includes(value)
    },
    count: {
        type: Number,
        default: 6
    },
    columns: {
        type: Number,
        default: 1
    },
    mdColumns: {
        type: Number,
        default: 2
    },
    lgColumns: {
        type: Number,
        default: 3
    },
    xlColumns: {
        type: Number,
        default: 4
    },
    itemClass: {
        type: String,
        default: ''
    }
})
</script>

<style scoped>
.skeleton-grid {
    width: 100%;
}

.skeleton-grid-container {
    display: grid;
    gap: 1.5rem;
}

.skeleton-grid-container:has(.product-card-skeleton) {
    gap: 1rem;
}

.skeleton-grid-container:has(.review-skeleton) {
    gap: 0;
}

.skeleton-grid-container:has(.wishlist-skeleton) {
    gap: 0;
}
</style>
