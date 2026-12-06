<script setup>
import { computed } from 'vue';
import { ArrowRight, Phone } from 'lucide-vue-next';
import { useSite } from '@/stores/site';
// v3: calm contained call-to-action box (the v2 scrolling ticker was too busy).
const site = useSite();
const c = computed(() => site.settings.contact || {});
</script>

<template>
    <section class="container-x mt-24">
        <div class="relative overflow-hidden rounded-3xl bg-brand px-6 py-12 text-white sm:px-12 sm:py-16">
            <img src="/images/stock/interior-6.webp" alt="" loading="lazy" class="absolute inset-0 size-full object-cover opacity-25 mix-blend-luminosity" />
            <div class="absolute inset-0 bg-gradient-to-r from-brand via-brand/90 to-brand/40"></div>
            <div class="absolute -top-20 -right-20 size-64 rounded-full bg-gold/20 blur-2xl"></div><div class="absolute -bottom-24 left-1/3 size-56 rounded-full border border-white/10"></div>
            <div class="relative flex flex-col gap-8 md:flex-row md:items-center md:justify-between">
                <div class="max-w-xl">
                    <h2 class="text-3xl leading-tight sm:text-4xl">{{ $t("Planning a new space?") }}</h2>
                    <p class="mt-3 text-white/80">{{ $t("Book a free consultation — we’ll visit, listen and share ideas with a clear budget.") }}</p>
                </div>
                <div class="flex flex-wrap gap-3">
                    <RouterLink to="/contact-us" class="btn shine bg-gold text-night hover:brightness-110">{{ $t("Get a free quote") }} <ArrowRight class="size-4" /></RouterLink>
                    <a v-if="c.phone" :href="`tel:${c.phone}`" class="btn border border-white/40 text-white hover:bg-white/10"><Phone class="size-4" /> {{ c.phone }}</a>
                </div>
            </div>
        </div>
    </section>
</template>
