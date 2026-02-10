import { toast } from 'vue3-toastify'

export const useNotificationStore = () => {
    const success = (message, title = 'Éxito', options = {}) => {
        return toast.success(message, {
            position: 'top-right',
            autoClose: 4000,
            hideProgressBar: false,
            closeOnClick: true,
            pauseOnHover: true,
            draggable: true,
            progress: undefined,
            ...options
        })
    }

    const error = (message, title = 'Error', options = {}) => {
        return toast.error(message, {
            position: 'top-right',
            autoClose: 6000,
            hideProgressBar: false,
            closeOnClick: true,
            pauseOnHover: true,
            draggable: true,
            progress: undefined,
            ...options
        })
    }

    const warning = (message, title = 'Advertencia', options = {}) => {
        return toast.warning(message, {
            position: 'top-right',
            autoClose: 5000,
            hideProgressBar: false,
            closeOnClick: true,
            pauseOnHover: true,
            draggable: true,
            progress: undefined,
            ...options
        })
    }

    const info = (message, title = 'Información', options = {}) => {
        return toast.info(message, {
            position: 'top-right',
            autoClose: 4000,
            hideProgressBar: false,
            closeOnClick: true,
            pauseOnHover: true,
            draggable: true,
            progress: undefined,
            ...options
        })
    }

    const addNotification = (notification) => {
        const { type = 'info', message, title, duration = 5000, ...options } = notification

        const toastOptions = {
            position: 'top-right',
            autoClose: duration,
            hideProgressBar: false,
            closeOnClick: true,
            pauseOnHover: true,
            draggable: true,
            progress: undefined,
            ...options
        }

        switch (type) {
            case 'success':
                return toast.success(message, toastOptions)
            case 'error':
                return toast.error(message, toastOptions)
            case 'warning':
                return toast.warning(message, toastOptions)
            case 'info':
            default:
                return toast.info(message, toastOptions)
        }
    }

    const clearAll = () => {
        toast.dismiss()
    }

    return {
        success,
        error,
        warning,
        info,
        addNotification,
        clearAll
    }
}
