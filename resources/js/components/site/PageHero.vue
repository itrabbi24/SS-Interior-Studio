<script setup>
import { emph } from '@/lib/text';
// Inner-page intro (v3: calmer sizes). `title` accepts *accent* markup.
const props = defineProps({ eyebrow: String, title: String, text: String, count: [String, Number], image: String });
// Decorative free stock photo (public/images/stock, Unsplash licence) picked per page unless one is passed.
const bg = props.image || `/images/stock/interior-${[...(props.eyebrow || '')].reduce((a, ch) => a + ch.charCodeAt(0), 0) % 7 + 1}.webp`;
</script>

<template>
    <section class="relative overflow-hidden border-b border-line bg-surface pt-32 pb-12 sm:pt-36 sm:pb-14"><div class="pointer-events-none absolute -top-32 -right-24 size-96 rounded-full bg-gold/10 blur-3xl"></div>
        <div class="pointer-events-none absolute inset-y-0 right-0 hidden w-[42%] lg:block">
            <img :src="bg" alt="" class="kenburns size-full object-cover" />
            <div class="absolute inset-0 bg-gradient-to-r from-surface via-surface/40 to-transparent"></div>
        </div>
        <div class="container-x relative rise rise-1">
            <p class="text-xs font-semibold tracking-[0.2em] text-gold uppercase">
                {{ eyebrow }}<span v-if="count !== undefined" class="ml-2 text-muted">· {{ count }}</span>
            </p>
            <h1 class="mt-3 max-w-2xl text-4xl leading-tight sm:text-5xl" v-html="emph(title)"></h1>
            <p v-if="text" class="mt-4 max-w-xl text-lg leading-relaxed text-muted">{{ text }}</p>
            <slot />
        </div>
    </section>
</template>
