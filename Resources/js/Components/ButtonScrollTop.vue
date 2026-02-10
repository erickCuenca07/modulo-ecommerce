<template>
    <button v-if="showScrollTop" @click="scrollToTop"
        class="btn-secondary fixed bottom-8 right-8 z-50 p-3 rounded-full shadow-lg transition flex items-center">
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24"
            stroke="currentColor" stroke-width="2">
            <path d="M12 19V5" />
            <path d="M5 12l7-7 7 7" />
        </svg>
    </button>
</template>

<script setup>
import { ref } from 'vue';
import { onMounted, onUnmounted } from 'vue';

const showScrollTop = ref(false);

const scrollToTop = () => {
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

onMounted(() => {
    window.addEventListener('scroll', () => {
        showScrollTop.value = window.scrollY > 600;
    });
});

onUnmounted(() => {
    window.removeEventListener('scroll', () => {
        showScrollTop.value = window.scrollY > 600;
    });
});
</script>

<style lang="scss" scoped></style>
