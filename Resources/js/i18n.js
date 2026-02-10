import { createI18n } from 'vue-i18n'
import es from './lang/es.json'
import en from './lang/en.json'
import de from './lang/de.json'

const getDefaultLocale = () => {
  const savedLocale = localStorage.getItem('locale')
  if (savedLocale && ['es', 'en', 'de'].includes(savedLocale)) {
    return savedLocale
  }

  const browserLocale = navigator.language.split('-')[0]
  if (['es', 'en', 'de'].includes(browserLocale)) {
    return browserLocale
  }

  return 'es'
}

const i18n = createI18n({
  legacy: false,
  locale: getDefaultLocale(),
  fallbackLocale: 'es',
  messages: {
    es,
    en,
    de
  },
  missingWarn: false,
  fallbackWarn: false
})

export const changeLocale = (locale) => {
  if (['es', 'en', 'de'].includes(locale)) {
    i18n.global.locale.value = locale
    localStorage.setItem('locale', locale)

  }
}

export const getCurrentLocale = () => {
  return i18n.global.locale.value
}

export const getAvailableLocales = () => {
  return [
    { code: 'es', name: 'Español', flag: '🇪🇸' },
    { code: 'en', name: 'English', flag: '🇺🇸' },
    { code: 'de', name: 'Deutsch', flag: '🇩🇪' }
  ]
}

export default i18n
