<template>
    <div v-if="isActive" class="fixed inset-0 pointer-events-none z-50">
        <div v-for="(confetti, index) in confettis" :key="index" class="absolute w-2 h-2 rounded-full"
            :style="confetti.style" :class="confetti.color"></div>
    </div>
</template>

<script setup>
import { ref, onMounted, onUnmounted } from 'vue'

const isActive = ref(false)
const confettis = ref([])

const colors = [
    'bg-red-500',
    'bg-blue-500',
    'bg-green-500',
    'bg-yellow-500',
    'bg-purple-500',
    'bg-pink-500',
    'bg-indigo-500',
    'bg-orange-500'
]

const createConfetti = () => {
    const newConfettis = []

    for (let i = 0; i < 50; i++) {
        const x = Math.random() * window.innerWidth
        const y = -20
        const angle = Math.random() * 360
        const velocity = 2 + Math.random() * 3
        const rotation = Math.random() * 360
        const color = colors[Math.floor(Math.random() * colors.length)]

        newConfettis.push({
            x,
            y,
            angle,
            velocity,
            rotation,
            color,
            style: {
                left: `${x}px`,
                top: `${y}px`,
                transform: `rotate(${rotation}deg)`,
                transition: 'all 3s ease-out'
            }
        })
    }

    confettis.value = newConfettis
}

const animateConfetti = () => {
    confettis.value.forEach((confetti, index) => {
        setTimeout(() => {
            confetti.style.top = `${window.innerHeight + 100}px`
            confetti.style.transform = `rotate(${confetti.rotation + 720}deg)`
        }, index * 20)
    })

    // Limpiar después de la animación
    setTimeout(() => {
        isActive.value = false
        confettis.value = []
    }, 4000)
}

const triggerConfetti = () => {
    isActive.value = true
    createConfetti()

    // Iniciar animación en el siguiente frame
    requestAnimationFrame(() => {
        animateConfetti()
    })
}

// Escuchar evento de cambio de idioma
const handleLanguageChange = () => {
    triggerConfetti()
}

onMounted(() => {
    window.addEventListener('language-changed', handleLanguageChange)
})

onUnmounted(() => {
    window.removeEventListener('language-changed', handleLanguageChange)
})
</script>

<style scoped>
/* Estilos adicionales para el confeti */
</style>
