<script setup>
defineProps({ eyebrow: String, title: String, text: String, image: String });
</script>

<template>
    <section class="relative overflow-hidden pt-32 pb-14 sm:pt-40 sm:pb-20">
        <div class="pointer-events-none absolute -top-40 -right-40 size-[520px] rounded-full bg-brand/10 blur-3xl"></div>
        <div class="container-x relative">
            <p v-if="eyebrow" class="eyebrow">{{ eyebrow }}</p>
            <h1 class="mt-5 max-w-4xl text-4xl leading-[1.05] sm:text-6xl lg:text-7xl">{{ title }}</h1>
            <p v-if="text" class="mt-6 max-w-2xl text-lg text-muted">{{ text }}</p>
            <slot />
        </div>
    </section>
</template>
