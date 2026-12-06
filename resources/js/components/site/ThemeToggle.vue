<script setup>
import { Sun, Moon } from 'lucide-vue-next';
import { useTheme } from '@/lib/theme';

const theme = useTheme();
</script>

<template>
    <button type="button" @click="theme.toggle()" :aria-label="theme.isDark.value ? $t('Switch to light mode') : $t('Switch to dark mode')"
            class="relative grid size-10 place-items-center overflow-hidden rounded-full border border-line transition hover:border-ink">
        <Transition enter-from-class="rotate-90 opacity-0" leave-to-class="-rotate-90 opacity-0"
                    enter-active-class="transition duration-300" leave-active-class="transition duration-300 absolute">
            <Moon v-if="!theme.isDark.value" class="size-[18px]" key="m" />
            <Sun v-else class="size-[18px]" key="s" />
        </Transition>
    </button>
</template>
