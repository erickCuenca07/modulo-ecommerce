<template>
    <div class="fixed inset-0 z-50 flex items-center justify-center loading pointer-events-none">
        <div class="flex space-x-2">
            <span v-for="i in 3" :key="i" class="dot" :style="{ animationDelay: (i - 1) * 0.2 + 's' }"></span>
        </div>
    </div>
</template>

<script>
export default { name: 'LoadingSpinner' }
</script>

<style scoped>
.dot {
    width: 14px;
    height: 14px;
    border-radius: 50%;
    background: #2563eb;
    display: inline-block;
    animation: wave 1s infinite ease-in-out;
}

@keyframes wave {

    0%,
    60%,
    100% {
        transform: translateY(0);
        opacity: 1;
    }

    30% {
        transform: translateY(-16px);
        opacity: 0.7;
    }
}
</style>
