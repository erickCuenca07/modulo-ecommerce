import { ref } from 'vue'
import { router } from '@inertiajs/vue3'
import { getCurrentLocale } from '../i18n.js'

import { useProductTranslations } from './useProductTranslations.js'
import { useCategoryTranslations } from './useCategoryTranslations.js'
import { useBrandTranslations } from './useBrandTranslations.js'
import { useMenuTranslations } from './useMenuTranslations.js'

export function useTranslations() {
  const isLoadingTranslation = ref(false)

  const detectContext = () => {
    const path = window.location.pathname

    if (path.startsWith('/product/')) {
      return 'product'
    }

    if (path.startsWith('/category/')) {
      return 'category'
    }

    if (path.startsWith('/brand/')) {
      return 'brand'
    }

    return 'home'
  }

  const handleLanguageChange = (data = null) => {
    const context = detectContext()

    switch (context) {
      case 'product':
        return useProductTranslations().handleLanguageChange(data)

      case 'category':
        return useCategoryTranslations().handleLanguageChange(data)

      case 'brand':
        return useBrandTranslations().handleLanguageChange(data)

      case 'home':
      default:
        return useMenuTranslations().handleLanguageChange(data)
    }
  }

  const updateMenu = () => {
    return useMenuTranslations().updateMenu()
  }

  const getTranslatedSlug = (item, type = 'product') => {
    switch (type) {
      case 'product':
        return useProductTranslations().getTranslatedSlug(item)

      case 'category':
        return useCategoryTranslations().getTranslatedSlug(item)

      case 'brand':
        return useBrandTranslations().getTranslatedSlug(item)

      default:
        return item?.slug || ''
    }
  }

  const navigateToItem = (item, type = 'product') => {

    switch (type) {
      case 'product':
        return useProductTranslations().navigateToItem(item)

      case 'category':
        return useCategoryTranslations().navigateToItem(item)

      case 'brand':
        return useBrandTranslations().navigateToItem(item)

      default:
        console.warn('Tipo de navegación no soportado:', type)
    }
  }

  return {
    isLoadingTranslation,
    detectContext,
    handleLanguageChange,
    updateMenu,
    getTranslatedSlug,
    navigateToItem,
  }
}
