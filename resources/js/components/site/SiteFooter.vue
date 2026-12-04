<script setup>
import { useSite } from '@/stores/site';
import { Phone, Mail, MapPin, Facebook, Instagram, Linkedin, Youtube, ArrowUpRight } from 'lucide-vue-next';

const site = useSite();
const socials = [
    ['facebook', Facebook], ['instagram', Instagram], ['linkedin', Linkedin], ['youtube', Youtube],
];
</script>

<template>
    <footer class="mt-24 border-t border-line bg-surface">
        <div class="container-x grid gap-12 py-16 md:grid-cols-2 lg:grid-cols-12">
            <div class="lg:col-span-4">
                <img :src="site.settings.general?.logo_url" alt="" class="h-12 w-auto dark:hidden" loading="lazy" />
                <img :src="site.settings.general?.logo_dark_url" alt="" class="hidden h-12 w-auto dark:block" loading="lazy" />
                <p class="mt-5 max-w-sm text-sm leading-relaxed text-muted">{{ site.settings.footer?.about }}</p>
                <div class="mt-6 flex gap-2">
                    <template v-for="[key, ico] in socials" :key="key">
                        <a v-if="site.settings.social?.[key]" :href="site.settings.social[key]" target="_blank" rel="noopener" :aria-label="key"
                           class="grid size-10 place-items-center rounded-full border border-line transition hover:border-brand hover:bg-brand hover:text-brand-ink">
                            <component :is="ico" class="size-4" />
                        </a>
                    </template>
                </div>
            </div>
            <div class="lg:col-span-2">
                <h3 class="mb-4 font-sans text-xs font-semibold tracking-[0.2em] text-muted uppercase">Explore</h3>
                <ul class="space-y-2.5 text-sm">
                    <li v-for="[to, l] in [['/portfolio','Portfolio'],['/services','Services'],['/team','Our Team'],['/blog','Journal'],['/contact-us','Contact']]" :key="to">
                        <RouterLink :to="to" class="hover:text-brand">{{ l }}</RouterLink>
                    </li>
                </ul>
            </div>
            <div class="lg:col-span-3">
                <h3 class="mb-4 font-sans text-xs font-semibold tracking-[0.2em] text-muted uppercase">Services</h3>
                <ul class="space-y-2.5 text-sm">
                    <li v-for="s in site.services" :key="s.id"><RouterLink :to="`/services/${s.slug}`" class="hover:text-brand">{{ s.title }}</RouterLink></li>
                </ul>
            </div>
            <div class="lg:col-span-3">
                <h3 class="mb-4 font-sans text-xs font-semibold tracking-[0.2em] text-muted uppercase">Studio</h3>
                <ul class="space-y-3 text-sm">
                    <li class="flex gap-3"><MapPin class="mt-0.5 size-4 shrink-0 text-gold" />{{ site.settings.contact?.address }}</li>
                    <li><a :href="`tel:${site.settings.contact?.phone}`" class="flex gap-3 hover:text-brand"><Phone class="size-4 text-gold" />{{ site.settings.contact?.phone }}</a></li>
                    <li><a :href="`mailto:${site.settings.contact?.email}`" class="flex gap-3 break-all hover:text-brand"><Mail class="size-4 shrink-0 text-gold" />{{ site.settings.contact?.email }}</a></li>
                    <li v-for="h in site.settings.contact?.hours || []" :key="h.day" class="flex justify-between gap-4 text-muted"><span>{{ h.day }}</span><span>{{ h.time }}</span></li>
                </ul>
            </div>
        </div>
        <div class="border-t border-line">
            <div class="container-x flex flex-col items-center justify-between gap-3 py-6 text-xs text-muted sm:flex-row">
                <p>{{ site.copyright }}</p>
                <a v-if="site.settings.footer?.credit_text" :href="site.settings.footer.credit_url || '#'" target="_blank" rel="noopener" class="inline-flex items-center gap-1 hover:text-ink">{{ site.settings.footer.credit_text }} <ArrowUpRight class="size-3" /></a>
            </div>
        </div>
    </footer>
</template>
