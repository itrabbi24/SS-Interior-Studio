<script setup>
import { fmtDate } from '@/lib/i18n';
import { ref, watch } from 'vue';
import { useRoute } from 'vue-router';
import api from '@/lib/api';
import { useSeo, strip } from '@/lib/seo';
import PostCard from '@/components/site/PostCard.vue';
import Skeleton from '@/components/site/Skeleton.vue';
import NotFound from './NotFound.vue';
import CtaBand from '@/components/site/CtaBand.vue';

const route = useRoute();
const data = ref(null);
const missing = ref(false);
useSeo(() => data.value && { title: data.value.post.meta_title || data.value.post.title, description: data.value.post.meta_description || data.value.post.excerpt || strip(data.value.post.body) });
watch(() => route.params.slug, async (slug) => {
    if (!slug) return;
    data.value = null; missing.value = false;
    try { data.value = (await api.get(`/posts/${slug}`)).data; } catch { missing.value = true; }
}, { immediate: true });
const fmt = (d) => fmtDate(d, { day: 'numeric', month: 'long', year: 'numeric' });
const minutes = (html) => Math.max(1, Math.round(strip(html, 100000).split(' ').length / 200));
</script>

<template>
    <NotFound v-if="missing" />
    <article v-else class="deco-glow pt-32 sm:pt-40">
        <div class="container-x max-w-3xl">
            <RouterLink to="/blog" class="text-sm text-muted hover:text-ink">{{ $t("← Journal") }}</RouterLink>
            <template v-if="data">
                <p class="mt-8 text-xs font-semibold tracking-[0.2em] text-gold uppercase">{{ data.post.category?.name }} · {{ fmt(data.post.published_at) }} · {{ $n(minutes(data.post.body)) }} {{ $t("min read") }}</p>
                <h1 class="mt-4 text-4xl leading-tight sm:text-6xl">{{ data.post.title }}</h1>
                <p v-if="data.post.excerpt" class="mt-6 text-xl text-muted">{{ data.post.excerpt }}</p>
            </template>
            <Skeleton v-else class="mt-8 h-40" />
        </div>
        <div v-if="data?.post.cover_url" class="container-x mt-12"><img :src="data.post.cover_url" :alt="data.post.title" class="aspect-[16/9] w-full rounded-3xl object-cover sm:aspect-[21/9]" /></div>
        <div v-if="data" class="container-x mt-12 max-w-3xl">
            <div class="prose-cms text-lg" v-html="data.post.body"></div>
            <div v-if="data.post.tags?.length" class="mt-10 flex flex-wrap gap-2"><span v-for="t in data.post.tags" :key="t" class="rounded-full border border-line px-3 py-1 text-xs text-muted">#{{ t }}</span></div>
        </div>
        <section v-if="data?.related.length" class="deco-glow container-x mt-24">
            <h2 class="mb-8 text-3xl">{{ $t("Keep reading") }}</h2>
            <div class="grid gap-10 md:grid-cols-3"><PostCard v-for="r in data.related" :key="r.id" :post="r" /></div>
        </section>
        <CtaBand />
    </article>
</template>
