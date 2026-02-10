import { defineStore } from 'pinia'

export const useCategoriesStore = defineStore('categories', {
    state: () => ({
        categories: [],
        isLoading: false,
        error: null,
        lastFetched: null,
        cacheExpiry: 3600000
    }),

    getters: {
        hasCategories: (state) => state.categories.length > 0,
        isCacheValid: (state) => {
            if (!state.lastFetched) return false
            return Date.now() - state.lastFetched < state.cacheExpiry
        }
    },

    actions: {
        async fetchCategories(force = false) {
            if (this.hasCategories && this.isCacheValid && !force) {
                return this.categories
            }

            try {
                this.isLoading = true
                this.error = null

                const response = await fetch('/api/categories')

                if (!response.ok) {
                    throw new Error('Error al cargar categorías')
                }

                const data = await response.json()

                this.categories = data
                this.lastFetched = Date.now()
                this.error = null

                return data
            } catch (err) {
                this.error = err.message
                throw err
            } finally {
                this.isLoading = false
            }
        },

        clearCache() {
            this.categories = []
            this.lastFetched = null
            this.error = null
        },

        getCategoryById(id) {
            return this.categories.find(cat => cat.id === id)
        },

        getCategoryBySlug(slug) {
            return this.categories.find(cat => cat.slug === slug)
        }
    }
})
