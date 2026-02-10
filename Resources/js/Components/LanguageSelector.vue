<template>
    <div class="relative">
        <button @click="isOpen = !isOpen"
            class="flex items-center gap-2 px-3 py-2 text-sm font-medium rounded-md transition-all duration-300 hover:bg-gray-100 hover:scale-105 active:scale-95"
            :class="{ 'bg-gray-100 text-gray-900 shadow-md': isOpen }">
            <Motion :key="currentLanguage.code" :initial="{ scale: 0.8, opacity: 0 }"
                :animate="{ scale: 1, opacity: 1 }" :transition="{ type: 'spring', stiffness: 300, damping: 20 }"
                class="text-lg">
                {{ currentLanguage.flag }}
            </Motion>
            <span class="hidden sm:inline">{{ currentLanguage.name }}</span>
            <span class="sm:hidden">{{ currentLanguage.code.toUpperCase() }}</span>

            <Motion :animate="{ rotate: isOpen ? 180 : 0 }"
                :transition="{ type: 'spring', stiffness: 300, damping: 20 }">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
            </Motion>
        </button>

        <Transition enter-active-class="transition ease-out duration-200"
            enter-from-class="transform opacity-0 scale-95 translate-y-2"
            enter-to-class="transform opacity-100 scale-100 translate-y-0"
            leave-active-class="transition ease-in duration-150"
            leave-from-class="transform opacity-100 scale-100 translate-y-0"
            leave-to-class="transform opacity-0 scale-95 translate-y-2">
            <div v-if="isOpen" class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 z-50">
                <button v-for="language in availableLanguages" :key="language.code"
                    @click="selectLanguage(language.code)"
                    class="w-full flex items-center gap-3 px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 transition-all duration-200 hover:scale-[1.02] active:scale-[0.98]"
                    :class="{ 'bg-blue-50 text-blue-700': language.code === currentLocale }">
                    <Motion :key="language.code" :initial="{ scale: 0.8, opacity: 0 }"
                        :animate="{ scale: 1, opacity: 1 }"
                        :transition="{ type: 'spring', stiffness: 300, damping: 20 }" class="text-lg">
                        {{ language.flag }}
                    </Motion>
                    <span class="flex-1 text-left">{{ language.name }}</span>
                    <Motion v-if="language.code === currentLocale" :initial="{ scale: 0, opacity: 0 }"
                        :animate="{ scale: 1, opacity: 1 }"
                        :transition="{ type: 'spring', stiffness: 400, damping: 15 }">
                        <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                    </Motion>
                </button>
            </div>
        </Transition>
    </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue'
import { useI18n } from 'vue-i18n'
import { Motion } from 'motion-v'
import { changeLocale, getCurrentLocale, getAvailableLocales } from '@Ecommerce/i18n.js'

const { t } = useI18n()

const isOpen = ref(false)
const currentLocale = ref(getCurrentLocale())

const availableLanguages = computed(() => getAvailableLocales())
const currentLanguage = computed(() =>
    availableLanguages.value.find(lang => lang.code === currentLocale.value) || availableLanguages.value[0]
)

const selectLanguage = (locale) => {
    changeLocale(locale)
    currentLocale.value = locale
    isOpen.value = false

    window.dispatchEvent(new CustomEvent('language-changed', { detail: { locale } }))
}

const handleClickOutside = (event) => {
    if (!event.target.closest('.relative')) {
        isOpen.value = false
    }
}

onMounted(() => {
    document.addEventListener('click', handleClickOutside)
})

onUnmounted(() => {
    document.removeEventListener('click', handleClickOutside)
})
</script>

<style scoped></style>
