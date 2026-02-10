<template>
    <div class="flex items-center space-x-2">
        <div class="flex items-center">
            <template v-for="i in 5" :key="i">
                <svg :class="starClass" fill="currentColor" viewBox="0 0 20 20"
                    :style="{ color: i <= Math.round(average) ? '#fbbf24' : '#fde68a' }">
                    <path
                        d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.967a1 1 0 00.95.69h4.178c.969 0 1.371 1.24.588 1.81l-3.385 2.46a1 1 0 00-.364 1.118l1.287 3.966c.3.922-.755 1.688-1.54 1.118l-3.385-2.46a1 1 0 00-1.175 0l-3.385 2.46c-.784.57-1.838-.196-1.54-1.118l1.287-3.966a1 1 0 00-.364-1.118l-3.385-2.46c-.783-.57-.38-1.81.588-1.81h4.178a1 1 0 00.95-.69l1.286-3.967z" />
                </svg>
            </template>
        </div>
        <span v-if="count > 0" class="text-gray-600 text-xs">
            {{ average.toFixed(1) }} {{ $t('product.review.of_5') }} · {{ count }} {{ $t('product.review.count', count)
            }}
        </span>
        <span v-else class="text-gray-400 text-xs">
            {{ $t('product.review.no_reviews') }}
        </span>
    </div>
</template>

<script setup>
import { computed } from 'vue'
import { useI18n } from 'vue-i18n'

const { t } = useI18n()
const props = defineProps({
    average: { type: Number, default: 0 },
    count: { type: Number, default: 0 },
    size: { type: String, default: 'md' }
})
const starClass = computed(() => {
    switch (props.size) {
        case 'sm': return 'w-3 h-3'
        case 'lg': return 'w-7 h-7'
        default: return 'w-5 h-5'
    }
})
</script>
