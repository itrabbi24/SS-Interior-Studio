<script setup>
const model = defineModel({ type: Boolean, default: false });
defineProps({ label: String, hint: String });
</script>

<template>
    <label class="flex cursor-pointer items-center justify-between gap-4 rounded-xl border border-line bg-surface px-4 py-3">
        <span><span class="block text-sm font-medium">{{ label }}</span><span v-if="hint" class="block text-xs text-muted">{{ hint }}</span></span>
        <button type="button" role="switch" :aria-checked="model" @click="model = !model"
                :class="['relative h-6 w-11 shrink-0 rounded-full transition', model ? 'bg-brand' : 'bg-line']">
            <span :class="['absolute top-0.5 left-0.5 size-5 rounded-full bg-white shadow transition', model ? 'translate-x-5' : '']"></span>
        </button>
    </label>
</template>
