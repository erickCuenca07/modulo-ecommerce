import { router } from '@inertiajs/vue3'
import { getCurrentLocale } from '@Ecommerce/i18n.js'

export function useProductTranslations() {
  const getTranslatedSlug = (product, locale = null) => {
    if (!product) {
      console.warn('No product provided to getTranslatedSlug')
      return ''
    }

    const currentLocale = locale || getCurrentLocale()

    if (currentLocale === 'es') {
      return product.slug
    }
    const translations = Array.isArray(product.translations) ? product.translations : []
    const translation = translations.find(t => t.locale === currentLocale)
    return translation?.slug || product.slug
  }

  const getTranslatedName = (product, locale = null) => {
    if (!product) return ''

    const currentLocale = locale || getCurrentLocale()

    if (currentLocale === 'es') {
      return product.name
    }

    const translations = Array.isArray(product.translations) ? product.translations : []
    const translation = translations.find(t => t.locale === currentLocale)
    return translation?.name || product.name
  }

  const getTranslatedDescription = (product, locale = null) => {
    if (!product) return ''

    const currentLocale = locale || getCurrentLocale()

    if (currentLocale === 'es') {
      return product.description
    }

    const translations = Array.isArray(product.translations) ? product.translations : []
    const translation = translations.find(t => t.locale === currentLocale)
    return translation?.description || product.description
  }

  const handleLanguageChange = (product = null) => {
    if (!product) {
      console.warn('No product provided to handleLanguageChange')
      return
    }

    const currentLocale = getCurrentLocale()
    const correctSlug = getTranslatedSlug(product, currentLocale)
    const currentSlug = window.location.pathname.split('/').pop()

    if (correctSlug && correctSlug !== currentSlug) {
      const newUrl = `/product/${correctSlug}`

      router.visit(newUrl, {
        preserveState: true,
        preserveScroll: true,
        replace: true
      })
    }
  }

  const navigateToItem = (product, slug = null) => {
    const currentLocale = getCurrentLocale()
    let targetSlug = slug || getTranslatedSlug(product, currentLocale)

    router.visit(`/product/${targetSlug}`, {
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
