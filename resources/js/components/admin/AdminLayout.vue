<script setup>
import { t, locale } from '@/lib/i18n';
import LangToggle from '@/components/site/LangToggle.vue';
import { ref, watch, onMounted, onUnmounted } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import {
    LayoutDashboard, BarChart3, Bug, Images, Briefcase, FolderKanban, Tags, Users, Newspaper, MessageSquareQuote, Inbox, Settings,
    LogOut, Menu, X, ExternalLink, UserCog, GalleryHorizontal, Search, LayoutGrid,
} from 'lucide-vue-next';
import { useAuth } from '@/stores/auth';
import { pageBusy, startPage } from '@/lib/loading';
import AdminPageSkeleton from './AdminPageSkeleton.vue';
import { confirmAction } from '@/lib/confirm';
import ThemeToggle from '@/components/site/ThemeToggle.vue';
import CommandPalette from './CommandPalette.vue';
import api from '@/lib/api';

const auth = useAuth();
const route = useRoute();
const router = useRouter();
const open = ref(false);
watch(() => route.fullPath, () => (open.value = false));
// Skeleton until the new page's first data arrives (slow internet).
watch(() => route.path, () => startPage(), { immediate: true });

const groups = [
    ['', [['/admin', 'Dashboard', LayoutDashboard], ['/admin/analytics', 'Analytics', BarChart3]]],
    ['Portfolio', [['/admin/projects', 'Projects & Galleries', FolderKanban], ['/admin/project-categories', 'Categories', Tags], ['/admin/samples', 'Samples & Materials', LayoutGrid]]],
    ['Website', [
        ['/admin/slides', 'Hero Slider', GalleryHorizontal], ['/admin/services', 'Services', Briefcase],
        ['/admin/team', 'Team', Users], ['/admin/testimonials', 'Testimonials', MessageSquareQuote],
    ]],
    ['Journal', [['/admin/posts', 'Articles', Newspaper], ['/admin/post-categories', 'Categories', Tags]]],
    ['Studio', [['/admin/messages', 'Messages', Inbox], ['/admin/settings', 'Site Settings', Settings], ['/admin/error-logs', 'Error log', Bug], ['/admin/profile', 'My Account', UserCog]]],
];
// Sidebar counters (unread enquiries, open errors), refreshed every minute and on navigation.
const badges = ref({});
const loadBadges = async () => { try { badges.value = (await api.get('/admin/badges', { silent: true })).data; } catch { /* ignore */ } };
let badgeTimer;
onMounted(() => { loadBadges(); badgeTimer = setInterval(loadBadges, 60000); });
onUnmounted(() => clearInterval(badgeTimer));
watch(() => route.path, loadBadges);
const badgeFor = (to) => (to === '/admin/messages' ? badges.value.messages : to === '/admin/error-logs' ? badges.value.errors : 0);
const palette = ref(null);
const isMac = typeof navigator !== 'undefined' && /Mac/.test(navigator.platform);

const active = (to) => (to === '/admin' ? route.path === '/admin' : route.path.startsWith(to));

async function logout() {
    if (!(await confirmAction(t('Sign out?'), t('You will need to log in again to manage the website.'), t('Sign out')))) return;
    await auth.logout();
    router.push('/admin/login');
}
</script>

<template>
    <div class="admin-ui min-h-screen bg-paper lg:pl-72">
        <div v-if="open" class="fixed inset-0 z-40 bg-black/50 lg:hidden" @click="open = false"></div>
        <aside :class="['admin-side fixed inset-y-0 left-0 z-50 flex w-72 flex-col border-r border-line bg-surface transition-transform duration-300 lg:translate-x-0', open ? 'translate-x-0' : '-translate-x-full']">
            <div class="flex h-16 items-center justify-between border-b border-line px-5">
                <RouterLink to="/admin" class="flex items-center gap-2">
                    <img src="/brand/logo.webp" :alt="$t('SS Interior')" class="logo-on-light h-8 dark:hidden" />
                    <img src="/brand/logo-dark.webp" :alt="$t('SS Interior')" class="logo-on-dark hidden h-8 dark:block" />
                    <span class="rounded-md bg-brand/10 px-1.5 py-0.5 text-[10px] font-bold tracking-wider text-brand uppercase">{{ $t("CMS") }}</span>
                </RouterLink>
                <button class="lg:hidden" @click="open = false" :aria-label="$t('Close menu')"><X class="size-5" /></button>
            </div>
            <nav class="flex-1 space-y-5 overflow-y-auto px-4 py-4">
                <div v-for="[title, links] in groups" :key="title">
                    <p v-if="title" class="mb-1.5 px-3 text-[10.5px] font-semibold tracking-[0.18em] text-muted uppercase">{{ $t(title) }}</p>
                    <RouterLink v-for="[to, label, ico] in links" :key="to" :to="to"
                                :class="['side-link flex items-center gap-3 rounded-xl px-3 py-2 text-sm font-medium transition', active(to) ? 'is-on' : 'text-muted hover:bg-surface-2 hover:text-ink']">
                        <component :is="ico" class="size-[18px]" /> <span class="flex-1">{{ $t(label) }}</span>
                        <span v-if="badgeFor(to)" :class="['min-w-5 rounded-full px-1.5 text-center text-[11px] font-bold', active(to) ? 'bg-night/20 text-night' : to.includes('error') ? 'bg-red-500 text-white' : 'bg-gold text-night']">{{ badgeFor(to) > 99 ? '99+' : badgeFor(to) }}</span>
                    </RouterLink>
                </div>
            </nav>
            <div class="border-t border-line p-4">
                <a href="/" target="_blank" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm text-muted hover:bg-surface-2 hover:text-ink"><ExternalLink class="size-[18px]" /> {{ $t("View website") }}</a>
                <button @click="logout" class="flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-sm text-red-500 hover:bg-red-500/10"><LogOut class="size-[18px]" /> {{ $t("Sign out") }}</button>
                <a href="https://rotexit.com" target="_blank" rel="noopener" class="mt-3 block rounded-xl bg-surface-2 px-3 py-2.5 text-center text-[11px] text-muted transition hover:text-ink"> {{ $t("Developed by") }} <span class="font-semibold text-brand">{{ $t("RotexIT") }}</span>
                </a>
            </div>
        </aside>

        <header class="sticky top-0 z-30 flex h-16 items-center justify-between gap-4 admin-top border-b border-line bg-paper/85 px-4 backdrop-blur-xl sm:px-8">
            <button class="grid size-10 place-items-center rounded-xl border border-line lg:hidden" @click="open = true" :aria-label="$t('Open menu')"><Menu class="size-5" /></button>
            <button @click="palette?.show()" class="flex h-10 flex-1 items-center gap-2 rounded-xl border border-line bg-surface px-3 text-sm text-muted transition hover:border-brand/40 sm:max-w-sm">
                <Search class="size-4" /> <span class="flex-1 text-left">{{ $t("Search…") }}</span>
                <kbd class="hidden rounded-md border border-line px-1.5 text-[11px] sm:block">{{ isMac ? '⌘' : 'Ctrl' }} K</kbd>
            </button>
            <div class="hidden flex-1 sm:block"></div>
            <LangToggle />
            <ThemeToggle />
            <RouterLink to="/admin/profile" class="flex items-center gap-3">
                <span class="grid size-10 place-items-center rounded-full bg-brand text-sm font-bold text-brand-ink">{{ auth.user?.name?.[0] }}</span>
                <span class="hidden text-sm sm:block"><span class="block font-semibold">{{ auth.user?.name }}</span><span class="block text-xs text-muted">{{ auth.user?.email }}</span></span>
            </RouterLink>
        </header>

        <main class="admin-main relative p-4 sm:p-8">
            <AdminPageSkeleton v-if="pageBusy" />
            <div v-show="!pageBusy">
            <RouterView v-slot="{ Component, route: r }">
                <Transition name="page" mode="out-in"><component :is="Component" :key="r.fullPath + locale" /></Transition>
            </RouterView>
            </div>
        </main>
        <CommandPalette ref="palette" />
    </div>
</template>
