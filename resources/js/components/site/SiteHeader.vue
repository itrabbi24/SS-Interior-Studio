<script setup>
import { ref, computed, watch, onMounted, onUnmounted } from 'vue';
import { useRoute } from 'vue-router';
import { Menu, X, Phone, ChevronDown, ArrowUpRight } from 'lucide-vue-next';
import { useSite } from '@/stores/site';
import ThemeToggle from './ThemeToggle.vue';
import { useTheme } from '@/lib/theme';

const site = useSite();
const route = useRoute();
const { isDark } = useTheme();
const open = ref(false);
const scrolled = ref(false);
const onScroll = () => (scrolled.value = scrollY > 24);
onMounted(() => { onScroll(); addEventListener('scroll', onScroll, { passive: true }); });
onUnmounted(() => removeEventListener('scroll', onScroll));
watch(() => route.fullPath, () => (open.value = false));
watch(open, (v) => document.body.classList.toggle('overflow-hidden', v));

// Over the home hero the header is transparent with light text.
const overHero = computed(() => route.name === 'home' && !scrolled.value && !open.value);
const logo = computed(() => (isDark.value || overHero.value) ? site.settings.general?.logo_dark_url : site.settings.general?.logo_url);

const links = [
    { to: '/', label: 'Home' },
    { to: '/services', label: 'Services', dropdown: true },
    { to: '/portfolio', label: 'Portfolio' },
    { to: '/team', label: 'Our Team' },
    { to: '/blog', label: 'Journal' },
    { to: '/contact-us', label: 'Contact' },
];
const isActive = (to) => (to === '/' ? route.path === '/' : route.path.startsWith(to));
</script>

<template>
    <header :class="['fixed inset-x-0 top-0 z-50 transition-all duration-500',
                     overHero ? 'text-white' : 'border-b border-line/70 bg-paper/85 text-ink backdrop-blur-xl',
                     scrolled ? 'py-2' : 'py-3 sm:py-4']">
        <div class="container-x flex items-center justify-between gap-4">
            <RouterLink to="/" class="shrink-0" aria-label="SS Interior Studio — home">
                <img :src="logo" :alt="site.settings.general?.site_name" width="140" height="64"
                     :class="['w-auto transition-all duration-500', scrolled ? 'h-9' : 'h-11 sm:h-12']" />
            </RouterLink>

            <nav class="hidden items-center gap-1 lg:flex" aria-label="Main">
                <div v-for="l in links" :key="l.to" class="group relative">
                    <RouterLink :to="l.to"
                                :class="['inline-flex items-center gap-1 rounded-full px-4 py-2 text-sm font-medium transition',
                                         isActive(l.to) ? (overHero ? 'bg-white/15' : 'bg-surface-2') : 'opacity-80 hover:opacity-100']">
                        {{ l.label }} <ChevronDown v-if="l.dropdown && site.services.length" class="size-3.5 transition group-hover:rotate-180" />
                    </RouterLink>
                    <div v-if="l.dropdown && site.services.length"
                         class="invisible absolute top-full left-0 pt-3 opacity-0 transition-all duration-300 group-hover:visible group-hover:opacity-100">
                        <div class="card w-72 p-2 text-ink shadow-2xl shadow-black/10">
                            <RouterLink v-for="s in site.services" :key="s.id" :to="`/services/${s.slug}`"
                                        class="flex items-center justify-between rounded-xl px-3 py-2.5 text-sm hover:bg-surface-2">
                                {{ s.title }} <ArrowUpRight class="size-3.5 text-muted" />
                            </RouterLink>
                        </div>
                    </div>
                </div>
            </nav>

            <div class="flex items-center gap-2">
                <a :href="`tel:${site.settings.contact?.phone}`" class="hidden items-center gap-2 text-sm font-medium xl:flex">
                    <Phone class="size-4" /> {{ site.settings.contact?.phone }}
                </a>
                <ThemeToggle :class="overHero ? 'border-white/30' : ''" />
                <RouterLink to="/contact-us" :class="['hidden sm:inline-flex', overHero ? 'btn bg-white text-black hover:bg-white/90' : 'btn-primary']">Book a consultation</RouterLink>
                <button class="grid size-10 place-items-center rounded-full border lg:hidden" :class="overHero ? 'border-white/30' : 'border-line'"
                        @click="open = !open" :aria-expanded="open" aria-label="Toggle menu">
                    <X v-if="open" class="size-5" /><Menu v-else class="size-5" />
                </button>
            </div>
        </div>

    </header>
    <!-- Mobile menu is teleported: the header's backdrop-blur would otherwise clip a fixed child. -->
    <Teleport to="body">
        <Transition enter-from-class="opacity-0 -translate-y-4" leave-to-class="opacity-0 -translate-y-4"
                    enter-active-class="transition duration-300" leave-active-class="transition duration-200">
            <div v-if="open" class="fixed inset-x-0 top-0 bottom-0 z-40 pt-20 overflow-y-auto bg-paper px-5 pt-6 pb-10 lg:hidden">
                <nav class="flex flex-col" aria-label="Mobile">
                    <RouterLink v-for="l in links" :key="l.to" :to="l.to"
                                :class="['border-b border-line py-4 font-display text-3xl', isActive(l.to) ? 'text-brand' : '']">{{ l.label }}</RouterLink>
                </nav>
                <div class="mt-8 space-y-3 text-sm text-muted">
                    <a :href="`tel:${site.settings.contact?.phone}`" class="flex items-center gap-2"><Phone class="size-4" /> {{ site.settings.contact?.phone }}</a>
                    <p>{{ site.settings.contact?.email }}</p>
                </div>
                <RouterLink to="/contact-us" class="btn-brand mt-8 w-full">Book a consultation</RouterLink>
            </div>
        </Transition>
    </Teleport>
</template>
