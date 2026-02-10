<template>
    <UserLayout>
        <div class="space-y-6">
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">{{ $t('user_panel.menu.addresses') }}</h1>
                    <p class="mt-2 text-gray-600">{{ $t('addresses.description') }}</p>
                </div>
                <button @click="openCreateModal"
                    class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-colors">
                    <span class="flex items-center space-x-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        <span>{{ $t('addresses.add_new_address') }}</span>
                    </span>
                </button>
            </div>

            <div v-if="isLoading" class="bg-white rounded-lg shadow-sm border p-12 text-center">
                <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600 mx-auto"></div>
                <p class="mt-2 text-gray-600">{{ $t('common.loading') }}</p>
            </div>

            <div v-else-if="addresses.length === 0" class="bg-white rounded-lg shadow-sm border p-12 text-center">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
                <p class="mt-4 text-gray-500">{{ $t('addresses.no_addresses') }}</p>
                <button @click="openCreateModal"
                    class="mt-4 px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-colors">
                    {{ $t('addresses.add_first_address') }}
                </button>
            </div>

            <div v-else class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div v-for="address in addresses" :key="address.id"
                    class="bg-white rounded-lg shadow-sm border p-6 hover:shadow-md transition-shadow">
                    <div class="flex justify-between items-start mb-4">
                        <div class="flex-1">
                            <div class="flex items-center space-x-2 mb-2">
                                <h3 class="text-lg font-semibold text-gray-900">{{ address.full_name }}</h3>
                            </div>
                            <div class="space-y-1 text-sm text-gray-600">
                                <p>{{ address.address }}</p>
                                <p>{{ address.city }}, {{ address.postal_code }}</p>
                                <p>{{ address.country }}</p>
                                <p class="mt-2">{{ $t('addresses.phone') }}: {{ address.phone }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="flex justify-end space-x-2 pt-4 border-t border-gray-200">
                        <button @click="openEditModal(address)"
                            class="px-3 py-1.5 text-sm text-blue-600 hover:text-blue-700 hover:bg-blue-50 rounded-md transition-colors">
                            {{ $t('common.edit') }}
                        </button>
                        <button @click="confirmDelete(address)"
                            class="px-3 py-1.5 text-sm text-red-600 hover:text-red-700 hover:bg-red-50 rounded-md transition-colors">
                            {{ $t('common.delete') }}
                        </button>
                    </div>
                </div>
            </div>

            <div v-if="showModal" class="fixed inset-0 overlay flex items-center justify-center z-50 p-4"
                @click.self="closeModal">
                <div class="bg-white rounded-lg max-w-2xl w-full max-h-[90vh] overflow-y-auto">
                    <div class="sticky top-0 bg-white border-b border-gray-200 px-6 py-4 z-10">
                        <div class="flex justify-between items-center">
                            <h2 class="text-lg font-semibold text-gray-900">
                                {{ editingAddress ? $t('addresses.edit_address') : $t('addresses.add_new_address') }}
                            </h2>
                            <button @click="closeModal" class="text-gray-400 hover:text-gray-600 transition-colors">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <form @submit.prevent="handleSubmit" class="p-6 space-y-6">
                        <div>
                            <label for="full_name" class="block text-sm font-medium text-gray-700 mb-2">
                                {{ $t('addresses.full_name') }}
                            </label>
                            <input id="full_name" v-model="formData.full_name" type="text"
                                :placeholder="$t('addresses.full_name_placeholder')" required
                                class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                :class="{ 'border-red-500': errors.full_name }" />
                            <p v-if="errors.full_name" class="mt-1 text-sm text-red-600">{{ errors.full_name }}</p>
                        </div>

                        <div>
                            <label for="address" class="block text-sm font-medium text-gray-700 mb-2">
                                {{ $t('addresses.street_address') }}
                            </label>
                            <input id="address" v-model="formData.address" type="text"
                                :placeholder="$t('addresses.street_address_placeholder')" required
                                class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                :class="{ 'border-red-500': errors.address }" />
                            <p v-if="errors.address" class="mt-1 text-sm text-red-600">{{ errors.address }}</p>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="city" class="block text-sm font-medium text-gray-700 mb-2">
                                    {{ $t('addresses.city') }}
                                </label>
                                <input id="city" v-model="formData.city" type="text"
                                    :placeholder="$t('addresses.city_placeholder')" required
                                    class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                    :class="{ 'border-red-500': errors.city }" />
                                <p v-if="errors.city" class="mt-1 text-sm text-red-600">{{ errors.city }}</p>
                            </div>

                            <div>
                                <label for="postal_code" class="block text-sm font-medium text-gray-700 mb-2">
                                    {{ $t('addresses.postal_code') }}
                                </label>
                                <input id="postal_code" v-model="formData.postal_code" type="text"
                                    :placeholder="$t('addresses.postal_code_placeholder')" required
                                    class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                    :class="{ 'border-red-500': errors.postal_code }" />
                                <p v-if="errors.postal_code" class="mt-1 text-sm text-red-600">{{ errors.postal_code }}
                                </p>
                            </div>
                        </div>

                        <div>
                            <label for="country" class="block text-sm font-medium text-gray-700 mb-2">
                                {{ $t('addresses.country') }}
                            </label>
                            <select id="country" v-model="formData.country" required
                                class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                :class="{ 'border-red-500': errors.country }">
                                <option value="">{{ $t('addresses.select_country') }}</option>
                                <option value="ES">{{ $t('addresses.spain') }}</option>
                                <option value="DE">{{ $t('addresses.germany') }}</option>
                                <option value="GB">{{ $t('addresses.united_kingdom') }}</option>
                                <option value="FR">{{ $t('addresses.france') }}</option>
                                <option value="IT">{{ $t('addresses.italy') }}</option>
                                <option value="PT">{{ $t('addresses.portugal') }}</option>
                            </select>
                            <p v-if="errors.country" class="mt-1 text-sm text-red-600">{{ errors.country }}</p>
                        </div>

                        <div>
                            <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">
                                {{ $t('addresses.phone') }}
                            </label>
                            <input id="phone" v-model="formData.phone" type="tel"
                                :placeholder="$t('addresses.phone_placeholder')" required
                                class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                :class="{ 'border-red-500': errors.phone }" />
                            <p v-if="errors.phone" class="mt-1 text-sm text-red-600">{{ errors.phone }}</p>
                        </div>

                        <div class="flex justify-end space-x-3 pt-4 border-t border-gray-200">
                            <button type="button" @click="closeModal"
                                class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition-colors">
                                {{ $t('common.cancel') }}
                            </button>
                            <button type="submit" :disabled="isSaving"
                                class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed transition-colors">
                                <span v-if="isSaving">{{ $t('common.saving') }}</span>
                                <span v-else>{{ $t('common.save') }}</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div v-if="showDeleteModal" class="fixed inset-0 overlay flex items-center justify-center z-50 p-4"
                @click.self="closeDeleteModal">
                <div class="bg-white rounded-lg max-w-md w-full p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">{{ $t('common.confirm') }}</h3>
                    <p class="text-gray-600 mb-6">{{ $t('addresses.delete_confirm') }}</p>
                    <div class="flex justify-end space-x-3">
                        <button @click="closeDeleteModal"
                            class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition-colors">
                            {{ $t('common.cancel') }}
                        </button>
                        <button @click="handleDelete" :disabled="isDeleting"
                            class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed transition-colors">
                            <span v-if="isDeleting">{{ $t('common.loading') }}</span>
                            <span v-else>{{ $t('common.delete') }}</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </UserLayout>
</template>

<script>
import { ref, onMounted, computed } from 'vue';
import { useI18n } from 'vue-i18n';
import { useNotificationStore } from '@Ecommerce/Stores/notifications';
import { router } from '@inertiajs/vue3';
import axios from 'axios';
import UserLayout from '@Ecommerce/Components/User/UserLayout.vue';

export default {
    name: 'Addresses',
    components: {
        UserLayout
    },
    props: {
        user: {
            type: Object,
            required: true
        },
        addresses: {
            type: Array,
            default: () => []
        }
    },
    setup(props) {
        const { t } = useI18n();
        const notificationStore = useNotificationStore();

        const addressesList = ref([]);
        const isLoading = ref(false);
        const showModal = ref(false);
        const showDeleteModal = ref(false);
        const editingAddress = ref(null);
        const addressToDelete = ref(null);
        const isSaving = ref(false);
        const isDeleting = ref(false);

        const formData = ref({
            full_name: '',
            address: '',
            city: '',
            postal_code: '',
            country: '',
            phone: ''
        });

        const errors = ref({});

        const openCreateModal = () => {
            editingAddress.value = null;
            formData.value = {
                full_name: '',
                address: '',
                city: '',
                postal_code: '',
                country: '',
                phone: ''
            };
            errors.value = {};
            showModal.value = true;
        };

        const openEditModal = (address) => {
            editingAddress.value = address;
            formData.value = {
                full_name: address.full_name || '',
                address: address.address || '',
                city: address.city || '',
                postal_code: address.postal_code || '',
                country: address.country || '',
                phone: address.phone || ''
            };
            errors.value = {};
            showModal.value = true;
        };

        const closeModal = () => {
            showModal.value = false;
            editingAddress.value = null;
            formData.value = {
                full_name: '',
                address: '',
                city: '',
                postal_code: '',
                country: '',
                phone: ''
            };
            errors.value = {};
        };

        const confirmDelete = (address) => {
            addressToDelete.value = address;
            showDeleteModal.value = true;
        };

        const closeDeleteModal = () => {
            showDeleteModal.value = false;
            addressToDelete.value = null;
        };

        const handleSubmit = async () => {
            errors.value = {};
            isSaving.value = true;

            try {
                if (editingAddress.value) {
                    const response = await axios.put(`/user/addresses/${editingAddress.value.id}`, formData.value);

                    if (response.data.success) {
                        notificationStore.success(t('common.success'), 'Dirección actualizada correctamente');
                        closeModal();

                        const index = addressesList.value.findIndex(addr => addr.id === response.data.address.id);
                        if (index !== -1) {
                            addressesList.value[index] = response.data.address;
                        }
                    }
                } else {
                    const response = await axios.post('/user/addresses', formData.value);

                    if (response.data.success) {
                        notificationStore.success(t('common.success'), 'Dirección creada correctamente');
                        closeModal();
                        addressesList.value.unshift(response.data.address);
                    }
                }
            } catch (error) {
                if (error.response?.data?.errors) {
                    errors.value = error.response.data.errors;
                } else {
                    notificationStore.error(
                        error.response?.data?.message || t('common.error'),
                        t('common.error')
                    );
                }
            } finally {
                isSaving.value = false;
            }
        };

        const handleDelete = async () => {
            if (!addressToDelete.value) return;

            isDeleting.value = true;

            try {
                const response = await axios.delete(`/user/addresses/${addressToDelete.value.id}`);

                if (response.data.success) {
                    notificationStore.success(t('common.success'), 'Dirección eliminada correctamente');

                    const index = addressesList.value.findIndex(a => a.id === addressToDelete.value.id);
                    if (index !== -1) {
                        addressesList.value.splice(index, 1);
                    }
                }
            } catch (error) {
                notificationStore.error(
                    error.response?.data?.message || t('common.error'),
                    t('common.error')
                );
            } finally {
                isDeleting.value = false;
                addressToDelete.value = null;
                closeDeleteModal();
            }
        };

        onMounted(() => {
            addressesList.value = props.addresses || [];
        });

        return {
            addresses: computed(() => props.addresses || []),
            isLoading,
            showModal,
            showDeleteModal,
            editingAddress,
            formData,
            errors,
            isSaving,
            isDeleting,
            openCreateModal,
            openEditModal,
            closeModal,
            confirmDelete,
            closeDeleteModal,
            handleSubmit,
            handleDelete,
            t
        };
    }
};
</script>

<style scoped></style>
