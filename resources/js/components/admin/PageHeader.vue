<script setup>
defineProps({ title: String, subtitle: String });
</script>

<template>
    <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-3xl sm:text-4xl">{{ title }}</h1>
            <span class="mt-2 block h-[3px] w-14 rounded-full bg-gradient-to-r from-gold to-brand"></span>
            <p v-if="subtitle" class="mt-2.5 max-w-2xl text-sm text-muted">{{ subtitle }}</p>
        </div>
        <div class="flex flex-wrap gap-2"><slot /></div>
    </div>
</template>
