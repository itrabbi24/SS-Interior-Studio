<script setup>
import { ref, onMounted, onBeforeUnmount, watch } from 'vue';
import flatpickr from 'flatpickr';
import 'flatpickr/dist/flatpickr.min.css';
import { Bangla } from 'flatpickr/dist/l10n/bn.js';
import { locale } from '@/lib/i18n';
import { CalendarDays, X } from 'lucide-vue-next';

/*
 * Flatpickr wrapper. v-model keeps the same formats the API already uses:
 * date -> "Y-m-d", time -> "Y-m-d\TH:i" (same as the old datetime-local input).
 * The visible input shows a friendly format (e.g. "5 Dec 2026, 3:30 PM").
 */
const props = defineProps({ modelValue: { type: String, default: null }, time: Boolean, placeholder: { type: String, default: 'Pick a date' } });
const emit = defineEmits(['update:modelValue']);
const el = ref(null);
let fp;
const norm = (v) => (v ? String(v).slice(0, props.time ? 16 : 10) : null); // API may send full ISO strings

onMounted(() => {
    fp = flatpickr(el.value, {
        enableTime: props.time,
        dateFormat: props.time ? 'Y-m-d\\TH:i' : 'Y-m-d',
        altInput: true,
        altInputClass: 'input pl-10 cursor-pointer',
        altFormat: props.time ? 'j M Y, h:i K' : 'j M Y',
        defaultDate: norm(props.modelValue),
        disableMobile: true,
        locale: locale.value === 'bn' ? Bangla : 'default', // month/day names in Bangla
        onChange: (_, str) => emit('update:modelValue', str || null),
    });
});
watch(() => props.modelValue, (v) => { if (fp && norm(v) !== fp.input.value) fp.setDate(norm(v), false); });
onBeforeUnmount(() => fp?.destroy());
const clear = () => { fp?.clear(); emit('update:modelValue', null); };
</script>

<template>
    <div class="relative">
        <CalendarDays class="pointer-events-none absolute top-1/2 left-3.5 z-10 size-4 -translate-y-1/2 text-muted" />
        <input ref="el" type="text" :placeholder="$t(placeholder)" class="input" />
        <button v-if="modelValue" type="button" @click="clear" class="absolute top-1/2 right-3 z-10 -translate-y-1/2 text-muted hover:text-ink" :aria-label="$t('Clear date')"><X class="size-4" /></button>
    </div>
</template>

<style>
/* Theme flatpickr with the site's CSS variables (light + dark) */
.flatpickr-calendar { background: var(--color-surface, #fff); border: 1px solid var(--color-line, #e5e5e5); border-radius: 14px; box-shadow: 0 20px 40px -12px rgb(0 0 0 / .35); font-family: inherit; }
.flatpickr-calendar.arrowTop::before, .flatpickr-calendar.arrowTop::after { display: none; }
.flatpickr-months .flatpickr-month, .flatpickr-current-month input.cur-year, .flatpickr-current-month .flatpickr-monthDropdown-months,
span.flatpickr-weekday, .flatpickr-day, .flatpickr-time input, .flatpickr-time .flatpickr-am-pm, .flatpickr-time .flatpickr-time-separator { color: var(--color-ink, #111); fill: var(--color-ink, #111); }
.flatpickr-months .flatpickr-prev-month svg, .flatpickr-months .flatpickr-next-month svg { fill: var(--color-ink, #111); }
.flatpickr-current-month .flatpickr-monthDropdown-months { background: transparent; }
.flatpickr-current-month .flatpickr-monthDropdown-months option { background: var(--color-surface, #fff); }
span.flatpickr-weekday { opacity: .55; font-weight: 500; }
.flatpickr-day { border-radius: 10px; }
.flatpickr-day:hover, .flatpickr-day:focus { background: var(--color-surface-2, #f2f2f2); border-color: transparent; }
.flatpickr-day.today { border-color: var(--color-gold, #c49a5a); }
.flatpickr-day.selected, .flatpickr-day.selected:hover { background: var(--color-brand, #1f4d47); border-color: var(--color-brand, #1f4d47); color: #fff; }
.flatpickr-day.prevMonthDay, .flatpickr-day.nextMonthDay, .flatpickr-day.flatpickr-disabled { opacity: .35; }
.flatpickr-time { border-top-color: var(--color-line, #e5e5e5) !important; }
.flatpickr-time input:hover, .flatpickr-time .flatpickr-am-pm:hover, .flatpickr-time input:focus { background: var(--color-surface-2, #f2f2f2); }
</style>
