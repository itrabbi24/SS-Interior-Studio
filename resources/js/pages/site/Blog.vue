<script setup>
import { t } from '@/lib/i18n';
import { ref, watch } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import api from '@/lib/api';
import { useSeo } from '@/lib/seo';
import PageHero from '@/components/site/PageHero.vue';
import PostCard from '@/components/site/PostCard.vue';
import Skeleton from '@/components/site/Skeleton.vue';

useSeo(() => ({ title: t('Journal'), description: t('Interior design ideas, project stories and tips from SS Interior Studio.') }));
const route = useRoute();
const router = useRouter();
const data = ref(null);
watch(() => [route.query.category, route.query.page], async () => {
    data.value = (await api.get('/posts', { params: { category: route.query.category, page: route.query.page } })).data;
}, { immediate: true });
const go = (q) => { router.push({ query: { ...route.query, ...q } }); scrollTo({ top: 0, behavior: 'smooth' }); };
const chip = (a) => ['rounded-full px-5 py-2 text-sm', a ? 'bg-ink text-paper' : 'border border-line hover:border-ink'];
</script>

<template>
    <PageHero :eyebrow="$t('Journal')" :title="$t('Field *notes* from the studio')" :text="$t('Notes from our studio and sites — to help you plan a better space.')" />
    <section class="deco-glow container-x pt-12">
        <div v-if="data?.categories.length > 1" class="mb-10 flex flex-wrap gap-2">
            <button @click="go({ category: undefined, page: undefined })" :class="chip(!route.query.category)">{{ $t("All") }}</button>
            <button v-for="c in data.categories" :key="c.id" @click="go({ category: c.slug, page: undefined })" :class="chip(route.query.category === c.slug)">{{ c.name }}</button>
        </div>
        <div v-if="data" class="grid gap-x-8 gap-y-14 md:grid-cols-2 lg:grid-cols-3">
            <div v-for="(p, k) in data.posts.data" :key="p.id" v-reveal="(k % 3) * 80"><PostCard :post="p" /></div>
            <p v-if="!data.posts.data.length" class="col-span-full py-16 text-center text-muted">{{ $t("No articles yet — check back soon.") }}</p>
        </div>
        <div v-else class="grid gap-8 md:grid-cols-3"><Skeleton v-for="n in 3" :key="n" class="aspect-[16/10]" /></div>
        <nav v-if="data?.posts.last_page > 1" class="mt-14 flex justify-center gap-2" :aria-label="$t('Pagination')">
            <button v-for="n in data.posts.last_page" :key="n" @click="go({ page: n })"
                    :class="['size-10 rounded-full text-sm', n === data.posts.current_page ? 'bg-ink text-paper' : 'border border-line']">{{ n }}</button>
        </nav>
    </section>
</template>
