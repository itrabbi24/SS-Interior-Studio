<script setup>
import { computed } from 'vue';
import { useRoute } from 'vue-router';
import Skeleton from '@/components/site/Skeleton.vue';
// Shown by AdminLayout until the page's first API data has arrived (lib/loading.js). Shape follows the route.
const route = useRoute();
const kind = computed(() => {
    const p = route.path;
    if (p === '/admin') return 'dashboard';
    if (/\/(projects|posts)\/[^/]+$/.test(p) || /settings|profile/.test(p)) return 'form';
    if (/projects$|slides$/.test(p)) return 'cards';
    return 'list';
});
</script>

<template>
    <div class="space-y-6" role="status" :aria-label="$t('Loading')">
        <div class="flex items-end justify-between gap-4">
            <div class="space-y-3"><Skeleton class="h-8 w-48" /><Skeleton class="h-4 w-72 max-w-[60vw]" /></div>
            <Skeleton class="h-10 w-32 !rounded-full" />
        </div>

        <template v-if="kind === 'dashboard'">
            <div class="grid grid-cols-2 gap-4 lg:grid-cols-4"><Skeleton v-for="n in 4" :key="n" class="h-28" /></div>
            <div class="grid gap-4 lg:grid-cols-2"><Skeleton v-for="n in 2" :key="n" class="h-72" /></div>
        </template>

        <div v-else-if="kind === 'cards'" class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
            <div v-for="n in 6" :key="n" class="card overflow-hidden"><Skeleton class="aspect-[4/3] !rounded-none" /><div class="space-y-2 p-4"><Skeleton class="h-5 w-3/4" /><Skeleton class="h-4 w-1/2" /></div></div>
        </div>

        <div v-else-if="kind === 'form'" class="grid gap-6 lg:grid-cols-3">
            <div class="card space-y-5 p-6 lg:col-span-2">
                <div v-for="n in 5" :key="n" class="space-y-2"><Skeleton class="h-3 w-24" /><Skeleton class="h-11" /></div>
                <Skeleton class="h-40" />
            </div>
            <div class="card space-y-4 p-6"><Skeleton class="aspect-[4/3]" /><Skeleton class="h-11" /><Skeleton class="h-11" /></div>
        </div>

        <div v-else class="card divide-y divide-line">
            <div v-for="n in 7" :key="n" class="flex items-center gap-4 p-4">
                <Skeleton class="size-12 shrink-0 !rounded-xl" />
                <div class="flex-1 space-y-2"><Skeleton class="h-4 w-1/3" /><Skeleton class="h-3 w-1/2" /></div>
                <Skeleton class="h-8 w-20 !rounded-full" />
            </div>
        </div>
    </div>
</template>
