<script setup>
import { fmtDate, fmtNumber } from '@/lib/i18n';
import { ref, computed, watch, onMounted } from 'vue';
import { Users, Eye, CalendarDays, Radio, Inbox, TrendingUp, TrendingDown, Smartphone, Monitor, Tablet, Globe, Table2, BarChart3 } from 'lucide-vue-next';
import api from '@/lib/api';
import PageHeader from '@/components/admin/PageHeader.vue';

/*
 * Built-in visitor analytics (no cookies; daily-hashed visitors). Data: GET /admin/analytics?days=7|30|90.
 * Chart: one series (unique visitors per day) -> brand colour, no legend, hover tooltip per bar, table view toggle.
 */
const days = ref(30);
const r = ref(null);
const asTable = ref(false);
const hover = ref(-1);
const load = async () => (r.value = (await api.get('/admin/analytics', { params: { days: days.value } })).data);
watch(days, load);
onMounted(load);

const max = computed(() => Math.max(1, ...(r.value?.series || []).map((d) => d.visitors)));
const ticks = computed(() => { const m = max.value; const step = Math.max(1, Math.ceil(m / 4)); return [0, step, step * 2, step * 3, step * 4]; });
const top = computed(() => ticks.value[4]);
const fmtDay = (d, long) => fmtDate(d + 'T00:00', long ? { weekday: 'short', day: 'numeric', month: 'short' } : { day: 'numeric', month: 'short' });
const showLabel = (i) => { const n = r.value.series.length; const every = n > 45 ? 15 : n > 14 ? 5 : 1; return i % every === 0 || i === n - 1; };
const pct = (v, list) => { const t = list.reduce((a, b) => a + b.views, 0); return t ? Math.round((v / t) * 100) : 0; };
const DEVICE = { mobile: Smartphone, desktop: Monitor, tablet: Tablet };
const nice = (n) => fmtNumber(n);
</script>

<template>
    <div>
        <PageHeader :title="$t('Analytics')" :subtitle="$t('Who visits the website — counted privately, without cookies. Your own visits while logged in are not counted.')">
            <div class="flex rounded-xl border border-line p-1">
                <button v-for="d in [7, 30, 90]" :key="d" @click="days = d"
                        :class="['rounded-lg px-3 py-1.5 text-sm font-medium transition', days === d ? 'bg-brand text-brand-ink' : 'text-muted hover:text-ink']">{{ d }} {{ $t("days") }}</button>
            </div>
        </PageHeader>

        <template v-if="r">
            <!-- Headline numbers -->
            <div class="grid grid-cols-2 gap-4 lg:grid-cols-5">
                <div class="card p-5">
                    <div class="flex items-center gap-2 text-sm text-muted"><Users class="size-4" /> {{ $t("Visitors") }}</div>
                    <p class="mt-2 font-display text-3xl">{{ nice(r.totals.visitors) }}</p>
                    <p v-if="r.totals.change !== null" :class="['mt-1 inline-flex items-center gap-1 text-xs font-medium', r.totals.change >= 0 ? 'text-emerald-600 dark:text-emerald-400' : 'text-red-500']">
                        <component :is="r.totals.change >= 0 ? TrendingUp : TrendingDown" class="size-3.5" />
                        {{ r.totals.change >= 0 ? '+' : '' }}{{ r.totals.change }}{{ $t("% vs previous") }} {{ r.days }} {{ $t("days") }} </p>
                </div>
                <div class="card p-5"><div class="flex items-center gap-2 text-sm text-muted"><Eye class="size-4" /> {{ $t("Page views") }}</div><p class="mt-2 font-display text-3xl">{{ nice(r.totals.views) }}</p></div>
                <div class="card p-5"><div class="flex items-center gap-2 text-sm text-muted"><CalendarDays class="size-4" /> {{ $t("Today") }}</div><p class="mt-2 font-display text-3xl">{{ nice(r.totals.today) }}</p></div>
                <div class="card p-5">
                    <div class="flex items-center gap-2 text-sm text-muted"><Radio class="size-4" /> {{ $t("Right now") }}</div>
                    <p class="mt-2 flex items-center gap-2 font-display text-3xl">{{ r.totals.online }} <span v-if="r.totals.online" class="size-2.5 animate-pulse rounded-full bg-emerald-500"></span></p>
                    <p class="mt-1 text-xs text-muted">{{ $t("active in last 5 min") }}</p>
                </div>
                <div class="card col-span-2 p-5 lg:col-span-1">
                    <div class="flex items-center gap-2 text-sm text-muted"><Inbox class="size-4" /> {{ $t("Enquiries") }}</div>
                    <p class="mt-2 font-display text-3xl">{{ r.totals.enquiries }}</p>
                    <p class="mt-1 text-xs text-muted">{{ r.totals.conversion }}{{ $t("% of visitors got in touch") }}</p>
                </div>
            </div>

            <!-- Daily visitors -->
            <section class="card mt-6 p-5 sm:p-6">
                <div class="mb-5 flex items-center justify-between gap-3">
                    <h2 class="text-lg">{{ $t("Visitors per day") }}</h2>
                    <button class="btn-ghost py-1.5 text-xs" @click="asTable = !asTable">
                        <component :is="asTable ? BarChart3 : Table2" class="size-4" /> {{ asTable ? $t('Chart') : $t('Table') }}
                    </button>
                </div>

                <div v-if="!asTable" class="relative pl-8">
                    <!-- recessive grid + y axis -->
                    <div class="pointer-events-none absolute inset-0 bottom-6 left-8">
                        <div v-for="t in ticks" :key="t" class="absolute inset-x-0 border-t border-line/70" :style="{ bottom: `${(t / top) * 100}%` }">
                            <span class="absolute -top-2 -left-8 w-6 text-right text-[10px] text-muted tabular-nums">{{ t }}</span>
                        </div>
                    </div>
                    <div class="relative flex h-56 items-end gap-[2px] pb-6" @mouseleave="hover = -1">
                        <div v-for="(d, i) in r.series" :key="d.date" class="group relative flex h-full flex-1 cursor-default items-end" @mouseenter="hover = i">
                            <div :class="['w-full rounded-t-[4px] transition-colors', hover === i ? 'bg-gold' : 'bg-brand']"
                                 :style="{ height: d.visitors ? `${Math.max(2, (d.visitors / top) * 100)}%` : '0' }"></div>
                            <span v-if="showLabel(i)" class="absolute -bottom-6 left-1/2 -translate-x-1/2 text-[10px] whitespace-nowrap text-muted">{{ fmtDay(d.date) }}</span>
                            <div v-if="hover === i" class="pointer-events-none absolute bottom-full left-1/2 z-10 mb-2 -translate-x-1/2 rounded-xl border border-line bg-surface px-3 py-2 text-xs whitespace-nowrap shadow-xl">
                                <p class="font-semibold">{{ fmtDay(d.date, true) }}</p>
                                <p class="mt-0.5 text-muted"><span class="font-semibold text-ink">{{ $n(d.visitors) }}</span> {{ $t("visitors ·") }} <span class="font-semibold text-ink">{{ $n(d.views) }}</span> {{ $t("views") }}</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div v-else class="max-h-72 overflow-y-auto">
                    <table class="w-full text-sm">
                        <thead class="sticky top-0 bg-surface text-left text-xs text-muted"><tr><th class="py-2">{{ $t("Date") }}</th><th class="py-2 text-right">{{ $t("Visitors") }}</th><th class="py-2 text-right">{{ $t("Page views") }}</th></tr></thead>
                        <tbody class="divide-y divide-line">
                            <tr v-for="d in [...r.series].reverse()" :key="d.date"><td class="py-2">{{ fmtDay(d.date, true) }}</td><td class="py-2 text-right tabular-nums">{{ $n(d.visitors) }}</td><td class="py-2 text-right tabular-nums">{{ $n(d.views) }}</td></tr>
                        </tbody>
                    </table>
                </div>
                <p v-if="!r.totals.views" class="mt-4 text-center text-sm text-muted">{{ $t("No visits recorded yet — numbers appear as soon as people open the website.") }}</p>
            </section>

            <div class="mt-6 grid gap-6 lg:grid-cols-3">
                <!-- Top pages -->
                <section class="card p-5 sm:p-6 lg:col-span-2">
                    <h2 class="mb-4 text-lg">{{ $t("Most viewed pages") }}</h2>
                    <ul class="space-y-3">
                        <li v-for="p in r.pages" :key="p.label" class="text-sm">
                            <div class="flex items-baseline justify-between gap-3">
                                <a :href="p.label" target="_blank" class="truncate font-medium hover:text-brand">{{ (p.title || p.label).replace(/\s*\|\s*SS Interior Studio$/, '') }}</a>
                                <span class="shrink-0 text-xs text-muted tabular-nums"><b class="text-ink">{{ $n(p.views) }}</b> {{ $t("views ·") }} {{ $n(p.visitors) }} {{ $t("visitors") }}</span>
                            </div>
                            <div class="mt-1.5 h-1.5 overflow-hidden rounded-full bg-surface-2"><div class="h-full rounded-full bg-brand" :style="{ width: `${(p.views / r.pages[0].views) * 100}%` }"></div></div>
                            <p class="mt-0.5 truncate text-[11px] text-muted">{{ p.label }}</p>
                        </li>
                        <li v-if="!r.pages.length" class="py-6 text-center text-sm text-muted">{{ $t("No data yet.") }}</li>
                    </ul>
                </section>

                <div class="space-y-6">
                    <!-- Devices -->
                    <section class="card p-5 sm:p-6">
                        <h2 class="mb-4 text-lg">{{ $t("Devices") }}</h2>
                        <ul class="space-y-3">
                            <li v-for="d in r.devices" :key="d.label" class="flex items-center gap-3 text-sm">
                                <component :is="DEVICE[d.label] || Monitor" class="size-4 text-muted" />
                                <span class="w-16 capitalize">{{ $t(d.label) }}</span>
                                <div class="h-1.5 flex-1 overflow-hidden rounded-full bg-surface-2"><div class="h-full rounded-full bg-brand" :style="{ width: `${pct(d.views, r.devices)}%` }"></div></div>
                                <span class="w-10 text-right text-xs tabular-nums">{{ pct(d.views, r.devices) }}%</span>
                            </li>
                            <li v-if="!r.devices.length" class="text-sm text-muted">{{ $t("No data yet.") }}</li>
                        </ul>
                    </section>
                    <!-- Sources -->
                    <section class="card p-5 sm:p-6">
                        <h2 class="mb-1 text-lg">{{ $t("Where visitors come from") }}</h2>
                        <p class="mb-4 text-xs text-muted">{{ $t("Direct visits (typed URL, bookmarks, WhatsApp links) aren't listed.") }}</p>
                        <ul class="space-y-2.5">
                            <li v-for="s in r.sources" :key="s.label" class="flex items-center gap-3 text-sm">
                                <Globe class="size-4 text-muted" />
                                <span class="flex-1 truncate">{{ s.label }}</span>
                                <span class="text-xs tabular-nums text-muted">{{ $n(s.visitors) }} {{ $t("visitors") }}</span>
                            </li>
                            <li v-if="!r.sources.length" class="flex items-center gap-2 text-sm text-muted"><Globe class="size-4" /> {{ $t("No referrals yet.") }}</li>
                        </ul>
                    </section>
                    <!-- Browsers -->
                    <section class="card p-5 sm:p-6">
                        <h2 class="mb-4 text-lg">{{ $t("Browsers") }}</h2>
                        <div class="flex flex-wrap gap-2">
                            <span v-for="b in r.browsers" :key="b.label" class="rounded-full bg-surface-2 px-3 py-1 text-xs">{{ b.label }} <b class="ml-1">{{ pct(b.views, r.browsers) }}%</b></span>
                            <span v-if="!r.browsers.length" class="text-sm text-muted">{{ $t("No data yet.") }}</span>
                        </div>
                    </section>
                </div>
            </div>
        </template>
    </div>
</template>
