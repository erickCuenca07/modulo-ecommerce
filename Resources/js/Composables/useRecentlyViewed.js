import { ref, computed } from 'vue';

const STORAGE_KEY = 'recently_viewed_products';
const MAX_ITEMS = 12; // Máximo de productos a guardar

export function useRecentlyViewed() {
    const recentlyViewed = ref([]);

    const loadRecentlyViewed = () => {
        try {
            const stored = localStorage.getItem(STORAGE_KEY);
            if (stored) {
                recentlyViewed.value = JSON.parse(stored);
            }
        } catch (error) {
            console.error('Error loading recently viewed products:', error);
            recentlyViewed.value = [];
        }
    };

    const saveRecentlyViewed = () => {
        try {
            localStorage.setItem(STORAGE_KEY, JSON.stringify(recentlyViewed.value));
        } catch (error) {
            console.error('Error saving recently viewed products:', error);
        }
    };

    const addProduct = (product) => {
        if (!product || !product.id) return;

        recentlyViewed.value = recentlyViewed.value.filter(
            item => item.id !== product.id
        );

        recentlyViewed.value.unshift({
            id: product.id,
            name: product.name,
            slug: product.slug,
            image: product.image,
            price: product.price,
            tags: product.tags,
            viewedAt: new Date().toISOString()
        });
        
        if (recentlyViewed.value.length > MAX_ITEMS) {
            recentlyViewed.value = recentlyViewed.value.slice(0, MAX_ITEMS);
        }

        saveRecentlyViewed();
    };

    const getRecentlyViewed = (limit = MAX_ITEMS) => {
        return recentlyViewed.value.slice(0, limit);
    };

    const clearRecentlyViewed = () => {
        recentlyViewed.value = [];
        localStorage.removeItem(STORAGE_KEY);
    };

    const count = computed(() => recentlyViewed.value.length);

    loadRecentlyViewed();

    return {
        recentlyViewed: computed(() => recentlyViewed.value),
        count,
        addProduct,
        getRecentlyViewed,
        clearRecentlyViewed,
        loadRecentlyViewed
    };
}
