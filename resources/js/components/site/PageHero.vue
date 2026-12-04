<script setup>
import { emph } from '@/lib/text';
// Inner-page intro. `title` accepts *accent* markup. `count` shows a small index figure on the right.
defineProps({ eyebrow: String, title: String, text: String, count: [String, Number] });
</script>

<template>
    <section class="relative pt-32 pb-12 sm:pt-44 sm:pb-16">
        <div class="container-x">
            <div class="flex items-center justify-between border-b border-line pb-5 text-[11px] tracking-[0.22em] text-muted uppercase">
                <span class="eyebrow">{{ eyebrow }}</span>
                <span v-if="count !== undefined">({{ count }})</span>
            </div>
            <div class="mt-10 grid gap-8 lg:grid-cols-12 lg:items-end">
                <h1 class="text-5xl leading-[0.95] sm:text-7xl lg:col-span-8 lg:text-[6.5rem]" v-html="emph(title)"></h1>
                <p v-if="text" class="max-w-md text-lg leading-relaxed text-muted lg:col-span-4 lg:justify-self-end">{{ text }}</p>
            </div>
            <slot />
        </div>
    </section>
</template>
