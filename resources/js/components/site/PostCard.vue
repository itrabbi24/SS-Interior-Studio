<script setup>
defineProps({ post: Object });
const fmt = (d) => (d ? new Date(d).toLocaleDateString('en-GB', { day: 'numeric', month: 'short', year: 'numeric' }) : '');
</script>

<template>
    <RouterLink :to="`/blog/${post.slug}`" class="group block">
        <div class="aspect-[16/10] overflow-hidden rounded-2xl bg-surface-2">
            <img :src="post.cover_url || `/images/stock/interior-${(post.id % 7) + 1}.webp`" :alt="post.title" loading="lazy" class="size-full object-cover transition duration-700 group-hover:scale-105" />
            <!-- v4: stock photo fallback replaces this text placeholder (kept, disabled) -->
            <div v-if="false" class="grid size-full place-items-center bg-gradient-to-br from-brand/15 via-surface-2 to-gold/20 p-8">
                <span class="text-center font-display text-2xl text-ink/50">{{ post.title }}</span>
            </div>
        </div>
        <p class="mt-5 text-xs font-semibold tracking-[0.2em] text-gold uppercase">{{ post.category?.name || 'Journal' }} · {{ fmt(post.published_at) }}</p>
        <h3 class="mt-2 text-2xl leading-snug transition group-hover:text-brand">{{ post.title }}</h3>
        <p v-if="post.excerpt" class="mt-2 line-clamp-2 text-sm text-muted">{{ post.excerpt }}</p>
    </RouterLink>
</template>
