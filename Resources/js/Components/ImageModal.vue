<template>
    <div v-if="show" class="fixed inset-0 z-50 dark overlay flex items-center justify-center" @click="closeModal">
        <div class="relative max-w-5xl max-h-full p-4" @click.stop>

            <img :src="getImage(currentImage)" :alt="alt" :class="[
                'max-w-full max-h-[80vh] object-contain rounded-lg shadow-2xl transition-transform duration-300',
                isZoomed ? (isDragging ? 'cursor-grabbing' : 'cursor-grab') : 'cursor-zoom-in'
            ]" ref="modalImageRef" @dblclick="toggleZoom" @mousedown="startDrag" @mousemove="onDrag" @mouseup="stopDrag"
                @mouseleave="stopDrag" @touchstart="startDrag" @touchmove="onDrag" @touchend="stopDrag" />

            <button @click="closeModal"
                class="absolute top-6 right-6 text-black bg-white bg-opacity-50 rounded-full p-2 hover:bg-opacity-70 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12">
                    </path>
                </svg>
            </button>

            <button v-if="currentIndex > 0" @click="previousImage"
                class="absolute left-6 top-1/2 transform -translate-y-1/2 rounded-full p-3 transition-colors">
                <svg class="w-6 h-6 text-black bg-black bg-opacity-50 rounded-full" fill="none" stroke="currentColor"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
            </button>

            <button v-if="currentIndex < images.length - 1" @click="nextImage"
                class="absolute right-6 top-1/2 transform -translate-y-1/2 rounded-full p-3 transition-colors">
                <svg class="w-6 h-6 text-black bg-black bg-opacity-50 rounded-full" fill="none" stroke="currentColor"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
            </button>

            <div
                class="absolute bottom-6 left-1/2 transform -translate-x-1/2 text-white bg-black bg-opacity-50 rounded-full px-4 py-2">
                {{ currentIndex + 1 }} / {{ images.length }}
            </div>

        </div>
    </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue';

const props = defineProps({
    show: {
        type: Boolean,
        default: false
    },
    images: {
        type: Array,
        default: () => []
    },
    currentIndex: {
        type: Number,
        default: 0
    },
    alt: {
        type: String,
        default: 'Imagen'
    }
});

const emit = defineEmits(['close', 'update:currentIndex']);

const modalImageRef = ref(null);
const zoomLevel = ref(1);
const maxZoom = 2.5;
const minZoom = 0.5;
const isZoomed = ref(false);
const isDragging = ref(false);
const startX = ref(0);
const startY = ref(0);
const translateX = ref(0);
const translateY = ref(0);
const lastTranslateX = ref(0);
const lastTranslateY = ref(0);

const currentImage = computed(() => props.images[props.currentIndex]?.url ?? '');

function getImage(image) {
    if (!image) return '/img/default.webp';
    if (image.startsWith('http')) return image;
    if (image.startsWith('/storage')) return image;
    return '/storage/' + image.replace(/^\//, '');
}

function closeModal() {
    emit('close');
    resetZoom();
}

function previousImage() {
    if (props.currentIndex > 0) {
        emit('update:currentIndex', props.currentIndex - 1);
        resetZoom();
        resetPan();
    }
}

function nextImage() {
    if (props.currentIndex < props.images.length - 1) {
        emit('update:currentIndex', props.currentIndex + 1);
        resetZoom();
        resetPan();
    }
}

function toggleZoom() {
    if (isZoomed.value) {
        zoomLevel.value = 1;
        isZoomed.value = false;
        resetPan();
    } else {
        zoomLevel.value = maxZoom;
        isZoomed.value = true;
        resetPan();
    }
    applyZoom();
}

function startDrag(event) {
    if (!isZoomed.value) return;

    event.preventDefault();
    isDragging.value = true;

    if (event.type === 'mousedown') {
        startX.value = event.clientX;
        startY.value = event.clientY;
    } else if (event.type === 'touchstart') {
        startX.value = event.touches[0].clientX;
        startY.value = event.touches[0].clientY;
    }

    lastTranslateX.value = translateX.value;
    lastTranslateY.value = translateY.value;
}

function onDrag(event) {
    if (!isDragging.value || !isZoomed.value) return;

    event.preventDefault();

    let currentX, currentY;
    if (event.type === 'mousemove') {
        currentX = event.clientX;
        currentY = event.clientY;
    } else if (event.type === 'touchmove') {
        currentX = event.touches[0].clientX;
        currentY = event.touches[0].clientY;
    } else {
        return;
    }

    const deltaX = currentX - startX.value;
    const deltaY = currentY - startY.value;

    translateX.value = lastTranslateX.value + deltaX;
    translateY.value = lastTranslateY.value + deltaY;

    applyZoom();
}

function stopDrag() {
    isDragging.value = false;
}

function resetPan() {
    translateX.value = 0;
    translateY.value = 0;
    lastTranslateX.value = 0;
    lastTranslateY.value = 0;
}

function resetZoom() {
    zoomLevel.value = 1;
    isZoomed.value = false;
    resetPan();
    applyZoom();
}

function applyZoom() {
    const el = modalImageRef.value;
    if (el) {
        const transform = `scale(${zoomLevel.value}) translate(${translateX.value}px, ${translateY.value}px)`;
        el.style.transform = transform;
        isZoomed.value = zoomLevel.value > 1;
    }
}

function handleKeydown(e) {
    if (e.key === 'Escape' && props.show) {
        closeModal();
    }
}

onMounted(() => {
    document.addEventListener('keydown', handleKeydown);
});

onUnmounted(() => {
    document.removeEventListener('keydown', handleKeydown);
});
</script>

<style scoped></style>
