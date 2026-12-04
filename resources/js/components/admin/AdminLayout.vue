<script setup>
import { ref, watch } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import {
    LayoutDashboard, Bug, Images, Briefcase, FolderKanban, Tags, Users, Newspaper, MessageSquareQuote, Inbox, Settings,
    LogOut, Menu, X, ExternalLink, UserCog, GalleryHorizontal,
} from 'lucide-vue-next';
import { useAuth } from '@/stores/auth';
import { pageBusy, startPage } from '@/lib/loading';
import AdminPageSkeleton from './AdminPageSkeleton.vue';
import { confirmAction } from '@/lib/confirm';
import ThemeToggle from '@/components/site/ThemeToggle.vue';

const auth = useAuth();
const route = useRoute();
const router = useRouter();
const open = ref(false);
watch(() => route.fullPath, () => (open.value = false));
// Skeleton until the new page's first data arrives (slow internet).
watch(() => route.path, () => startPage(), { immediate: true });

const groups = [
    ['', [['/admin', 'Dashboard', LayoutDashboard]]],
    ['Portfolio', [['/admin/projects', 'Projects & Galleries', FolderKanban], ['/admin/project-categories', 'Categories', Tags]]],
    ['Website', [
        ['/admin/slides', 'Hero Slider', GalleryHorizontal], ['/admin/services', 'Services', Briefcase],
        ['/admin/team', 'Team', Users], ['/admin/testimonials', 'Testimonials', MessageSquareQuote],
    ]],
    ['Journal', [['/admin/posts', 'Articles', Newspaper], ['/admin/post-categories', 'Categories', Tags]]],
    ['Studio', [['/admin/messages', 'Messages', Inbox], ['/admin/settings', 'Site Settings', Settings], ['/admin/error-logs', 'Error log', Bug], ['/admin/profile', 'My Account', UserCog]]],
];
const active = (to) => (to === '/admin' ? route.path === '/admin' : route.path.startsWith(to));

async function logout() {
    if (!(await confirmAction('Sign out?', 'You will need to log in again to manage the website.', 'Sign out'))) return;
    await auth.logout();
    router.push('/admin/login');
}
</script>

<template>
    <div class="min-h-screen bg-paper lg:pl-72">
        <div v-if="open" class="fixed inset-0 z-40 bg-black/50 lg:hidden" @click="open = false"></div>
        <aside :class="['fixed inset-y-0 left-0 z-50 flex w-72 flex-col border-r border-line bg-surface transition-transform duration-300 lg:translate-x-0', open ? 'translate-x-0' : '-translate-x-full']">
            <div class="flex h-16 items-center justify-between border-b border-line px-5">
                <RouterLink to="/admin" class="flex items-center gap-2">
                    <img src="/brand/logo.webp" alt="SS Interior" class="h-8 dark:hidden" />
                    <img src="/brand/logo-dark.webp" alt="SS Interior" class="hidden h-8 dark:block" />
                    <span class="rounded-md bg-brand/10 px-1.5 py-0.5 text-[10px] font-bold tracking-wider text-brand uppercase">CMS</span>
                </RouterLink>
                <button class="lg:hidden" @click="open = false" aria-label="Close menu"><X class="size-5" /></button>
            </div>
            <nav class="flex-1 space-y-6 overflow-y-auto p-4">
                <div v-for="[title, links] in groups" :key="title">
                    <p v-if="title" class="mb-2 px-3 text-[11px] font-semibold tracking-[0.18em] text-muted uppercase">{{ title }}</p>
                    <RouterLink v-for="[to, label, ico] in links" :key="to" :to="to"
                                :class="['flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition', active(to) ? 'bg-brand text-brand-ink shadow-lg shadow-brand/20' : 'text-muted hover:bg-surface-2 hover:text-ink']">
                        <component :is="ico" class="size-[18px]" /> {{ label }}
                    </RouterLink>
                </div>
            </nav>
            <div class="border-t border-line p-4">
                <a href="/" target="_blank" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm text-muted hover:bg-surface-2 hover:text-ink"><ExternalLink class="size-[18px]" /> View website</a>
                <button @click="logout" class="flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-sm text-red-500 hover:bg-red-500/10"><LogOut class="size-[18px]" /> Sign out</button>
            </div>
        </aside>

        <header class="sticky top-0 z-30 flex h-16 items-center justify-between gap-4 border-b border-line bg-paper/85 px-4 backdrop-blur-xl sm:px-8">
            <button class="grid size-10 place-items-center rounded-xl border border-line lg:hidden" @click="open = true" aria-label="Open menu"><Menu class="size-5" /></button>
            <div class="flex-1"></div>
            <ThemeToggle />
            <RouterLink to="/admin/profile" class="flex items-center gap-3">
                <span class="grid size-10 place-items-center rounded-full bg-brand text-sm font-bold text-brand-ink">{{ auth.user?.name?.[0] }}</span>
                <span class="hidden text-sm sm:block"><span class="block font-semibold">{{ auth.user?.name }}</span><span class="block text-xs text-muted">{{ auth.user?.email }}</span></span>
            </RouterLink>
        </header>

        <main class="p-4 sm:p-8">
            <AdminPageSkeleton v-if="pageBusy" />
            <div v-show="!pageBusy">
            <RouterView v-slot="{ Component, route: r }">
                <Transition name="page" mode="out-in"><component :is="Component" :key="r.fullPath" /></Transition>
            </RouterView>
            </div>
        </main>
    </div>
</template>
