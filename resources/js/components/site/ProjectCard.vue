<script setup>
import { ArrowUpRight } from 'lucide-vue-next';
// v2 card: photo on top, caption row underneath (title · category · photo count) — no text over the image.
defineProps({ project: Object, tall: Boolean, eager: Boolean, index: Number });
const year = (d) => (d ? new Date(d).getFullYear() : '');
</script>

<template>
    <RouterLink :to="`/portfolio/${project.slug}`" class="group block">
        <div class="relative overflow-hidden rounded-[1.25rem] bg-surface-2">
            <img v-if="project.cover_url" :src="project.cover_url" :alt="project.title" :loading="eager ? 'eager' : 'lazy'" decoding="async"
                 :class="['w-full object-cover transition duration-[1.4s] ease-[cubic-bezier(.2,.7,.2,1)] group-hover:scale-[1.04]', tall ? 'aspect-[4/5]' : 'aspect-[4/3]']" />
            <span class="absolute top-4 right-4 grid size-11 scale-75 place-items-center rounded-full bg-paper text-ink opacity-0 transition duration-500 group-hover:scale-100 group-hover:opacity-100">
                <ArrowUpRight class="size-5" />
            </span>
        </div>
        <div class="mt-4 flex items-start justify-between gap-4">
            <div class="min-w-0">
                <h3 class="text-xl leading-tight transition group-hover:text-brand sm:text-2xl">{{ project.title }}</h3>
                <p class="mt-1 text-sm text-muted">{{ project.category?.name }}<template v-if="project.images_count"> · {{ project.images_count }} photos</template></p>
            </div>
            <span class="shrink-0 pt-1 text-xs text-muted tabular-nums">{{ index !== undefined ? String(index + 1).padStart(2, '0') : year(project.completed_at) }}</span>
        </div>
    </RouterLink>
</template>
