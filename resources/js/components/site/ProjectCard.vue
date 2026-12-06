<script setup>
import { ArrowUpRight, Images } from 'lucide-vue-next';
// v3 card: photo with category chip + photo count, caption underneath. Gentle hover (no big zoom).
defineProps({ project: Object, tall: Boolean, eager: Boolean, index: Number });
</script>

<template>
    <RouterLink :to="`/portfolio/${project.slug}`" class="group block">
        <div class="relative overflow-hidden rounded-2xl bg-surface-2">
            <img v-if="project.cover_url" :src="project.cover_url" :alt="project.title" :loading="eager ? 'eager' : 'lazy'" decoding="async"
                 :class="['w-full object-cover transition duration-700 group-hover:scale-[1.03]', tall ? 'aspect-[4/5]' : 'aspect-[4/3]']" />
            <span v-if="project.category" class="absolute top-3 left-3 rounded-full bg-white/90 px-3 py-1 text-xs font-medium text-neutral-900 backdrop-blur">{{ project.category.name }}</span>
            <span v-if="project.images_count" class="absolute right-3 bottom-3 inline-flex items-center gap-1 rounded-full bg-black/55 px-2.5 py-1 text-xs text-white backdrop-blur">
                <Images class="size-3.5" /> {{ $n(project.images_count) }}
            </span>
        </div>
        <div class="mt-4 flex items-start justify-between gap-3">
            <h3 class="text-lg leading-snug transition group-hover:text-brand">{{ project.title }}</h3>
            <ArrowUpRight class="mt-1 size-5 shrink-0 text-muted transition group-hover:text-brand" />
        </div>
    </RouterLink>
</template>
