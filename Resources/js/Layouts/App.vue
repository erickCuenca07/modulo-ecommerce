<template>
    <div class="min-h-screen flex flex-col">
        <Navbar />
        <main>
            <LoadingSpinner v-if="isLoading && !isInfiniteScroll" />
            <ButtonScrollTop />
            <slot />
        </main>
        <Footer />
        <Confetti />
    </div>
</template>

<script setup>
import Navbar from '@Ecommerce/Components/Navbar.vue'
import Footer from '@Ecommerce/Components/Footer.vue'
import Confetti from '@Ecommerce/Components/Confetti.vue'
import { ref, onMounted } from 'vue'
import { router } from '@inertiajs/vue3'
import LoadingSpinner from '@Ecommerce/Components/LoadingSpinner.vue'
import ButtonScrollTop from '@Ecommerce/Components/ButtonScrollTop.vue'
const isLoading = ref(false)
const isInfiniteScroll = ref(false)

onMounted(() => {
    router.on('start', (event) => {
        const isScrollRequest = event.detail.visit.only && event.detail.visit.only.includes('products')
        isInfiniteScroll.value = isScrollRequest

        if (!isScrollRequest) {
            isLoading.value = true
        }
    })
    router.on('finish', () => {
        isLoading.value = false
        isInfiniteScroll.value = false
    })
})
</script>
