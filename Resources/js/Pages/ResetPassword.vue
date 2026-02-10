<template>
    <app>
        <div class="min-h-[60vh] flex items-center justify-center px-4 py-12">
            <div class="w-full max-w-md">
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg border border-gray-200 dark:border-gray-700 p-6 sm:p-8">
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">
                        {{ t('auth.reset_password_page_title') }}
                    </h1>
                    <p class="text-sm text-gray-600 dark:text-gray-400 mb-6">
                        {{ t('auth.reset_password_page_message') }}
                    </p>

                    <form v-if="token && email && !success" @submit.prevent="submit" class="space-y-4">
                        <input type="hidden" name="token" :value="token" />
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                {{ t('auth.email') }}
                            </label>
                            <input
                                v-model="form.email"
                                type="email"
                                required
                                readonly
                                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-gray-50 dark:bg-gray-700 text-gray-600 dark:text-gray-400"
                            />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                {{ t('auth.password') }}
                            </label>
                            <input
                                v-model="form.password"
                                type="password"
                                required
                                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent dark:bg-gray-700 dark:text-white"
                                :placeholder="t('auth.password_placeholder')"
                                @input="validatePassword"
                            />
                            <div v-if="form.password" class="mt-2 text-xs text-gray-600 dark:text-gray-400 space-y-1">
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
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                {{ t('auth.confirm_password') }}
                            </label>
                            <input
                                v-model="form.password_confirmation"
                                type="password"
                                required
                                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent dark:bg-gray-700 dark:text-white"
                                :placeholder="t('auth.password_placeholder')"
                            />
                        </div>
                        <div v-if="error" class="text-red-600 dark:text-red-400 text-sm bg-red-50 dark:bg-red-900/20 p-3 rounded-lg">
                            {{ error }}
                        </div>
                        <button
                            type="submit"
                            :disabled="loading || !isFormValid"
                            class="w-full bg-blue-600 text-white py-3 px-4 rounded-lg hover:bg-blue-700 disabled:opacity-50 disabled:cursor-not-allowed transition-colors font-medium"
                        >
                            {{ loading ? t('common.loading') : t('auth.reset_password_submit') }}
                        </button>
                    </form>

                    <div v-else class="text-center py-6">
                        <p class="text-red-600 dark:text-red-400 mb-4">
                            {{ t('auth.reset_link_invalid') }}
                        </p>
                        <Link href="/" class="text-blue-600 hover:text-blue-700 text-sm font-medium">
                            {{ t('auth.back_to_login') }}
                        </Link>
                    </div>
                </div>

                <div v-if="success" class="mt-6 p-4 bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-xl text-center">
                    <p class="text-green-800 dark:text-green-200 font-medium mb-3">{{ t('auth.password_reset_success') }}</p>
                    <Link
                        href="/"
                        class="inline-block px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-sm font-medium"
                    >
                        {{ t('auth.back_to_login') }}
                    </Link>
                </div>
            </div>
        </div>
    </app>
</template>

<script setup>
import { ref, computed, watch } from 'vue';
import { useI18n } from 'vue-i18n';
import { Link } from '@inertiajs/vue3';
import axios from 'axios';
import app from '@Ecommerce/Layouts/App.vue';

const props = defineProps({
    token: { type: String, default: '' },
    email: { type: String, default: '' },
});

const { t } = useI18n();

const form = ref({
    token: props.token,
    email: props.email,
    password: '',
    password_confirmation: '',
});

const passwordChecks = ref({
    lowercase: false,
    uppercase: false,
    number: false,
    special: false,
    length: false,
});

const loading = ref(false);
const error = ref('');
const success = ref(false);

watch(() => [props.token, props.email], ([newToken, newEmail]) => {
    form.value.token = newToken ?? '';
    form.value.email = newEmail ?? '';
}, { immediate: true });

function validatePassword() {
    const password = form.value.password;
    passwordChecks.value = {
        lowercase: /[a-z]/.test(password),
        uppercase: /[A-Z]/.test(password),
        number: /\d/.test(password),
        special: /[@$!%*?&]/.test(password),
        length: password.length >= 8,
    };
}

const isFormValid = computed(() => {
    if (!form.value.password || form.value.password !== form.value.password_confirmation) return false;
    return Object.values(passwordChecks.value).every(Boolean);
});

async function submit() {
    error.value = '';
    loading.value = true;
    try {
        const { data } = await axios.post('/reset-password', {
            token: form.value.token,
            email: form.value.email,
            password: form.value.password,
            password_confirmation: form.value.password_confirmation,
        });
        if (data.success) {
            success.value = true;
        } else {
            error.value = data.message ?? t('auth.password_reset_error');
        }
    } catch (err) {
        error.value = err.response?.data?.message ?? t('auth.password_reset_error');
    } finally {
        loading.value = false;
    }
}
</script>
