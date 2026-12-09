<script setup>
import { computed } from 'vue';
import { useSite } from '@/stores/site';
import { emph } from '@/lib/text';
import { ArrowUpRight, ArrowUp, Facebook, Instagram, Linkedin, Youtube } from 'lucide-vue-next';

/*
 * v2 footer: always dark. Big conversational CTA with e-mail, compact info columns,
 * and an oversized wordmark that bleeds off the bottom edge.
 */
const site = useSite();
const s = computed(() => site.settings);
const socials = [['facebook', Facebook], ['instagram', Instagram], ['linkedin', Linkedin], ['youtube', Youtube]];
const wordmark = computed(() => (s.value.general?.site_name || 'SS Interior').replace(/\s*studio$/i, ''));
const top = () => scrollTo({ top: 0, behavior: 'smooth' });
</script>

<template>
    <footer class="relative mt-24 overflow-hidden bg-night text-white">
        <div class="container-x pt-16 sm:pt-20">
            <!-- CTA -->
            <div class="grid gap-10 border-b border-white/10 pb-16 lg:grid-cols-12 lg:items-end">
                <div class="lg:col-span-8">
                    <p class="eyebrow !text-white/50">{{ $t("Start a project") }}</p>
                    <h2 class="mt-4 text-3xl leading-tight sm:text-4xl lg:text-5xl" v-html="emph(s.home?.cta_title)"></h2>
                    <p class="mt-6 max-w-lg text-white/60">{{ s.home?.cta_text }}</p>
                </div>
                <div class="flex flex-col gap-3 lg:col-span-4 lg:items-end">
                    <a :href="`mailto:${s.contact?.email}`" class="group inline-flex items-center gap-3 border-b border-white/30 pb-2 text-lg break-all transition hover:border-white sm:text-xl">
                        {{ s.contact?.email }} <ArrowUpRight class="size-5 shrink-0 transition group-hover:rotate-45" />
                    </a>
                    <a :href="`tel:${s.contact?.phone}`" class="text-2xl font-display tracking-tight transition hover:text-gold">{{ s.contact?.phone }}</a>
                </div>
            </div>

            <!-- Info -->
            <div class="grid gap-10 py-14 text-sm sm:grid-cols-2 lg:grid-cols-12">
                <div class="lg:col-span-4">
                    <img :src="s.general?.logo_dark_url" alt="" class="h-10 w-auto" loading="lazy" />
                    <p class="mt-5 max-w-xs leading-relaxed text-white/50">{{ s.footer?.about }}</p>
                </div>
                <div class="lg:col-span-2">
                    <p class="mb-4 text-[11px] tracking-[0.22em] text-white/40 uppercase">{{ $t("Index") }}</p>
                    <ul class="space-y-2">
                        <li v-for="[to, l] in [['/portfolio','Work'],['/work-samples','Samples'],['/materials','Materials'],['/services','Services'],['/team','Studio'],['/blog','Journal'],['/contact-us','Contact']]" :key="to">
                            <RouterLink :to="to" class="link-slide text-white/80 transition hover:text-white">{{ $t(l) }}</RouterLink>
                        </li>
                    </ul>
                </div>
                <div class="lg:col-span-3">
                    <p class="mb-4 text-[11px] tracking-[0.22em] text-white/40 uppercase">{{ $t("Services") }}</p>
                    <ul class="space-y-2">
                        <li v-for="sv in site.services" :key="sv.id"><RouterLink :to="`/services/${sv.slug}`" class="link-slide text-white/80 transition hover:text-white">{{ sv.title }}</RouterLink></li>
                    </ul>
                </div>
                <div class="lg:col-span-3">
                    <p class="mb-4 text-[11px] tracking-[0.22em] text-white/40 uppercase">{{ $t("Visit") }}</p>
                    <p class="text-white/80">{{ s.contact?.address }}</p>
                    <dl class="mt-4 space-y-1">
                        <div v-for="h in s.contact?.hours || []" :key="h.day" class="flex justify-between gap-4 text-white/50"><dt>{{ h.day }}</dt><dd>{{ h.time }}</dd></div>
                    </dl>
                    <div class="mt-5 flex gap-2">
                        <template v-for="[key, ico] in socials" :key="key">
                            <a v-if="s.social?.[key]" :href="s.social[key]" target="_blank" rel="noopener" :aria-label="key"
                               class="grid size-10 place-items-center rounded-full border border-white/15 transition hover:border-white hover:bg-white hover:text-black">
                                <component :is="ico" class="size-4" />
                            </a>
                        </template>
                    </div>
                </div>
            </div>

            <!-- Bottom bar -->
            <div class="flex flex-col items-center justify-between gap-3 border-t border-white/10 py-6 text-xs text-white/40 sm:flex-row">
                <p>{{ site.copyright }}</p>
                <!-- Developer credit is fixed (not editable from CMS, client rule). Old settings-driven version:
                <a v-if="s.footer?.credit_text" :href="s.footer.credit_url || '#'" target="_blank" rel="noopener" class="inline-flex items-center gap-1 transition hover:text-white">{ { s.footer.credit_text } } <ArrowUpRight class="size-3" /></a>
                -->
                <a href="https://rotexit.com" target="_blank" rel="noopener" class="inline-flex items-center gap-1 transition hover:text-white">{{ $t("Developed by") }} {{ $t("RotexIT") }} <ArrowUpRight class="size-3" /></a>
                <button @click="top" class="inline-flex items-center gap-1.5 transition hover:text-white">{{ $t("Back to top") }} <ArrowUp class="size-3" /></button>
            </div>
        </div>

        <!-- Oversized wordmark - disabled in v3 (client found it too big); re-enable by uncommenting.
        <p aria-hidden="true" class="pointer-events-none -mb-[0.22em] text-center font-display leading-none font-semibold tracking-[-0.06em] whitespace-nowrap text-white/[0.06] select-none"
           style="font-size: clamp(4rem, 17vw, 17rem)">{{ wordmark }}</p> -->
    </footer>
</template>
