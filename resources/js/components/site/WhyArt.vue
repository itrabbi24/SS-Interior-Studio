<script setup>
// Original line-art pictures for the home "Why choose us" cards, picked by the card's icon key
// (client 2026-12-12: "add a related image to each card"). Drawn in currentColor + brass accents; draws in on scroll.
import { ref, onMounted } from 'vue';
defineProps({ name: String });
const el = ref(null);
const seen = ref(false);
onMounted(() => {
    const io = new IntersectionObserver(([e]) => { if (e.isIntersecting) { seen.value = true; io.disconnect(); } }, { threshold: 0.3 });
    if (el.value) io.observe(el.value);
});
</script>

<template>
    <svg ref="el" viewBox="0 0 120 120" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" :class="['draw', { in: seen }]" aria-hidden="true">
        <!-- ruler → itemised quotation + calculator -->
        <g v-if="name === 'ruler'">
            <rect x="14" y="16" width="56" height="78" rx="6" />
            <path d="M24 32h36M24 44h28M24 56h32M24 68h20" />
            <path d="M24 80h36" class="text-gold" stroke="var(--gold)" />
            <rect x="62" y="48" width="44" height="58" rx="7" fill="var(--paper)" />
            <rect x="69" y="55" width="30" height="12" rx="2" stroke="var(--gold)" />
            <circle cx="73" cy="78" r="2.5" /><circle cx="84" cy="78" r="2.5" /><circle cx="95" cy="78" r="2.5" />
            <circle cx="73" cy="90" r="2.5" /><circle cx="84" cy="90" r="2.5" /><circle cx="95" cy="90" r="2.5" stroke="var(--gold)" />
        </g>
        <!-- layers → 3D isometric room box -->
        <g v-else-if="name === 'layers'">
            <path d="M60 14 102 36v48L60 106 18 84V36Z" />
            <path d="M18 36l42 22 42-22M60 58v48" />
            <path d="M30 50v26l18 9V59Z" stroke="var(--gold)" />
            <path d="M72 66l18-9v14l-18 9Z" />
            <text x="60" y="40" text-anchor="middle" font-size="14" font-weight="700" fill="var(--gold)" stroke="none" font-family="inherit">3D</text>
        </g>
        <!-- hammer → workshop tools -->
        <g v-else-if="name === 'hammer'">
            <path d="M28 98 70 56" stroke-width="5" />
            <path d="M62 40l18-18 18 18-8 8-10-4-8 8Z" fill="var(--paper)" />
            <path d="M92 98 50 56" stroke="var(--gold)" stroke-width="3" />
            <path d="M44 30a12 12 0 1 0 14 14l-8-2-4-4Z" stroke="var(--gold)" />
            <path d="M16 106h88" />
        </g>
        <!-- compass → blueprint + drawing compass -->
        <g v-else-if="name === 'compass'">
            <rect x="12" y="20" width="76" height="62" rx="4" />
            <path d="M12 36h76M30 20v62M30 56h30v26M60 36v20" stroke-dasharray="4 4" />
            <path d="M84 30 74 96M84 30l20 62" stroke="var(--gold)" />
            <circle cx="84" cy="26" r="5" stroke="var(--gold)" />
            <path d="M70 84a22 22 0 0 0 30 4" />
        </g>
        <!-- building → site helmet + building -->
        <g v-else-if="name === 'building'">
            <path d="M16 104V44l30-14v74M46 104V22l40 14v68M10 104h100" />
            <path d="M56 46h8M70 46h8M56 60h8M70 60h8M56 74h8M70 74h8M24 56h12M24 70h12" />
            <path d="M78 98a18 18 0 0 1 36 0Z" fill="var(--paper)" stroke="var(--gold)" />
            <path d="M96 80v-4M74 98h44" stroke="var(--gold)" />
        </g>
        <!-- sparkles → keys handed over -->
        <g v-else>
            <circle cx="42" cy="58" r="20" />
            <circle cx="42" cy="58" r="7" stroke="var(--gold)" />
            <path d="M60 66l44 22M90 81l-5 10M98 85l-4 8" />
            <path d="M82 22v14M75 29h14M100 44v8M96 48h8M26 22v8M22 26h8" stroke="var(--gold)" />
        </g>
    </svg>
</template>
