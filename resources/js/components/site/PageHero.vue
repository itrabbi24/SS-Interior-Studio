<script setup>
import { emph } from '@/lib/text';
// Inner-page intro (v3: calmer sizes). `title` accepts *accent* markup.
defineProps({ eyebrow: String, title: String, text: String, count: [String, Number] });
</script>

<template>
    <section class="relative overflow-hidden border-b border-line bg-surface pt-32 pb-12 sm:pt-36 sm:pb-14"><div class="pointer-events-none absolute -top-32 -right-24 size-96 rounded-full bg-gold/10 blur-3xl"></div>
        <div class="container-x relative rise rise-1">
            <p class="text-xs font-semibold tracking-[0.2em] text-gold uppercase">
                {{ eyebrow }}<span v-if="count !== undefined" class="ml-2 text-muted">· {{ count }}</span>
            </p>
            <h1 class="mt-3 max-w-3xl text-4xl leading-tight sm:text-5xl" v-html="emph(title)"></h1>
            <p v-if="text" class="mt-4 max-w-2xl text-lg leading-relaxed text-muted">{{ text }}</p>
            <slot />
        </div>
    </section>
</template>
