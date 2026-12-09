<script setup>
import { t } from '@/lib/i18n';
import { useHead } from '@unhead/vue';
import { useRoute } from 'vue-router';
import { ArrowRight, ArrowLeft, FolderKanban, LayoutGrid, Layers, Briefcase, Phone } from 'lucide-vue-next';
import Illustration from '@/components/site/Illustration.vue';

/*
 * SPA 404 (server also returns a real 404 status for unknown URLs).
 * 2026-12-09 redesign: "4 [arched doorway] 4" — the zero is an arched door opening onto a room photo,
 * plus quick links to the main sections. Previous centred arch-icon version is in git history.
 */
useHead({ title: () => t('Page not found'), meta: [{ name: 'robots', content: 'noindex' }] });
const route = useRoute();
const back = () => (history.length > 1 ? history.back() : (location.href = '/'));
const links = [
    ['/portfolio', 'Our projects', FolderKanban],
    ['/work-samples', 'Work samples', LayoutGrid],
    ['/materials', 'Materials', Layers],
    ['/services', 'Services', Briefcase],
    ['/contact-us', 'Contact us', Phone],
];
</script>

<template>
    <section class="deco-grid relative overflow-hidden pt-32 pb-20 sm:pt-40">
        <div class="pointer-events-none absolute -top-40 -left-32 size-[420px] rounded-full bg-brand/15 blur-3xl"></div>
        <div class="pointer-events-none absolute -right-24 bottom-0 size-[360px] rounded-full bg-gold/20 blur-3xl"></div>
        <Illustration name="leaf" class="float-slow pointer-events-none absolute top-40 left-[8%] hidden w-16 text-gold/60 md:block" />
        <Illustration name="chair" class="pointer-events-none absolute right-[6%] bottom-24 hidden w-40 text-brand/50 lg:block" />

        <div class="container-x relative text-center">
            <!-- 4 [door] 4 -->
            <div class="rise rise-1 flex items-end justify-center gap-3 font-display leading-none text-brand sm:gap-6" aria-hidden="true">
                <span class="text-[7.5rem] sm:text-[12rem]">4</span>
                <span class="relative mb-3 block h-[6.5rem] w-[4.6rem] overflow-hidden rounded-t-full border-[6px] border-gold bg-surface-2 shadow-2xl shadow-gold/20 sm:mb-5 sm:h-[10.5rem] sm:w-[7.4rem] sm:border-8">
                    <img src="/images/stock/interior-5.webp" alt="" class="kenburns size-full object-cover" />
                    <span class="absolute inset-0 bg-gradient-to-t from-night/40 to-transparent"></span>
                </span>
                <span class="text-[7.5rem] sm:text-[12rem]">4</span>
            </div>
            <span class="sr-only">404</span>

            <h1 class="rise rise-2 mt-8 text-3xl sm:text-5xl">{{ $t("This room doesn’t") }} <em>{{ $t("exist") }}</em></h1>
            <p class="rise rise-3 mx-auto mt-4 max-w-md text-muted">{{ $t("The page may have moved or never been built. Let’s get you back to a space that does.") }}</p>
            <p class="rise rise-3 mx-auto mt-3 inline-block max-w-full truncate rounded-full border border-line bg-surface px-4 py-1.5 font-mono text-xs text-muted">{{ route.fullPath }}</p>

            <div class="rise rise-4 mt-8 flex flex-wrap justify-center gap-3">
                <RouterLink to="/" class="btn-brand shine">{{ $t("Back to home") }} <ArrowRight class="size-4" /></RouterLink>
                <button type="button" class="btn-ghost" @click="back"><ArrowLeft class="size-4" /> {{ $t("Go back") }}</button>
            </div>

            <div class="rise rise-4 mx-auto mt-14 max-w-4xl">
                <p class="text-xs font-semibold tracking-[0.2em] text-gold uppercase">{{ $t("Or step into") }}</p>
                <div class="mt-5 grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-5">
                    <RouterLink v-for="[to, label, ico] in links" :key="to" :to="to"
                                class="group lift flex flex-col items-center gap-3 rounded-2xl border border-line bg-surface/90 p-5 backdrop-blur transition hover:border-gold/60">
                        <span class="grid size-11 place-items-center rounded-xl bg-gold/15 text-gold transition group-hover:bg-brand group-hover:text-white"><component :is="ico" class="size-5" /></span>
                        <span class="text-sm font-medium">{{ $t(label) }}</span>
                    </RouterLink>
                </div>
            </div>
        </div>
    </section>
</template>
