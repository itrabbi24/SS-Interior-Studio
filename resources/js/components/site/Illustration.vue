<script setup>
// Original hand-drawn style line illustrations (inline SVG, no external assets). Strokes "draw" in on load via .draw.
import { ref, onMounted, onBeforeUnmount } from 'vue';
defineProps({ name: { type: String, default: 'chair' } });
// Adds .in when visible so the stroke-drawing animation plays as you scroll to it.
const root = ref(null);
const seen = ref(false);
let io;
onMounted(() => {
    if (!('IntersectionObserver' in window)) return (seen.value = true);
    io = new IntersectionObserver(([e]) => { if (e.isIntersecting) { seen.value = true; io.disconnect(); } }, { threshold: 0.3 });
    io.observe(root.value);
});
onBeforeUnmount(() => io?.disconnect());
</script>

<template><span ref="root" class="block [&>svg]:h-auto [&>svg]:w-full">
    <svg v-if="name === 'chair'" viewBox="0 0 220 220" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" :class="['draw', { in: seen }]" aria-hidden="true">
        <!-- floor lamp -->
        <line x1="40" y1="200" x2="40" y2="70" /><path d="M20 70 L60 70 L52 40 L28 40 Z" /><line x1="28" y1="200" x2="52" y2="200" />
        <!-- armchair -->
        <path d="M80 120 Q80 80 120 80 L160 80 Q190 80 190 120 L190 150 L80 150 Z" />
        <path d="M70 130 Q70 118 82 118 L82 165 L70 165 Z" /><path d="M200 130 Q200 118 188 118 L188 165 L200 165 Z" />
        <path d="M82 150 L188 150 L188 165 L82 165 Z" /><line x1="90" y1="165" x2="86" y2="190" /><line x1="180" y1="165" x2="184" y2="190" />
        <!-- plant -->
        <path d="M120 62 Q112 40 122 22 M128 62 Q140 44 156 40 M124 62 Q122 50 104 40" /><path d="M114 62 L136 62 L132 78 L118 78 Z" />
        <line x1="10" y1="200" x2="210" y2="200" />
    </svg>

    <svg v-else-if="name === 'plan'" viewBox="0 0 240 180" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" :class="['draw', { in: seen }]" aria-hidden="true">
        <rect x="10" y="10" width="220" height="160" rx="2" />
        <line x1="110" y1="10" x2="110" y2="95" /><line x1="10" y1="95" x2="80" y2="95" /><line x1="140" y1="95" x2="230" y2="95" />
        <path d="M80 95 A30 30 0 0 1 110 65" stroke-dasharray="3 4" />
        <rect x="140" y="25" width="70" height="45" rx="4" /><circle cx="60" cy="50" r="18" /><circle cx="60" cy="50" r="6" />
        <rect x="30" y="115" width="60" height="35" rx="3" /><line x1="150" y1="120" x2="215" y2="120" /><line x1="150" y1="135" x2="200" y2="135" /><line x1="150" y1="150" x2="210" y2="150" />
    </svg>

    <svg v-else-if="name === 'leaf'" viewBox="0 0 120 160" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" :class="['draw', { in: seen }]" aria-hidden="true">
        <path d="M60 155 Q58 100 60 20" /><path d="M60 40 Q90 30 100 10 Q75 12 60 40" /><path d="M60 70 Q25 60 15 35 Q45 38 60 70" />
        <path d="M60 100 Q95 92 108 68 Q78 70 60 100" /><path d="M60 128 Q28 122 18 100 Q45 102 60 128" />
    </svg>

    <svg v-else viewBox="0 0 200 200" fill="none" stroke="currentColor" stroke-width="1.4" :class="['draw', { in: seen }]" aria-hidden="true">
        <!-- arch / doorway -->
        <path d="M40 190 L40 90 A60 60 0 0 1 160 90 L160 190" /><path d="M60 190 L60 95 A40 40 0 0 1 140 95 L140 190" /><line x1="20" y1="190" x2="180" y2="190" />
    </svg>
</span></template>
