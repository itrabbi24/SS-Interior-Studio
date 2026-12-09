<script setup>
import { ref, computed, watch, onMounted, onUnmounted } from 'vue';
import { useRoute } from 'vue-router';
import { ArrowUpRight, Phone, Mail } from 'lucide-vue-next';
import { useSite } from '@/stores/site';
import { useTheme } from '@/lib/theme';
import { pad } from '@/lib/text';
import api from '@/lib/api';
import LangToggle from './LangToggle.vue';
import ThemeToggle from './ThemeToggle.vue';

/*
 * v2 header: a floating capsule centred at the top. It tucks away while scrolling down and returns on scroll up.
 * "Menu" opens a full-screen dark index with numbered links and a project photo preview.
 */
const site = useSite();
const route = useRoute();
const { isDark } = useTheme();
const open = ref(false);
const hidden = ref(false);
const scrolled = ref(false);
let lastY = 0;
const onScroll = () => {
    const y = scrollY;
    scrolled.value = y > 40;
    // v4: header stays put (client found hide-on-scroll jumpy). Was: hidden.value = y > 320 && y > lastY && !open.value;
    lastY = y;
};
onMounted(() => { onScroll(); addEventListener('scroll', onScroll, { passive: true }); });
onUnmounted(() => { removeEventListener('scroll', onScroll); document.body.classList.remove('overflow-hidden'); });
watch(() => route.fullPath, () => (open.value = false));
watch(open, (v) => document.body.classList.toggle('overflow-hidden', v));

const logo = computed(() => (isDark.value ? site.settings.general?.logo_dark_url : site.settings.general?.logo_url));
const links = [
    { to: '/portfolio', label: 'Work' },
    { to: '/work-samples', label: 'Samples' }, // client request 2026-12-09
    { to: '/materials', label: 'Materials' },
    { to: '/services', label: 'Services' },
    { to: '/team', label: 'Studio' },
    { to: '/blog', label: 'Journal' },
    { to: '/contact-us', label: 'Contact' },
];
const isActive = (to) => route.path.startsWith(to);

// Menu preview images: a few project covers, swapped as you hover links.
const previews = ref([]);
const hover = ref(0);
watch(open, async (v) => {
    if (v && !previews.value.length) {
        try { previews.value = (await api.get('/projects', { params: { per_page: 5 }, silent: true })).data.projects.data.map((p) => p.cover_url).filter(Boolean); } catch { /* optional */ }
    }
});
</script>

<template>
    <header :class="['fixed inset-x-0 top-0 z-50 px-3 pt-3 transition-transform duration-500 sm:px-5 sm:pt-4', hidden ? '-translate-y-28' : '']">
        <div :class="['mx-auto flex max-w-[1180px] items-center justify-between gap-3 rounded-full border py-2 pr-2 pl-5 transition-[background-color,box-shadow] duration-300',
                      scrolled || open ? 'border-line bg-surface/90 shadow-[0_8px_30px_-12px_rgba(0,0,0,.18)] backdrop-blur-xl' : 'border-line/60 bg-surface/70 backdrop-blur-xl']">
            <RouterLink to="/" class="shrink-0" :aria-label="$t('SS Interior Studio — home')">
                <img :src="logo" :alt="site.settings.general?.site_name" width="120" height="54" class="h-8 w-auto sm:h-9" />
            </RouterLink>

            <nav class="hidden items-center lg:flex" :aria-label="$t('Main')">
                <RouterLink v-for="(l, k) in links" :key="l.to" :to="l.to"
                            :class="['group relative px-2.5 py-2 text-[13px] xl:px-4 font-medium transition', isActive(l.to) ? 'text-ink' : 'text-muted hover:text-ink']">
                    <sup class="mr-0.5 text-[9px] text-gold">{{ $n(pad(k + 1)) }}</sup>{{ $t(l.label) }}
                    <span :class="['absolute inset-x-2.5 xl:inset-x-4 bottom-1 h-px origin-left bg-ink transition-transform duration-300', isActive(l.to) ? 'scale-x-100' : 'scale-x-0 group-hover:scale-x-100']"></span>
                </RouterLink>
            </nav>

            <div class="flex items-center gap-1.5">
                <LangToggle />
                <ThemeToggle />
                <RouterLink to="/contact-us" class="group hidden items-center gap-2 rounded-full bg-ink py-1.5 pr-1.5 pl-5 text-[13px] font-medium text-paper transition hover:bg-brand hover:text-brand-ink sm:inline-flex"> {{ $t("Start a project") }} <span class="grid size-8 place-items-center rounded-full bg-paper text-ink transition group-hover:rotate-45"><ArrowUpRight class="size-4" /></span>
                </RouterLink>
                <button class="inline-flex h-10 items-center gap-2 rounded-full border border-line px-4 text-[13px] font-medium lg:hidden"
                        @click="open = !open" :aria-expanded="open" :aria-label="$t('Toggle menu')">
                    <span class="relative block h-2.5 w-4">
                        <span :class="['absolute inset-x-0 top-0 h-px bg-current transition', open ? 'top-1/2 rotate-45' : '']"></span>
                        <span :class="['absolute inset-x-0 bottom-0 h-px bg-current transition', open ? 'bottom-1/2 -rotate-45' : '']"></span>
                    </span>
                    {{ open ? $t('Close') : $t('Menu') }}
                </button>
            </div>
        </div>
    </header>

    <!-- Full-screen menu (teleported: a blurred parent would clip a fixed child) -->
    <Teleport to="body">
        <Transition enter-from-class="opacity-0" leave-to-class="opacity-0" enter-active-class="transition duration-500" leave-active-class="transition duration-300">
            <div v-if="open" class="fixed inset-0 z-40 overflow-y-auto bg-night text-white">
                <div class="container-x grid min-h-full gap-10 pt-28 pb-10 lg:grid-cols-2">
                    <nav class="flex flex-col justify-center" :aria-label="$t('Mobile')">
                        <RouterLink v-for="(l, k) in [{ to: '/', label: $t('Home') }, ...links]" :key="l.to" :to="l.to" @mouseenter="hover = k"
                                    class="group flex items-baseline gap-4 border-b border-white/10 py-3 sm:py-4"
                                    :style="{ transitionDelay: `${k * 40}ms` }">
                            <span class="w-7 text-xs text-white/40">{{ $n(pad(k)) }}</span>
                            <span class="font-display text-5xl transition group-hover:translate-x-2 group-hover:text-white sm:text-6xl"
                                  :class="(l.to === '/' ? route.path === '/' : isActive(l.to)) ? 'text-white' : 'text-white/60'">{{ $t(l.label) }}</span>
                        </RouterLink>
                    </nav>
                    <div class="flex flex-col justify-end gap-8">
                        <div v-if="previews.length" class="relative hidden aspect-[4/3] overflow-hidden rounded-[1.5rem] lg:block">
                            <img v-for="(src, k) in previews" :key="src" :src="src" alt="" :class="['absolute inset-0 size-full object-cover transition duration-700', k === hover % previews.length ? 'scale-100 opacity-100' : 'scale-105 opacity-0']" />
                        </div>
                        <div class="grid gap-3 text-sm text-white/70 sm:grid-cols-2">
                            <a :href="`tel:${site.settings.contact?.phone}`" class="flex items-center gap-2 hover:text-white"><Phone class="size-4" /> {{ site.settings.contact?.phone }}</a>
                            <a :href="`mailto:${site.settings.contact?.email}`" class="flex items-center gap-2 break-all hover:text-white"><Mail class="size-4 shrink-0" /> {{ site.settings.contact?.email }}</a>
                            <p class="sm:col-span-2">{{ site.settings.contact?.address }}</p>
                        </div>
                        <RouterLink to="/contact-us" class="btn w-full bg-white text-black hover:bg-brand hover:text-white sm:w-auto sm:self-start">{{ $t("Start a project") }} <ArrowUpRight class="size-4" /></RouterLink>
                    </div>
                </div>
            </div>
        </Transition>
    </Teleport>
</template>
