<script setup>
import { ref, onMounted, computed } from 'vue';
import api from '@/lib/api';
import { useSeo } from '@/lib/seo';
import { useSite } from '@/stores/site';
import PageHero from '@/components/site/PageHero.vue';
import TeamCard from '@/components/site/TeamCard.vue';
import Skeleton from '@/components/site/Skeleton.vue';
import CtaBand from '@/components/site/CtaBand.vue';

useSeo({ title: 'Our Team', description: 'Meet the architects, engineers and craftsmen behind SS Interior Studio.' });
const site = useSite();
const departments = ref(null);
const layout = computed(() => site.settings.appearance?.team_layout || 'cards');
const gridFor = (k) => {
    if (layout.value === 'minimal') return 'grid gap-x-10 sm:grid-cols-2 lg:grid-cols-3';
    if (layout.value === 'circle') return 'grid grid-cols-2 gap-x-6 gap-y-12 md:grid-cols-3 lg:grid-cols-4';
    return k === 0 ? 'grid gap-5 sm:grid-cols-2 lg:grid-cols-3' : 'grid grid-cols-2 gap-4 sm:gap-5 md:grid-cols-3 lg:grid-cols-4';
};
onMounted(async () => (departments.value = (await api.get('/team')).data));
</script>

<template>
    <PageHero eyebrow="Our team" title="The people behind every space" text="Architects, engineers, managers and master craftsmen — one in-house team from first sketch to final coat of paint." />
    <section class="container-x space-y-20">
        <template v-if="departments">
            <div v-for="(d, k) in departments" :key="d.id">
                <div class="mb-8 flex items-center gap-5" v-reveal>
                    <h2 class="text-3xl sm:text-4xl">{{ d.name }}</h2>
                    <span class="h-px flex-1 bg-line"></span>
                    <span class="text-sm text-muted">{{ d.members.length }}</span>
                </div>
                <div :class="gridFor(k)">
                    <div v-for="(m, i) in d.members" :key="m.id" v-reveal="(i % 4) * 70"><TeamCard :member="m" :layout="layout" :large="k === 0" /></div>
                </div>
            </div>
        </template>
        <div v-else class="grid grid-cols-2 gap-5 lg:grid-cols-4"><Skeleton v-for="n in 8" :key="n" class="aspect-[3/4]" /></div>
    </section>
    <CtaBand />
</template>
