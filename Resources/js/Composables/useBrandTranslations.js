import { router } from '@inertiajs/vue3'
import { getCurrentLocale } from '@Ecommerce/i18n.js'

export function useBrandTranslations() {
  const getTranslatedSlug = (brand, locale = null) => {
    if (!brand) {
      console.warn('No brand provided to getTranslatedSlug')
      return ''
    }

    const currentLocale = locale || getCurrentLocale()

    if (currentLocale === 'es') {
      return brand.slug
    }

    const translations = Array.isArray(brand.translations) ? brand.translations : []
    const translation = translations.find(t => t.locale === currentLocale)
    return translation?.slug || brand.slug
  }

  const getTranslatedName = (brand, locale = null) => {
    if (!brand) return ''

    const currentLocale = locale || getCurrentLocale()

    if (currentLocale === 'es') {
      return brand.name
    }

    const translations = Array.isArray(brand.translations) ? brand.translations : []
    const translation = translations.find(t => t.locale === currentLocale)
    return translation?.name || brand.name
  }

  const getTranslatedDescription = (brand, locale = null) => {
    if (!brand) return ''

    const currentLocale = locale || getCurrentLocale()

    if (currentLocale === 'es') {
      return brand.description
    }

    const translations = Array.isArray(brand.translations) ? brand.translations : []
    const translation = translations.find(t => t.locale === currentLocale)
    return translation?.description || brand.description
  }

  const handleLanguageChange = (brand = null) => {
    if (!brand) {
      console.warn('No brand provided to handleLanguageChange')
      return
    }

    const currentLocale = getCurrentLocale()
    const correctSlug = getTranslatedSlug(brand, currentLocale)
    const currentSlug = window.location.pathname.split('/').pop()

    console.log('🔄 Brand language change:', {
      currentLocale,
      correctSlug,
      currentSlug,
      brandId: brand.id
    })

    if (correctSlug && correctSlug !== currentSlug) {
      const newUrl = `/brand/${correctSlug}`

      console.log('📍 Navigating to:', newUrl)

      router.visit(newUrl, {
        preserveState: true,
        preserveScroll: true,
        replace: true
      })
    }
  }

  const navigateToItem = (brand, slug = null) => {
    const currentLocale = getCurrentLocale()
    let targetSlug = slug || getTranslatedSlug(brand, currentLocale)

    router.visit(`/brand/${targetSlug}`, {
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
