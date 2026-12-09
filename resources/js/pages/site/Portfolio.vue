<script setup>
import { t } from '@/lib/i18n';
import { ref, watch, computed } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import api from '@/lib/api';
import { useSeo } from '@/lib/seo';
import { useSite } from '@/stores/site';
import PageHero from '@/components/site/PageHero.vue';
import ProjectCard from '@/components/site/ProjectCard.vue';
import Skeleton from '@/components/site/Skeleton.vue';
import CtaBand from '@/components/site/CtaBand.vue';

useSeo(() => ({ title: t('Portfolio'), description: t('Explore completed residential, office, restaurant, rooftop and showroom interior projects by SS Interior Studio.') }));
const route = useRoute();
const router = useRouter();
const site = useSite();
const categories = ref([]);
const projects = ref([]);
const meta = ref(null);
const loading = ref(true);
const masonry = computed(() => (site.settings.appearance?.portfolio_layout || 'masonry') === 'masonry');

async function load(append = false) {
    loading.value = true;
    const page = append ? meta.value.current_page + 1 : 1;
    try {
        const { data } = await api.get('/projects', { params: { category: route.query.category, page } });
        categories.value = data.categories;
        projects.value = append ? [...projects.value, ...data.projects.data] : data.projects.data;
        meta.value = data.projects;
    } finally { loading.value = false; }
}
watch(() => route.query.category, () => load(), { immediate: true });
const filter = (slug) => router.replace({ query: slug ? { category: slug } : {} });
const chip = (active) => ['shrink-0 rounded-full px-5 py-2 text-sm font-medium transition', active ? 'bg-ink text-paper' : 'border border-line hover:border-ink'];
</script>

<template>
    <PageHero :eyebrow="$t('Portfolio')" :title="$t('Selected *work*')" :text="$t('Homes, offices, restaurants, rooftops and showrooms — browse real projects designed and built by our team.')" />
    <section class="deco-grid container-x pt-12">
        <div class="sticky top-[60px] z-30 -mx-5 mb-10 flex gap-2 overflow-x-auto bg-paper/85 px-5 py-3 backdrop-blur-xl [scrollbar-width:none] sm:mx-0 sm:flex-wrap sm:px-0">
            <button @click="filter(null)" :class="chip(!route.query.category)">{{ $t("All work") }}</button>
            <button v-for="c in categories" :key="c.id" @click="filter(c.slug)" :class="chip(route.query.category === c.slug)">{{ c.name }}</button>
        </div>

        <div v-if="projects.length" :class="masonry ? 'columns-1 gap-5 sm:columns-2 lg:columns-3 [&>*]:mb-5 [&>*]:break-inside-avoid' : 'grid gap-5 sm:grid-cols-2 lg:grid-cols-3'">
            <div v-for="(p, k) in projects" :key="p.id" v-reveal="(k % 3) * 80">
                <ProjectCard :project="p" :tall="masonry && k % 3 === 1" :eager="k < 3" :index="k" />
            </div>
        </div>
        <div v-else-if="loading" class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3"><Skeleton v-for="n in 6" :key="n" class="aspect-[4/3]" /></div>
        <p v-else class="py-20 text-center text-muted">{{ $t("No projects in this category yet.") }}</p>

        <div v-if="meta && meta.current_page < meta.last_page" class="mt-12 text-center">
            <button class="btn-ghost" :disabled="loading" :aria-busy="!!(loading)" @click="load(true)">{{ loading ? $t('Loading…') : $t('Load more projects') }}</button>
        </div>
    </section>
    <CtaBand />
</template>
