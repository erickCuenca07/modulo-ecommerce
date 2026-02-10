<template>
    <UserLayout>
        <div class="space-y-6">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">{{ $t('user_panel.menu.personal_data') }}</h1>
                <p class="mt-2 text-gray-600">{{ $t('personal_data.description') }}</p>
            </div>

            <div class="bg-white rounded-lg shadow-sm border">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-lg font-semibold text-gray-900">{{ $t('personal_data.basic_info') }}</h2>
                </div>
                <div class="p-6">
                    <form @submit.prevent="handleSubmit" class="space-y-6">
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                                {{ $t('auth.name') }}
                            </label>
                            <input
                                id="name"
                                v-model="formData.name"
                                type="text"
                                :placeholder="$t('auth.name_placeholder')"
                                required
                                class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                :class="{ 'border-red-500': errors.name }"
                            />
                            <p v-if="errors.name" class="mt-1 text-sm text-red-600">{{ errors.name }}</p>
                        </div>

                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                                {{ $t('auth.email') }}
                            </label>
                            <input
                                id="email"
                                v-model="formData.email"
                                type="email"
                                :placeholder="$t('auth.email_placeholder')"
                                required
                                class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                :class="{ 'border-red-500': errors.email }"
                            />
                            <p v-if="errors.email" class="mt-1 text-sm text-red-600">{{ errors.email }}</p>
                        </div>

                        <div class="flex justify-end">
                            <button
                                type="submit"
                                :disabled="isSaving || !hasChanges"
                                class="px-6 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed transition-colors"
                            >
                                <span v-if="isSaving">{{ $t('common.saving') }}</span>
                                <span v-else>{{ $t('common.save') }}</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-sm border">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-lg font-semibold text-gray-900">{{ $t('navbar.email_verification') }}</h2>
                </div>
                <div class="p-6">
                    <div class="flex items-start justify-between">
                        <div class="flex-1">
                            <div class="flex items-center space-x-3 mb-2">
                                <div
                                    :class="[
                                        'flex-shrink-0 w-3 h-3 rounded-full',
                                        isEmailVerified ? 'bg-green-500' : 'bg-yellow-500'
                                    ]"
                                ></div>
                                <span
                                    :class="[
                                        'text-sm font-medium',
                                        isEmailVerified ? 'text-green-700' : 'text-yellow-700'
                                    ]"
                                >
                                    {{ isEmailVerified ? $t('navbar.email_verified') : $t('navbar.email_not_verified') }}
                                </span>
                            </div>
                            <p class="text-sm text-gray-600 ml-6">
                                <span v-if="isEmailVerified">
                                    {{ $t('personal_data.email_verified_message') || 'Tu correo electrónico ha sido verificado correctamente.' }}
                                </span>
                                <span v-else>
                                    {{ $t('personal_data.email_not_verified_message') || 'Por favor, verifica tu correo electrónico para acceder a todas las funcionalidades.' }}
                                </span>
                            </p>
                            <p v-if="user.email_verified_at" class="text-xs text-gray-500 ml-6 mt-1">
                                {{ $t('personal_data.verified_on') || 'Verificado el' }}: {{ formatDate(user.email_verified_at) }}
                            </p>
                        </div>
                        <div v-if="!isEmailVerified">
                            <button
                                @click="handleResendVerification"
                                :disabled="isSendingVerification"
                                class="px-4 py-2 text-sm bg-blue-600 text-white rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed transition-colors"
                            >
                                <span v-if="isSendingVerification">{{ $t('common.loading') }}</span>
                                <span v-else>{{ $t('navbar.resend_verification') }}</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </UserLayout>
</template>

<script>
import { ref, computed, onMounted } from 'vue';
import { useAuthStore } from '@Ecommerce/Stores/auth';
import { useI18n } from 'vue-i18n';
import { useNotificationStore } from '@Ecommerce/Stores/notifications';
import UserLayout from '@Ecommerce/Components/User/UserLayout.vue';

export default {
    name: 'PersonalData',
    components: {
        UserLayout
    },
    props: {
        user: {
            type: Object,
            required: true
        }
    },
    setup(props) {
        const { t } = useI18n();
        const authStore = useAuthStore();
        const notificationStore = useNotificationStore();

        const formData = ref({
            name: '',
            email: ''
        });

        const originalData = ref({
            name: '',
            email: ''
        });

        const errors = ref({});
        const isSaving = ref(false);
        const isSendingVerification = ref(false);

        const isEmailVerified = computed(() => {
            return !!props.user?.email_verified_at;
        });

        const hasChanges = computed(() => {
            return formData.value.name !== originalData.value.name ||
                   formData.value.email !== originalData.value.email;
        });

        const formatDate = (dateString) => {
            if (!dateString) return '';
            const date = new Date(dateString);
            return date.toLocaleDateString('es-ES', {
                year: 'numeric',
                month: 'long',
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit'
            });
        };

        const handleSubmit = async () => {
            errors.value = {};
            isSaving.value = true;

            try {
                const result = await authStore.updateUser(formData.value);

                if (result && result.success) {
                    originalData.value = {
                        name: formData.value.name,
                        email: formData.value.email
                    };

                    if (authStore.user) {
                        await authStore.fetchUser();
                    }
                }
            } catch (error) {
                if (error.response?.data?.errors) {
                    errors.value = error.response.data.errors;
                } else if (error.response?.data?.message) {
                    errors.value = {
                        general: error.response.data.message
                    };
                }
            } finally {
                isSaving.value = false;
            }
        };

        const handleResendVerification = async () => {
            isSendingVerification.value = true;

            try {
                await authStore.sendVerificationEmail();
            } catch (error) {
                console.error('Error al reenviar verificación:', error);
            } finally {
                isSendingVerification.value = false;
            }
        };

        onMounted(() => {
            formData.value = {
                name: props.user?.name || '',
                email: props.user?.email || ''
            };

            originalData.value = {
                name: props.user?.name || '',
                email: props.user?.email || ''
            };
        });

        return {
            formData,
            errors,
            isSaving,
            isSendingVerification,
            isEmailVerified,
            hasChanges,
            formatDate,
            handleSubmit,
            handleResendVerification,
            user: computed(() => props.user),
            t,
            authStore
        };
    }
};
</script>
