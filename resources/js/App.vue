<script setup>
import { Toaster } from 'vue-sonner';
import 'vue-sonner/style.css';
import { useTheme } from '@/lib/theme';

const { isDark } = useTheme();
</script>

<template>
    <RouterView />
    <Toaster :theme="isDark ? 'dark' : 'light'" position="top-right" rich-colors close-button />
</template>
