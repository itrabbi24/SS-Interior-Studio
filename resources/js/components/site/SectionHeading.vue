<script setup>
import { emph } from '@/lib/text';
// v3 section header: small coloured label + moderate heading. `index` kept for compatibility (no longer shown).
defineProps({ index: String, eyebrow: String, title: String, text: String, center: Boolean });
</script>

<template>
    <div :class="['mb-10 flex flex-col gap-5', center ? 'items-center text-center' : 'items-start md:flex-row md:items-end md:justify-between']" v-reveal>
        <div :class="['max-w-2xl', center && 'mx-auto']">
            <p v-if="eyebrow" class="flex items-center gap-3 text-xs font-semibold tracking-[0.2em] text-gold uppercase" :class="center && 'justify-center'"><span class="grow-line"></span>{{ eyebrow }}<span v-if="center" class="grow-line"></span></p>
            <h2 class="mt-3 text-3xl leading-tight sm:text-4xl" v-html="emph(title)"></h2>
            <p v-if="text" class="mt-4 text-muted">{{ text }}</p>
        </div>
        <slot />
    </div>
</template>
