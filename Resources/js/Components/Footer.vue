<template>
    <footer class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-4 gap-8">

            <div>
                <h4 class="text-lg font-semibold mb-4">{{ $t('footer.company') }}</h4>
                <ul class="space-y-2">
                    <li><Link href="/about" class="hover:text-blue-600 transition-colors">{{ $t('footer.about') }}</Link></li>
                    <li><Link href="/about" class="hover:text-blue-600 transition-colors">{{ $t('footer.affiliate') }}</Link></li>
                    <li><Link href="/about" class="hover:text-blue-600 transition-colors">{{ $t('footer.contact') }}</Link></li>
                    <li><Link href="/about" class="hover:text-blue-600 transition-colors">{{ $t('footer.press') }}</Link></li>
                    <li><Link href="/about" class="hover:text-blue-600 transition-colors">{{ $t('footer.tree_planting') }}</Link></li>
                </ul>
            </div>

            <div>
                <h4 class="text-lg font-semibold mb-4">{{ $t('footer.customer_service') }}</h4>
                <ul class="space-y-2">
                    <li><Link href="/about" class="hover:text-blue-600 transition-colors">{{ $t('footer.returns') }}</Link></li>
                    <li><Link href="/about" class="hover:text-blue-600 transition-colors">{{ $t('footer.intellectual_property') }}</Link></li>
                    <li><Link href="/about" class="hover:text-blue-600 transition-colors">{{ $t('footer.shipping') }}</Link></li>
                    <li><Link href="/about" class="hover:text-blue-600 transition-colors">{{ $t('footer.report_suspicious') }}</Link></li>
                </ul>
            </div>

            <div>
                <h4 class="text-lg font-semibold mb-4">{{ $t('footer.help') }}</h4>
                <ul class="space-y-2">
                    <li><Link href="/about" class="hover:text-blue-600 transition-colors">{{ $t('footer.support_center') }}</Link></li>
                    <li><Link href="/about" class="hover:text-blue-600 transition-colors">{{ $t('footer.safety_center') }}</Link></li>
                    <li><Link href="/about" class="hover:text-blue-600 transition-colors">{{ $t('footer.purchase_protection') }}</Link></li>
                    <li><Link href="/about" class="hover:text-blue-600 transition-colors">{{ $t('footer.sitemap') }}</Link></li>
                    <li><Link href="/about" class="hover:text-blue-600 transition-colors">{{ $t('footer.partner') }}</Link></li>
                </ul>
            </div>

            <div>
                <h4 class="text-lg font-semibold mb-4">{{ $t('footer.payment_methods') }}</h4>
                <div class="space-y-3 mb-8">
                    <ul class="space-y-2">
                        <li><i class="fa-brands fa-google-pay fa-2xl"></i></li>
                        <li><i class="fa-brands fa-apple-pay fa-2xl"></i></li>
                        <li><i class="fa-brands fa-amazon-pay fa-2xl"></i></li>
                        <li><i class="fa-brands fa-cc-visa fa-2xl"></i></li>
                        <li><i class="fa-brands fa-cc-mastercard fa-2xl"></i></li>
                    </ul>
                </div>

                <h4 class="text-lg font-semibold mb-4">{{ $t('footer.stay_connected') }}</h4>
                <div class="flex space-x-4">
                    <Link href="/about" class="hover:text-blue-600 transition-colors">
                        <i class="fa-brands fa-square-x-twitter fa-xl"></i>
                    </Link>
                    <Link href="/about" class="hover:text-blue-600 transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            class="lucide lucide-instagram-icon lucide-instagram">
                            <rect width="20" height="20" x="2" y="2" rx="5" ry="5" />
                            <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z" />
                            <line x1="17.5" x2="17.51" y1="6.5" y2="6.5" />
                        </svg>
                    </Link>
                    <Link href="/about" class="hover:text-blue-600 transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            class="lucide lucide-youtube-icon lucide-youtube">
                            <path
                                d="M2.5 17a24.12 24.12 0 0 1 0-10 2 2 0 0 1 1.4-1.4 49.56 49.56 0 0 1 16.2 0A2 2 0 0 1 21.5 7a24.12 24.12 0 0 1 0 10 2 2 0 0 1-1.4 1.4 49.55 49.55 0 0 1-16.2 0A2 2 0 0 1 2.5 17" />
                            <path d="m10 15 5-3-5-3z" />
                        </svg>
                    </Link>
                </div>
            </div>

        </div>

        <div
            class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 border-t border-gray-700 mt-10 pt-6 flex flex-col md:flex-row justify-between items-center text-sm text-gray-500">
            <div class="mb-4 md:mb-0">
                © 2025 Erick Cuenca. •
                <Link href="/about" class="hover:text-blue-600 transition-colors">{{ $t('footer.terms') }}</Link> •
                <Link href="/about" class="hover:text-blue-600 transition-colors">{{ $t('footer.privacy') }}</Link>
            </div>
        </div>
    </footer>
</template>

<script setup>
import { useI18n } from 'vue-i18n'
import { Link } from '@inertiajs/vue3'

const { t } = useI18n()
</script>

<style scoped></style>
