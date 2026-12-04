<script setup>
defineProps({ eyebrow: String, title: String, text: String, center: Boolean });
</script>

<template>
    <div :class="['mb-12 flex flex-col gap-6 md:mb-16', center ? 'items-center text-center' : 'md:flex-row md:items-end md:justify-between']" v-reveal>
        <div :class="center ? 'max-w-2xl' : 'max-w-2xl'">
            <p v-if="eyebrow" class="eyebrow">{{ eyebrow }}</p>
            <h2 class="mt-4 text-3xl leading-tight sm:text-5xl">{{ title }}</h2>
            <p v-if="text" class="mt-4 text-muted">{{ text }}</p>
        </div>
        <slot />
    </div>
</template>
