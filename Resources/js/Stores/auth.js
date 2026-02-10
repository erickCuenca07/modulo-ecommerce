import { defineStore } from 'pinia'
import { ref, computed } from 'vue'
import axios from 'axios'
import { useNotificationStore } from '@Ecommerce/Stores/notifications.js'
import { useCartStore } from './cart.js'
import { useI18n } from 'vue-i18n'

export const useAuthStore = defineStore('auth', () => {
    // State
    const user = ref(null)
    const loading = ref(false)
    const initialized = ref(false)
    const { t, locale } = useI18n()


    // Getters
    const isAuthenticated = computed(() => !!user.value)
    const userInitials = computed(() => {
        if (!user.value?.name) return ''
        return user.value.name.split(' ').map(n => n[0]).join('').toUpperCase()
    })

    const login = async (credentials) => {
        loading.value = true
        const notificationStore = useNotificationStore()
        const cartStore = useCartStore()

        try {
            const response = await axios.post('/login', credentials)

            if (response.data.success) {
                user.value = response.data.user

                notificationStore.success(t('auth.welcome'), t('auth.welcome_title'))

                cartStore.syncCartToBackend()

                return { success: true, message: response.data.message }
            } else {
                notificationStore.error(response.data.message, 'Error de inicio de sesión')
                return { success: false, message: response.data.message }
            }
        } catch (error) {
            console.error('Error en login:', error)
            const errorMessage = error.response?.data?.message || 'Error de conexión'
            notificationStore.error(t('auth.login_error'), t('auth.login_error_title'))
            return { success: false, message: errorMessage }
        } finally {
            loading.value = false
        }
    }

    const register = async (userData) => {
        loading.value = true
        const notificationStore = useNotificationStore()
        const cartStore = useCartStore()

        try {
            const payload = {
                ...userData,
                locale: locale.value
            }
            const response = await axios.post('/register', payload)

            if (response.data.success) {
                user.value = response.data.user

                notificationStore.success(t('auth.register_success'), t('auth.register_success_title'))

                cartStore.syncCartToBackend()

                return { success: true, message: response.data.message }
            } else {
                notificationStore.error(t('auth.register_error'), t('auth.register_error_title'))
                return { success: false, message: response.data.message }
            }
        } catch (error) {
            console.error('Error en register:', error)
            const errorMessage = error.response?.data?.message || t('auth.register_error')
            notificationStore.error(t('auth.register_error'), t('auth.register_error_title'))
            return { success: false, message: errorMessage }
        } finally {
            loading.value = false
        }
    }

    const loginWithGoogle = () => {
        window.location.href = '/auth/google'
    }

    const handleGoogleCallback = async () => {
        loading.value = true
        const cartStore = useCartStore()
        try {
            const response = await axios.get('/auth/google/callback')

            if (response.data.success) {
                user.value = response.data.user
                cartStore.syncCartToBackend()
                return { success: true, message: response.data.message }
            } else {
                return { success: false, message: response.data.message }
            }
        } catch (error) {
            console.error('Error en Google callback:', error)
            return { success: false, message: error.response?.data?.message || 'Error de conexión' }
        } finally {
            loading.value = false
        }
    }

    const logout = async () => {

        if (!isAuthenticated.value) return;

        loading.value = true
        const notificationStore = useNotificationStore()

        try {
            await axios.post('/logout')
        } catch (error) {
            console.log('Error en logout:', error)
        } finally {
            user.value = null
            notificationStore.info(t('auth.logout_success'), t('auth.logout_success_title'))

            loading.value = false
        }
    }

    const fetchUser = async (options = {}) => {
        const { silent = false } = options
        if (loading.value) return

        if (!silent) loading.value = true
        try {
            const response = await axios.get('/user', {
                validateStatus: (status) => status === 200 || status === 401
            })

            if (response.status === 200 && response.data?.success && response.data?.user) {
                user.value = response.data.user
            } else {
                user.value = null
            }
        } catch (error) {
            user.value = null
        } finally {
            if (!silent) loading.value = false
        }
    }

    const init = async () => {
        if (!initialized.value) {
            initialized.value = true
            await fetchUser({ silent: true })
        }
    }

    const updateUser = async (updatedUserData) => {
        const notificationStore = useNotificationStore()
        try {
            const response = await axios.put('/user', updatedUserData)

            if (response.data.success) {
                user.value = response.data.user
                notificationStore.success(t('auth.update_user_success'), t('auth.update_user_title'))
                return { success: true, user: response.data.user }
            } else {
                notificationStore.error(response.data.message, 'Error al actualizar')
                return { success: false, message: response.data.message }
            }
        } catch (error) {
            console.error('Error en updateUser:', error)
            const errorMessage = error.response?.data?.message || 'Error al actualizar datos'
            notificationStore.error(errorMessage, 'Error')
            throw error
        }
    }

    const sendVerificationEmail = async () => {
        const notificationStore = useNotificationStore()
        try {
            const response = await axios.post('/send-verification-email')

            if (response.data.success) {
                notificationStore.success(t('navbar.verification_sent'))
            } else {
                notificationStore.error(t('navbar.verification_error'))
            }
        } catch (error) {
            console.error('Error en sendVerificationEmail:', error)
            const errorMessage = error.response?.data?.message || 'Error al enviar email de verificación'
            //   notificationStore.error(errorMessage, 'Error')
        }
    }

    const sendPasswordResetLink = async (email) => {
        loading.value = true
        const notificationStore = useNotificationStore()
        try {
            const response = await axios.post('/forgot-password', { email })
            if (response.data.success) {
                notificationStore.success(response.data.message || t('auth.reset_link_sent'))
                return { success: true, message: response.data.message }
            }
            return { success: false, message: response.data?.message }
        } catch (error) {
            const errorMessage = error.response?.data?.message || t('auth.reset_link_error')
            notificationStore.error(errorMessage)
            return { success: false, message: errorMessage }
        } finally {
            loading.value = false
        }
    }

    init()

    return {
        // State
        user,
        loading,
        initialized,

        // Getters
        isAuthenticated,
        userInitials,
        // Actions
        login,
        register,
        loginWithGoogle,
        handleGoogleCallback,
        logout,
        fetchUser,
        init,
        updateUser,
        sendVerificationEmail,
        sendPasswordResetLink
    }
})
