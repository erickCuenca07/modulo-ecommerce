<template>
    <app>
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16">
            <div class="text-center mb-12">
                <h1 class="text-3xl sm:text-4xl font-bold text-gray-900 dark:text-white mb-4">
                    {{ $t('about.title') }}
                </h1>
                <p class="text-lg text-gray-600 dark:text-gray-300 leading-relaxed max-w-2xl mx-auto">
                    {{ $t('about.personal_project') }}
                </p>
            </div>

            <section class="mb-12">
                <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-6 text-center">
                    {{ $t('about.technologies_title') }}
                </h2>
                <div class="grid sm:grid-cols-2 gap-8">
                    <div class="bg-gray-50 dark:bg-gray-800/50 rounded-xl p-6 border border-gray-200 dark:border-gray-700">
                        <h3 class="text-lg font-medium text-blue-600 dark:text-blue-400 mb-4">
                            {{ $t('about.frontend') }}
                        </h3>
                        <ul class="space-y-2">
                            <li v-for="tech in frontendTechs" :key="tech" class="flex items-center gap-2 text-gray-700 dark:text-gray-300">
                                <span class="w-2 h-2 rounded-full bg-blue-500 shrink-0"></span>
                                {{ $t(`about.tech_${tech}`) }}
                            </li>
                        </ul>
                    </div>
                    <div class="bg-gray-50 dark:bg-gray-800/50 rounded-xl p-6 border border-gray-200 dark:border-gray-700">
                        <h3 class="text-lg font-medium text-blue-600 dark:text-blue-400 mb-4">
                            {{ $t('about.backend') }}
                        </h3>
                        <ul class="space-y-2">
                            <li v-for="tech in backendTechs" :key="tech" class="flex items-center gap-2 text-gray-700 dark:text-gray-300">
                                <span class="w-2 h-2 rounded-full bg-blue-500 shrink-0"></span>
                                {{ $t(`about.tech_${tech}`) }}
                            </li>
                        </ul>
                    </div>
                </div>
            </section>

            <div class="text-center py-8 px-4 bg-blue-50 dark:bg-blue-900/20 rounded-xl border border-blue-100 dark:border-blue-800/50">
                <p class="text-lg sm:text-xl text-gray-700 dark:text-gray-200 font-medium">
                    {{ $t('about.thank_you') }}
                </p>
                <Link
                    href="/"
                    class="inline-block mt-6 px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition-colors"
                >
                    {{ $t('about.back_home') }}
                </Link>
            </div>
        </div>
    </app>
</template>

<script setup>
import { useI18n } from 'vue-i18n'
import { Link } from '@inertiajs/vue3'

const { t } = useI18n()

const frontendTechs = [
    'vue',
    'vue_i18n',
    'stripe',
    'inertia',
    'pinia',
    'vite',
    'tailwind',
    'gsap',
    'swiper',
]

const backendTechs = [
    'laravel',
    'filament',
    'stripe_php',
    'sanctum',
    'socialite',
    'dompdf',
    'excel',
    'livewire',
    'modules'
]
</script>
