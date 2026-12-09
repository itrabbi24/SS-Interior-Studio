<script setup>
import { t, fmtDate } from '@/lib/i18n';
import { ref, onMounted } from 'vue';
import { FolderKanban, Images, Briefcase, Users, Newspaper, Inbox, Plus, ArrowRight, BarChart3, Radio, TrendingUp, TrendingDown } from 'lucide-vue-next';
import api from '@/lib/api';
import { useAuth } from '@/stores/auth';
import PageHeader from '@/components/admin/PageHeader.vue';

const auth = useAuth();
const data = ref(null);
onMounted(async () => (data.value = (await api.get('/admin/dashboard')).data));
// Analytics summary (last 7 days) - same endpoint as Admin > Analytics
const stats = ref(null);
onMounted(async () => (stats.value = (await api.get('/admin/analytics', { params: { days: 7 } })).data));
const peak = (s) => Math.max(1, ...s.map((d) => d.visitors));
const dayName = (d) => fmtDate(d + 'T00:00', { weekday: 'short' });
const cards = [
    ['projects', 'Projects', FolderKanban, '/admin/projects'], ['photos', 'Gallery photos', Images, '/admin/projects'],
    ['services', 'Services', Briefcase, '/admin/services'], ['team', 'Team members', Users, '/admin/team'],
    ['posts', 'Articles', Newspaper, '/admin/posts'], ['unread', 'Unread messages', Inbox, '/admin/messages'],
];
const ago = (d) => {
    const s = (Date.now() - new Date(d)) / 1000;
    if (s < 3600) return `${Math.max(1, Math.round(s / 60))}m ago`;
    if (s < 86400) return `${Math.round(s / 3600)}h ago`;
    return fmtDate(d, { day: 'numeric', month: 'short' });
};
const hello = () => { const h = new Date().getHours(); return t(h < 12 ? 'Good morning' : h < 18 ? 'Good afternoon' : 'Good evening'); };
</script>

<template>
    <div>
        <PageHeader :title="`${hello()}, ${auth.user?.name?.split(' ')[0] || ''}`" :subtitle="$t('Here’s what’s happening on your website.')">
            <RouterLink to="/admin/projects/new" class="btn-brand"><Plus class="size-4" /> {{ $t("New project") }}</RouterLink>
        </PageHeader>
        <div class="grid grid-cols-2 gap-4 md:grid-cols-3 xl:grid-cols-6">
            <RouterLink v-for="([k, label, ico, to], i) in cards" :key="k" :to="to" :class="['stat-card card group relative overflow-hidden p-5 transition hover:-translate-y-0.5', `tone-${i % 6}`]">
                <span :class="['stat-ico grid size-10 place-items-center rounded-xl transition group-hover:scale-110', k === 'unread' && data?.stats.unread ? '!bg-red-500/15 !text-red-500' : '']"><component :is="ico" class="size-5" /></span>
                <p class="mt-4 font-display text-4xl">{{ $n(data?.stats[k] ?? "—") }}</p>
                <p class="text-xs text-muted">{{ $t(label) }}</p>
            </RouterLink>
        </div>
        <!-- Visitor summary, last 7 days -->
        <RouterLink v-if="stats" to="/admin/analytics" class="card mt-6 grid gap-6 p-6 transition hover:border-brand/40 lg:grid-cols-[1fr_1.4fr_1fr]">
            <div>
                <p class="flex items-center gap-2 text-sm text-muted"><BarChart3 class="size-4 text-brand" /> {{ $t("Visitors · last 7 days") }}</p>
                <p class="mt-3 font-display text-4xl">{{ $n(stats.totals.visitors) }}</p>
                <p v-if="stats.totals.change !== null" :class="['mt-1 inline-flex items-center gap-1 text-xs font-medium', stats.totals.change >= 0 ? 'text-emerald-600 dark:text-emerald-400' : 'text-red-500']">
                    <component :is="stats.totals.change >= 0 ? TrendingUp : TrendingDown" class="size-3.5" /> {{ stats.totals.change >= 0 ? '+' : '' }}{{ stats.totals.change }}{{ $t("% vs previous week") }} </p>
                <div class="mt-4 flex gap-5 text-sm">
                    <div><p class="font-semibold">{{ $n(stats.totals.views) }}</p><p class="text-xs text-muted">{{ $t("page views") }}</p></div>
                    <div><p class="font-semibold">{{ stats.totals.today }}</p><p class="text-xs text-muted">{{ $t("today") }}</p></div>
                    <div><p class="flex items-center gap-1.5 font-semibold">{{ stats.totals.online }} <span v-if="stats.totals.online" class="size-2 animate-pulse rounded-full bg-emerald-500"></span></p><p class="text-xs text-muted">{{ $t("right now") }}</p></div>
                </div>
            </div>
            <div class="flex h-32 items-end gap-1.5">
                <div v-for="d in stats.series" :key="d.date" class="flex h-full flex-1 flex-col items-center justify-end gap-1" :title="`${d.visitors} visitors · ${d.views} views`">
                    <span class="text-[10px] tabular-nums text-muted">{{ $n(d.visitors) }}</span>
                    <div class="w-full rounded-t-[4px] bg-brand" :style="{ height: d.visitors ? `${Math.max(3, (d.visitors / peak(stats.series)) * 80)}%` : '2px', opacity: d.visitors ? 1 : 0.25 }"></div>
                    <span class="text-[10px] text-muted">{{ dayName(d.date) }}</span>
                </div>
            </div>
            <div class="text-sm">
                <p class="mb-2 text-xs text-muted">{{ $t("Top pages") }}</p>
                <p v-for="p in stats.pages.slice(0, 3)" :key="p.label" class="flex justify-between gap-3 border-b border-line py-1.5 last:border-0">
                    <span class="truncate">{{ (p.title || p.label).replace(/\s*\|\s*SS Interior Studio$/, '') }}</span><span class="tabular-nums text-muted">{{ $n(p.views) }}</span>
                </p>
                <p v-if="!stats.pages.length" class="text-muted">{{ $t("No visits yet.") }}</p>
                <p class="mt-3 inline-flex items-center gap-1 text-brand">{{ $t("Full analytics") }} <ArrowRight class="size-3.5" /></p>
            </div>
        </RouterLink>
        <div class="mt-8 grid gap-6 xl:grid-cols-2">
            <section class="card p-6">
                <div class="mb-4 flex items-center justify-between"><h2 class="text-xl">{{ $t("Latest messages") }}</h2><RouterLink to="/admin/messages" class="inline-flex items-center gap-1 text-sm text-brand">{{ $t("All") }} <ArrowRight class="size-3.5" /></RouterLink></div>
                <p v-if="data && !data.messages.length" class="py-8 text-center text-sm text-muted">{{ $t("No messages yet.") }}</p>
                <RouterLink v-for="m in data?.messages" :key="m.id" :to="{ path: '/admin/messages', query: { open: m.id } }" class="flex items-start gap-3 border-b border-line py-3 last:border-0">
                    <span :class="['mt-2 size-2 shrink-0 rounded-full', m.read_at ? 'bg-transparent' : 'bg-brand']"></span>
                    <div class="min-w-0 flex-1"><p class="flex justify-between gap-2 text-sm font-semibold">{{ m.name }} <span class="text-xs font-normal text-muted">{{ ago(m.created_at) }}</span></p><p class="truncate text-sm text-muted">{{ m.message }}</p></div>
                </RouterLink>
            </section>
            <section class="card p-6">
                <div class="mb-4 flex items-center justify-between"><h2 class="text-xl">{{ $t("Recently updated projects") }}</h2><RouterLink to="/admin/projects" class="inline-flex items-center gap-1 text-sm text-brand">{{ $t("All") }} <ArrowRight class="size-3.5" /></RouterLink></div>
                <RouterLink v-for="p in data?.projects" :key="p.id" :to="`/admin/projects/${p.id}`" class="flex items-center gap-4 border-b border-line py-3 last:border-0">
                    <img v-if="p.cover_url" :src="p.cover_url" alt="" class="size-12 rounded-lg object-cover" />
                    <div class="min-w-0 flex-1"><p class="truncate text-sm font-semibold">{{ p.title }}</p><p class="text-xs text-muted">{{ p.category?.name }} · {{ $n(p.images_count) }} {{ $t("photos") }}</p></div>
                    <span :class="['rounded-full px-2 py-0.5 text-[11px]', p.is_published ? 'bg-emerald-500/15 text-emerald-600' : 'bg-surface-2 text-muted']">{{ p.is_published ? $t('Live') : $t('Draft') }}</span>
                </RouterLink>
            </section>
        </div>
    </div>
</template>
