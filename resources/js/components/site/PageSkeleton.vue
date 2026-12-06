<script setup>
import Skeleton from './Skeleton.vue';
// Public site: shown while a page's code is still downloading (slow connections). Page data has its own skeletons.
</script>

<template>
    <div role="status" :aria-label="$t('Loading')">
        <section class="border-b border-line bg-surface pt-32 pb-12 sm:pt-36">
            <div class="container-x space-y-4">
                <Skeleton class="h-3 w-28" />
                <Skeleton class="h-12 w-[min(32rem,85%)]" />
                <Skeleton class="h-5 w-[min(36rem,90%)]" />
            </div>
        </section>
        <section class="container-x grid gap-6 pt-12 sm:grid-cols-2 lg:grid-cols-3">
            <div v-for="n in 6" :key="n" class="space-y-3"><Skeleton class="aspect-[4/3]" /><Skeleton class="h-5 w-2/3" /><Skeleton class="h-4 w-1/3" /></div>
        </section>
    </div>
</template>
