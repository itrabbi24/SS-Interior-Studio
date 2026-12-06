<script setup>
import { ref, onMounted, onBeforeUnmount } from 'vue';
// Counts up from 0 when it scrolls into view. Keeps any suffix/prefix text ("250+", "25+").
const props = defineProps({ value: [String, Number] });
const el = ref(null);
// Bangla digits (২৫০+) are read as numbers too; output goes back through $n() for the current language.
const raw = String(props.value ?? '').replace(/[০-৯]/g, (d) => '০১২৩৪৫৬৭৮৯'.indexOf(d));
const m = raw.match(/^(\D*)(\d+)(.*)$/);
const shown = ref(m ? `${m[1]}0${m[3]}` : raw);
let io;
onMounted(() => {
    if (!m || !('IntersectionObserver' in window)) return (shown.value = raw);
    const target = +m[2];
    const start = target > 1000 ? target - 30 : 0; // years count from a nearby value
    io = new IntersectionObserver(([e]) => {
        if (!e.isIntersecting) return;
        io.disconnect();
        const t0 = performance.now();
        const step = (t) => {
            const p = Math.min(1, (t - t0) / 1600);
            shown.value = `${m[1]}${Math.round(start + (target - start) * (1 - Math.pow(1 - p, 3)))}${m[3]}`;
            if (p < 1) requestAnimationFrame(step);
        };
        requestAnimationFrame(step);
    });
    io.observe(el.value);
});
onBeforeUnmount(() => io?.disconnect());
</script>

<template><span ref="el" class="tabular-nums">{{ $n(shown) }}</span></template>
