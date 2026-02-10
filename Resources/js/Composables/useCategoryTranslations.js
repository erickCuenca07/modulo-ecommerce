import { router } from '@inertiajs/vue3'
import { getCurrentLocale } from '@Ecommerce/i18n.js'

export function useCategoryTranslations() {
  const getTranslatedSlug = (category, locale = null) => {
    if (!category) {
      console.warn('No category provided to getTranslatedSlug')
      return ''
    }

    const currentLocale = locale || getCurrentLocale()

    if (currentLocale === 'es') {
      return category.slug
    }

    const translations = Array.isArray(category.translations) ? category.translations : []
    const translation = translations.find(t => t.locale === currentLocale)
    return translation?.slug || category.slug
  }

  const getTranslatedName = (category, locale = null) => {
    if (!category) return ''

    const currentLocale = locale || getCurrentLocale()

    if (currentLocale === 'es') {
      return category.name
    }

    const translations = Array.isArray(category.translations) ? category.translations : []
    const translation = translations.find(t => t.locale === currentLocale)
    return translation?.name || category.name
  }

  const getTranslatedDescription = (category, locale = null) => {
    if (!category) return ''

    const currentLocale = locale || getCurrentLocale()

    if (currentLocale === 'es') {
      return category.description
    }

    const translations = Array.isArray(category.translations) ? category.translations : []
    const translation = translations.find(t => t.locale === currentLocale)
    return translation?.description || category.description
  }

  const handleLanguageChange = (category = null) => {
    if (!category) {
      console.warn('No category provided to handleLanguageChange')
      return
    }

    const currentLocale = getCurrentLocale()
    const correctSlug = getTranslatedSlug(category, currentLocale)
    const currentSlug = window.location.pathname.split('/').pop()

    console.log('🔄 Category language change:', {
      currentLocale,
      correctSlug,
      currentSlug,
      categoryId: category.id
    })

    if (correctSlug && correctSlug !== currentSlug) {
      const newUrl = `/category/${correctSlug}`

      router.visit(newUrl, {
        preserveState: true,
        preserveScroll: true,
        replace: true
      })
    }
  }

  const navigateToItem = (category, slug = null) => {
    const currentLocale = getCurrentLocale()
    let targetSlug = slug || getTranslatedSlug(category, currentLocale)

    router.visit(`/category/${targetSlug}`, {
      preserveState: false,
      preserveScroll: false,
      replace: false
    })
  }

  return {
    getTranslatedSlug,
    getTranslatedName,
    getTranslatedDescription,
    handleLanguageChange,
    navigateToItem,
  }
}
