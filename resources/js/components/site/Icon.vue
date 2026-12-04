<script setup>
import { computed } from 'vue';
import { ICONS } from '@/lib/icons';

const props = defineProps({ name: { type: String, default: 'sparkles' } });
const comp = computed(() => ICONS[props.name] || ICONS.sparkles);
</script>

<template><component :is="comp" /></template>
