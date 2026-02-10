<template>
    <app>
        <section class="py-6 max-w-screen-2xl mx-auto">
            <swiper :slides-per-view="1" :loop="true" :effect="'fade'" :modules="modules"
                :autoplay="{ delay: 2500, disableOnInteraction: false }" :pagination="{ clickable: true }"
                :navigation="true" class="md:h-ful lg:h-full sm:h-full">
                <swiper-slide v-for="slide in sliders.items" :key="slide.id" class="">
                    <a :href="slide.link || '#'" target="_blank">
                        <img :src="slide.image" class="object-cover w-full h-full md:h-full lg:max-h-full sm:h-full"
                            :alt="slide.title" />
                    </a>
                </swiper-slide>
            </swiper>
        </section>

        <section v-if="recentlyViewedProducts.length > 0" class="my-10 mx-auto max-w-screen-2xl px-4">
            <h2 class="text-2xl font-bold mb-4">{{ t('home.recently_viewed') || t('dashboard.recently_viewed') }}</h2>
            <swiper
                :slides-per-view="1"
                :space-between="10"
                :navigation="true"
                :modules="modules"
                :breakpoints="swiperBreakpoints"
                :autoplay="{ delay: 3000, disableOnInteraction: false }"
                :pagination="{ clickable: true }"
                class="h-full"
            >
                <swiper-slide
                    v-for="product in recentlyViewedProducts"
                    :key="product.id"
                    class="grid grid-cols-2 sm:grid-cols-1 md:grid-cols-3 lg:grid-cols-4 h-full"
                >
                    <div class="mb-2">
                        <ProductCard :product="product" />
                    </div>
                </swiper-slide>
            </swiper>
        </section>

        <section v-for="(section, index) in homeSections" :key="`section-${index}`">
            <section v-if="section.type === 'tag'" class="my-10 mx-auto max-w-screen-2xl px-4">
                <h2 class="text-2xl font-bold mb-4">{{ section.data.name }} </h2>
                <swiper :slides-per-view="1" :space-between="10" :navigation="true" :modules="modules"
                    :breakpoints="swiperBreakpoints"
                    :autoplay="{ delay: 2500, disableOnInteraction: false }" :pagination="{ clickable: true }" class="h-full">
                    <swiper-slide v-for="product in section.data.products" :key="product.id"
                        class="grid grid-cols-2 sm:grid-cols-1 md:grid-cols-3 lg:grid-cols-4 h-full">
                        <div class="mb-2">
                            <ProductCard :product="product" />
                        </div>
                    </swiper-slide>
                </swiper>
            </section>

            <section v-else-if="section.type === 'categories'" class="max-w-screen-xl mx-auto py-8 px-4">
                <h2 class="text-2xl font-bold mb-6">{{ t('home.featured_categories') }}</h2>
                <div class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-6">
                    <div v-for="cat in section.data" :key="cat.id" class="card rounded-lg shadow hover:-translate-y-2 hover:shadow-lg transition p-4 flex flex-col items-center cursor-pointer group"
                         @click="goToCategory(cat)">
                        <div class="mb-3 transition overflow-hidden">
                            <img v-if="cat.image" :src="cat.image" :alt="cat.name" class="object-cover w-full h-full" />
                            <svg v-else xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="10" />
                                <path d="M8 12h8M12 8v8" />
                            </svg>
                        </div>
                        <div class="text-center">
                            <div class="font-semibold text-md mb-1 text-nowrap">{{ getTranslatedCategoryName(cat) }}</div>
                        </div>
                    </div>
                </div>
            </section>
        </section>

    </app>
</template>

<script setup>
import app from '@Ecommerce/Layouts/App.vue';
import ProductCard from '@Ecommerce/Components/ProductCard.vue';
import { Swiper, SwiperSlide } from 'swiper/vue';
import { ref, watch, onMounted } from 'vue';
import { useI18n } from 'vue-i18n';
import { Autoplay, Pagination, Navigation, EffectFade } from 'swiper/modules';
import 'swiper/css/pagination';
import 'swiper/css/navigation';
import 'swiper/css/autoplay';
import 'swiper/css/effect-fade';
import 'swiper/css';
import { useTranslations } from '@Ecommerce/Composables/useTranslations';
import { useCategoryTranslations } from '@Ecommerce/Composables/useCategoryTranslations';
import { useRecentlyViewed } from '@Ecommerce/Composables/useRecentlyViewed.js';

const props = defineProps({
    sliders: Object,
    home_sections: Array,
    currentLocale: String
});

const { t } = useI18n();
const { navigateToItem } = useTranslations();
const { getTranslatedName: getTranslatedCategoryName } = useCategoryTranslations();
const { getRecentlyViewed } = useRecentlyViewed();

const modules = [Autoplay, Pagination, Navigation, EffectFade];

const swiperBreakpoints = {
    '640': {
        slidesPerView: 2,
        spaceBetween: 20,
    },
    '768': {
        slidesPerView: 4,
        spaceBetween: 40,
    },
    '1024': {
        slidesPerView: 5,
        spaceBetween: 50,
    },
};

const homeSections = ref(props.home_sections ?? []);
const recentlyViewedProducts = ref([]);

watch(() => props.home_sections, (newVal) => {
    homeSections.value = newVal ?? [];
}, { immediate: true });

onMounted(() => {
    recentlyViewedProducts.value = getRecentlyViewed(12);
});

const goToCategory = (category) => {
    navigateToItem(category, 'category');
};


</script>

<style lang="css" scoped>

</style>
