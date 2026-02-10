import { getCurrentLocale } from '@Ecommerce/i18n.js'

export function useTagTranslations() {
  const getTranslatedName = (tag, locale = null) => {
    if (!tag) return ''

    const currentLocale = locale || getCurrentLocale()
    
    if (currentLocale === 'es') {
      return tag.name
    }

    const translations = Array.isArray(tag.translations) ? tag.translations : []

    const translation = translations.find(t => t.locale === currentLocale)

    return translation?.name || tag.name
  }

  return {
    getTranslatedName,
  }
}
