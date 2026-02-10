<template>
    <Transition name="modal-fade">
        <div v-if="isOpen" class="fixed inset-0 z-50 overflow-y-auto ">

            <div class="fixed inset-0 dark overlay" @click="closeModal"></div>

            <div class="flex min-h-full items-center justify-center p-4 hs-overlay-animation-target">
                <div
                    class="relative w-full max-w-md transform overflow-hidden rounded-lg bg-white shadow-xl transition-all">
                    <div class="flex items-center justify-between p-6 border-b">
                        <h3 class="text-lg font-semibold text-gray-900">
                            {{ showForgotPassword ? t('auth.reset_password_title') : (isLogin ? t('auth.login') : t('auth.register')) }}
                        </h3>
                        <button @click="closeModal" class="text-gray-400 hover:text-gray-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>

                    <div v-if="showForgotPassword" class="p-6">
                        <p class="text-sm text-gray-600 mb-4">{{ t('auth.reset_password_message') }}</p>
                        <form @submit.prevent="handleForgotPasswordSubmit" class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">{{ t('auth.email') }}</label>
                                <input v-model="form.email" type="email" required
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:border-transparent"
                                    :placeholder="t('auth.email_placeholder')">
                            </div>
                            <div v-if="error" class="text-red-600 text-sm bg-red-50 p-3 rounded-lg">
                                {{ error }}
                            </div>
                            <button type="submit" :disabled="authStore.loading"
                                class="w-full bg-blue-600 text-white py-3 px-4 rounded-lg hover:bg-blue-700 disabled:opacity-50 disabled:cursor-not-allowed transition-colors">
                                {{ authStore.loading ? t('common.loading') : t('auth.send_reset_link') }}
                            </button>
                        </form>
                        <div class="mt-4 text-center">
                            <button type="button" @click="showForgotPassword = false; error = ''" class="text-blue-600 hover:text-blue-700 text-sm">
                                {{ t('auth.back_to_login') }}
                            </button>
                        </div>
                    </div>

                    <!-- Vista Login / Registro -->
                    <div v-else class="p-6">
                        <button @click="loginWithGoogle" :disabled="authStore.loading"
                            class="w-full flex items-center justify-center gap-3 px-4 py-3 btn-google  transition-colors mb-4">
                            <svg class="w-5 h-5" viewBox="0 0 24 24">
                                <path fill="#4285F4"
                                    d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" />
                                <path fill="#34A853"
                                    d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" />
                                <path fill="#FBBC05"
                                    d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" />
                                <path fill="#EA4335"
                                    d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" />
                            </svg>
                            <span>{{ authStore.loading ? t('common.loading') : t('auth.login_with_google') }}</span>
                        </button>

                        <div class="relative my-6">
                            <div class="absolute inset-0 flex items-center">
                                <div class="w-full border-t border-gray-300"></div>
                            </div>
                            <div class="relative flex justify-center text-sm">
                                <span class="bg-white px-2 text-gray-500">{{ t('auth.or') }}</span>
                            </div>
                        </div>

                        <form @submit.prevent="handleSubmit" class="space-y-4">
                            <div v-if="!isLogin">
                                <label class="block text-sm font-medium text-gray-700 mb-1">{{ t('auth.name') }}</label>
                                <input v-model="form.name" type="text" required
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:border-transparent"
                                    :placeholder="t('auth.name_placeholder')">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">{{ t('auth.email') }}</label>
                                <input v-model="form.email" type="email" required
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:border-transparent"
                                    :placeholder="t('auth.email_placeholder')">
                            </div>

                            <div>
                                <div class="flex items-center justify-between mb-1">
                                    <label class="block text-sm font-medium text-gray-700">{{ t('auth.password') }}</label>
                                    <button v-if="isLogin" type="button" @click="showForgotPassword = true; error = ''"
                                        class="text-sm text-blue-600 hover:text-blue-700">
                                        {{ t('auth.forgot_password') }}
                                    </button>
                                </div>
                                <input v-model="form.password" type="password" required
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:border-transparent"
                                    :placeholder="t('auth.password_placeholder')" @input="validatePassword">
                                <div v-if="!isLogin && form.password" class="mt-2 text-xs text-gray-600">
                                    <div class="space-y-1">
                                        <div :class="passwordChecks.lowercase ? 'text-green-600' : 'text-red-600'">
                                            • {{ passwordChecks.lowercase ? '✓' : '✗' }} {{ t('auth.password_check.lowercase') }}
                                        </div>
                                        <div :class="passwordChecks.uppercase ? 'text-green-600' : 'text-red-600'">
                                            • {{ passwordChecks.uppercase ? '✓' : '✗' }} {{ t('auth.password_check.uppercase') }}
                                        </div>
                                        <div :class="passwordChecks.number ? 'text-green-600' : 'text-red-600'">
                                            • {{ passwordChecks.number ? '✓' : '✗' }} {{ t('auth.password_check.number') }}
                                        </div>
                                        <div :class="passwordChecks.special ? 'text-green-600' : 'text-red-600'">
                                            • {{ passwordChecks.special ? '✓' : '✗' }} {{ t('auth.password_check.special') }}
                                        </div>
                                        <div :class="passwordChecks.length ? 'text-green-600' : 'text-red-600'">
                                            • {{ passwordChecks.length ? '✓' : '✗' }} {{ t('auth.password_check.length') }}
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div v-if="!isLogin">
                                <label class="block text-sm font-medium text-gray-700 mb-1">{{ t('auth.confirm_password') }}</label>
                                <input v-model="form.password_confirmation" type="password" required
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:border-transparent"
                                    :placeholder="t('auth.password_placeholder')">
                            </div>

                            <div v-if="error" class="text-red-600 text-sm bg-red-50 p-3 rounded-lg">
                                {{ error }}
                            </div>

                            <button type="submit" :disabled="authStore.loading"
                                class="w-full bg-blue-600 text-white py-3 px-4 rounded-lg hover:bg-blue-700 disabled:opacity-50 disabled:cursor-not-allowed transition-colors">
                                {{ authStore.loading ? t('common.loading') : (isLogin ? t('auth.login') : t('auth.register')) }}
                            </button>
                        </form>

                        <div class="mt-6 text-center">
                            <button @click="toggleMode" class="text-blue-600 hover:text-blue-700 text-sm">
                                {{ isLogin ? t('auth.dont_have_account') : t('auth.already_have_account') }}
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </Transition>
</template>

<script setup>
import { ref, computed } from 'vue'
import { useI18n } from 'vue-i18n'
import { useAuthStore } from '@Ecommerce/Stores/auth.js'

const { t } = useI18n()

const props = defineProps({
    isOpen: {
        type: Boolean,
        default: false
    }
})

const emit = defineEmits(['close', 'success'])

const authStore = useAuthStore()
const isLogin = ref(true)
const showForgotPassword = ref(false)
const error = ref('')

const form = ref({
    name: '',
    email: '',
    password: '',
    password_confirmation: ''
})

const passwordChecks = ref({
    lowercase: false,
    uppercase: false,
    number: false,
    special: false,
    length: false
})

const closeModal = () => {
    emit('close')
    resetForm()
}

const resetForm = () => {
    showForgotPassword.value = false
    form.value = {
        name: '',
        email: '',
        password: '',
        password_confirmation: ''
    }
    error.value = ''
    resetPasswordChecks()
}

const resetPasswordChecks = () => {
    passwordChecks.value = {
        lowercase: false,
        uppercase: false,
        number: false,
        special: false,
        length: false
    }
}

const validatePassword = () => {
    const password = form.value.password

    passwordChecks.value = {
        lowercase: /[a-z]/.test(password),
        uppercase: /[A-Z]/.test(password),
        number: /\d/.test(password),
        special: /[@$!%*?&]/.test(password),
        length: password.length >= 8
    }
}

const toggleMode = () => {
    isLogin.value = !isLogin.value
    resetForm()
}

const loginWithGoogle = () => {
    authStore.loginWithGoogle()
}

const handleSubmit = async () => {
    error.value = ''

    try {
        let result

        if (isLogin.value) {
            result = await authStore.login({
                email: form.value.email,
                password: form.value.password
            })
        } else {
            if (form.value.password !== form.value.password_confirmation) {
                error.value = t('auth.passwords_dont_match')
                return
            }

            const isPasswordValid = Object.values(passwordChecks.value).every(check => check)
            if (!isPasswordValid) {
                error.value = t('auth.password_requirements')
                return
            }

            result = await authStore.register({
                name: form.value.name,
                email: form.value.email,
                password: form.value.password,
                password_confirmation: form.value.password_confirmation
            })
        }

        if (result.success) {
            emit('success', result)
            closeModal()
        } else {
            error.value = result.message
        }
    } catch (err) {
        console.log(err);
    }
}

const handleForgotPasswordSubmit = async () => {
    error.value = ''
    const result = await authStore.sendPasswordResetLink(form.value.email)
    if (result?.success) {
        showForgotPassword.value = false
        form.value.email = ''

    } else if (result?.message) {
        error.value = result.message
    }
}
</script>

<style>
.modal-fade-enter-active,
.modal-fade-leave-active {
    transition: opacity 0.2s, transform 0.2s;
}

.modal-fade-enter-from,
.modal-fade-leave-to {
    opacity: 0;
    transform: scale(0.95);
}

.modal-fade-enter-to,
.modal-fade-leave-from {
    opacity: 1;
    transform: scale(1);
}
</style>
