import { router } from '@inertiajs/vue3'
import { getCurrentLocale } from '../i18n.js'
import { useCategoryTranslations } from './useCategoryTranslations.js'
import { useBrandTranslations } from './useBrandTranslations.js'
import { useProductTranslations } from './useProductTranslations.js'

export function useMenuTranslations() {
  const { translateCategoriesList } = useCategoryTranslations()
  const { translateBrandsList } = useBrandTranslations()

  const handleLanguageChange = (data = null) => {
    const currentLocale = getCurrentLocale()

    console.log('🔄 Menu language change:', {
      currentLocale,
      path: window.location.pathname
    })

    updateMenu()

    if (window.location.pathname === '/' || window.location.pathname === '/home') {
      console.log('📍 Home page - only updating menu')
      return
    }

    console.log('📍 Other page - specific context will handle navigation')
  }

  const updateMenu = () => {
    console.log('🍔 Updating menu translations...')

    window.dispatchEvent(new CustomEvent('menu-update', {
      detail: {
        locale: getCurrentLocale(),
        timestamp: Date.now()
      }
    }))
  }

  const translateMenuCategories = (categories) => {
    if (!categories || !Array.isArray(categories)) {
      return categories
    }

    console.log('📋 Translating menu categories:', categories.length)
    return translateCategoriesList(categories)
  }

  const translateMenuBrands = (brands) => {
    if (!brands || !Array.isArray(brands)) {
      return brands
    }

    console.log('🏷️ Translating menu brands:', brands.length)
    return translateBrandsList(brands)
  }

  const updateBreadcrumbs = (breadcrumbs) => {
    if (!breadcrumbs || !Array.isArray(breadcrumbs)) {
      return breadcrumbs
    }

    const currentLocale = getCurrentLocale()

    return breadcrumbs.map(item => {
      if (item.type === 'category') {
        return {
          ...item,
          name: useCategoryTranslations().getTranslatedName(item, currentLocale),
          slug: useCategoryTranslations().getTranslatedSlug(item, currentLocale)
        }
      }

      if (item.type === 'brand') {
        return {
          ...item,
          name: useBrandTranslations().getTranslatedName(item, currentLocale),
          slug: useBrandTranslations().getTranslatedSlug(item, currentLocale)
        }
      }

      if (item.type === 'product') {
        return {
          ...item,
          name: useProductTranslations().getTranslatedName(item, currentLocale),
          slug: useProductTranslations().getTranslatedSlug(item, currentLocale)
        }
      }

      return item
    })
  }

  const updateMetaTags = (metaData) => {
    if (!metaData) return metaData

    const currentLocale = getCurrentLocale()

    if (metaData.type === 'category' && metaData.category) {
      return {
        ...metaData,
        title: useCategoryTranslations().getTranslatedName(metaData.category, currentLocale),
        description: useCategoryTranslations().getTranslatedDescription(metaData.category, currentLocale)
      }
    }

    if (metaData.type === 'brand' && metaData.brand) {
      return {
        ...metaData,
        title: useBrandTranslations().getTranslatedName(metaData.brand, currentLocale),
        description: useBrandTranslations().getTranslatedDescription(metaData.brand, currentLocale)
      }
    }

    if (metaData.type === 'product' && metaData.product) {
      return {
        ...metaData,
        title: useProductTranslations().getTranslatedName(metaData.product, currentLocale),
        description: useProductTranslations().getTranslatedDescription(metaData.product, currentLocale)
      }
    }

    return metaData
  }

  const updateAllNavigation = () => {
    console.log('🧭 Updating all navigation elements...')

    updateMenu()

    window.dispatchEvent(new CustomEvent('navigation-update', {
      detail: {
        locale: getCurrentLocale(),
        timestamp: Date.now()
      }
    }))
  }

  return {
    handleLanguageChange,
    updateMenu,
    translateMenuCategories,
    translateMenuBrands,
    updateBreadcrumbs,
    updateMetaTags,
    updateAllNavigation,
  }
}
