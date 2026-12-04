<script setup>
import { computed } from 'vue';
import { useSite } from '@/stores/site';
// v2: the big call-to-action now lives in the footer; this is a slim scrolling ticker of services linking to contact.
const site = useSite();
const words = computed(() => {
    const list = site.services.map((s) => s.title);
    return list.length ? list : ['Residential', 'Workplace', 'Hospitality', 'Retail', 'Architecture', 'Renovation'];
});
</script>

<template>
    <RouterLink to="/contact-us" class="group mt-28 block overflow-hidden border-y border-line py-6" aria-label="Start a project">
        <div class="marquee flex w-max items-center gap-10 whitespace-nowrap" style="--marquee-speed: 45s">
            <template v-for="n in 2" :key="n">
                <span v-for="w in words" :key="`${n}-${w}`" class="flex items-center gap-10 font-display text-3xl text-ink/80 transition group-hover:text-ink sm:text-5xl">
                    {{ w }} <span class="size-2 rounded-full bg-gold sm:size-3"></span>
                </span>
            </template>
        </div>
    </RouterLink>
</template>
