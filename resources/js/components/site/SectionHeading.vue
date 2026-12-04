<script setup>
import { emph } from '@/lib/text';
// Section header: small index label row with a hairline, then a large heading. `title` accepts *accent* markup.
defineProps({ index: String, eyebrow: String, title: String, text: String, center: Boolean });
</script>

<template>
    <div class="mb-12 md:mb-16" v-reveal>
        <div class="flex items-center gap-4 text-[11px] tracking-[0.22em] text-muted uppercase">
            <span v-if="index" class="font-medium text-ink">({{ index }})</span>
            <span>{{ eyebrow }}</span>
            <span class="h-px flex-1 bg-line"></span>
        </div>
        <div :class="['mt-8 flex flex-col gap-6', center ? 'items-center text-center' : 'items-start lg:flex-row lg:items-end lg:justify-between']">
            <div class="max-w-3xl">
                <h2 class="text-4xl leading-[1] sm:text-6xl" v-html="emph(title)"></h2>
                <p v-if="text" class="mt-5 max-w-xl text-muted">{{ text }}</p>
            </div>
            <slot />
        </div>
    </div>
</template>
