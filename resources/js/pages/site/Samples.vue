<script setup>
// /work-samples (residential + office rooms) and /materials (material samples) — client request 2026-12-09.
// Each card is a room/material; clicking it opens its photos in the lightbox.
import { t } from '@/lib/i18n';
import { ref, computed, watch } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { Images, ArrowUpRight } from 'lucide-vue-next';
import api from '@/lib/api';
import { useSeo } from '@/lib/seo';
import PageHero from '@/components/site/PageHero.vue';
import Skeleton from '@/components/site/Skeleton.vue';
import Lightbox from '@/components/site/Lightbox.vue';
import CtaBand from '@/components/site/CtaBand.vue';

const route = useRoute();
const router = useRouter();
const materials = computed(() => route.name === 'materials');
useSeo(() => (materials.value
    ? { title: t('Material Samples'), description: t('Laminates, veneers, tiles, fabrics and hardware we use in our interiors.') }
    : { title: t('Work Samples'), description: t('Kitchen cabinets, TV units, bedrooms, dining, washrooms, balconies and office interiors — sample work by SS Interior Studio.') }));

const items = ref(null);
watch(materials, async (m) => {
    items.value = null;
    items.value = (await api.get('/samples', { params: { group: m ? 'material' : 'work' } })).data;
}, { immediate: true });

const TABS = [['residential', 'Residential interior'], ['office', 'Office interior']];
const tab = computed(() => (route.query.type === 'office' ? 'office' : 'residential'));
const shown = computed(() => (items.value || []).filter((s) => materials.value || s.group === tab.value));
const setTab = (k) => router.replace({ query: k === 'office' ? { type: 'office' } : {} });

// Lightbox over the clicked item's photos (cover first if it isn't already in the set).
const photos = ref([]);
const index = ref(-1);
function open(s) {
    const urls = s.image_urls.length ? s.image_urls : [s.cover_url];
    photos.value = urls.map((url, k) => ({ id: k, url, caption: s.title }));
    index.value = 0;
}
</script>

<template>
    <PageHero v-if="materials" :eyebrow="$t('Materials')" :title="$t('Sample of *materials*')" :text="$t('Boards, veneers, tiles, fabrics and fittings we work with — see and feel them at our studio before you decide.')" />
    <PageHero v-else :eyebrow="$t('Work samples')" :title="$t('Ideas for *every room*')" :text="$t('Browse sample work by room — for homes and for offices. Tap a room to see more photos.')" />

    <section class="deco-grid"><div class="container-x py-12 sm:py-16">
        <div v-if="!materials" class="mb-8 flex flex-wrap gap-2">
            <button v-for="[k, label] in TABS" :key="k" @click="setTab(k)"
                    :class="['rounded-full px-5 py-2.5 text-sm font-medium transition', tab === k ? 'bg-ink text-paper' : 'border border-line hover:border-ink']">{{ $t(label) }}</button>
        </div>

        <div v-if="!items" class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3"><Skeleton v-for="n in 6" :key="n" class="aspect-[4/3]" /></div>
        <div v-else-if="shown.length" class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            <button v-for="(s, k) in shown" :key="s.id" type="button" @click="open(s)" v-reveal:img="(k % 3) * 80"
                    class="group relative aspect-[4/3] overflow-hidden rounded-3xl bg-surface-2 text-left">
                <img :src="s.cover_url" :alt="s.title" loading="lazy" class="size-full object-cover transition duration-[1.2s] group-hover:scale-105" />
                <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/10 to-transparent"></div>
                <div class="absolute inset-x-0 bottom-0 flex items-end justify-between gap-3 p-5 text-white">
                    <div>
                        <h2 class="text-2xl">{{ s.title }}</h2>
                        <p v-if="s.description" class="mt-1 line-clamp-2 text-sm text-white/75">{{ s.description }}</p>
                        <p class="mt-2 inline-flex items-center gap-1.5 text-xs text-gold"><Images class="size-3.5" /> {{ $n(Math.max(s.image_urls.length, 1)) }} {{ $t("photos") }}</p>
                    </div>
                    <span class="grid size-10 shrink-0 place-items-center rounded-full bg-white text-ink transition group-hover:rotate-45"><ArrowUpRight class="size-4" /></span>
                </div>
            </button>
        </div>
        <p v-else class="rounded-3xl border border-line bg-surface p-12 text-center text-muted">{{ $t("Photos are coming soon. Visit our studio or contact us to see samples.") }}</p>
    </div></section>

    <Lightbox :images="photos" v-model="index" />
    <CtaBand />
</template>
