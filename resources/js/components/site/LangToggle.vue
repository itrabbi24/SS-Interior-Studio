<script setup>
// EN / বাং switch. Only shown when Settings → General → "Enable Bangla" is on (English is always the default).
import { computed } from 'vue';
import { useSite } from '@/stores/site';
import { LOCALES, locale, setLocale } from '@/lib/i18n';

defineProps({ dark: Boolean });
const site = useSite();
const enabled = computed(() => !!site.settings.general?.enable_bangla);
</script>

<template>
    <div v-if="enabled" :class="['inline-flex h-10 items-center rounded-full border p-1 text-[12px] font-semibold', dark ? 'border-white/20' : 'border-line']" role="group" :aria-label="$t('Language')">
        <button v-for="l in LOCALES" :key="l.code" type="button" @click="setLocale(l.code)" :aria-pressed="locale === l.code" :title="l.label"
                :class="['h-full rounded-full px-2.5 transition', locale === l.code ? (dark ? 'bg-white text-night' : 'bg-ink text-paper') : (dark ? 'text-white/70 hover:text-white' : 'text-muted hover:text-ink')]">
            {{ l.short }}
        </button>
    </div>
</template>
