<script setup>
import { ArrowUpRight, Images } from 'lucide-vue-next';
defineProps({ project: Object, tall: Boolean, eager: Boolean });
</script>

<template>
    <RouterLink :to="`/portfolio/${project.slug}`" class="group relative block overflow-hidden rounded-2xl bg-surface-2">
        <img v-if="project.cover_url" :src="project.cover_url" :alt="project.title" :loading="eager ? 'eager' : 'lazy'" decoding="async"
             :class="['w-full object-cover transition duration-[1.2s] ease-out group-hover:scale-105', tall ? 'aspect-[4/5]' : 'aspect-[4/3]']" />
        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/10 to-transparent opacity-90 transition group-hover:opacity-100"></div>
        <div class="absolute inset-x-0 bottom-0 flex items-end justify-between gap-4 p-5 text-white sm:p-6">
            <div>
                <p v-if="project.category" class="text-[11px] font-semibold tracking-[0.2em] text-white/70 uppercase">{{ project.category.name }}</p>
                <h3 class="mt-1 text-xl leading-snug sm:text-2xl">{{ project.title }}</h3>
                <p v-if="project.images_count" class="mt-2 inline-flex items-center gap-1.5 text-xs text-white/70"><Images class="size-3.5" /> {{ project.images_count }} photos</p>
            </div>
            <span class="grid size-11 shrink-0 translate-y-2 place-items-center rounded-full bg-white text-black opacity-0 transition duration-500 group-hover:translate-y-0 group-hover:opacity-100">
                <ArrowUpRight class="size-5" />
            </span>
        </div>
    </RouterLink>
</template>
