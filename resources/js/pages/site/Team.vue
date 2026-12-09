<script setup>
import { t } from '@/lib/i18n';
import { ref, onMounted, computed } from 'vue';
import api from '@/lib/api';
import { useSeo } from '@/lib/seo';
import { useSite } from '@/stores/site';
import PageHero from '@/components/site/PageHero.vue';
import TeamCard from '@/components/site/TeamCard.vue';
import Skeleton from '@/components/site/Skeleton.vue';
import CtaBand from '@/components/site/CtaBand.vue';

/*
 * Team page. Two independent CMS choices (Admin -> Team):
 *  - template: grouped (by department) | pyramid (rows by member level, top = 1) | table (flat list)
 *  - layout:   card style used inside grouped / pyramid (cards, overlay, grid, circle, minimal)
 */
useSeo(() => ({ title: t('Our Team'), description: t('Meet the architects, engineers and craftsmen behind SS Interior Studio.') }));
const site = useSite();
const departments = ref(null);
const layout = computed(() => site.settings.appearance?.team_layout || 'cards');
const template = computed(() => site.settings.appearance?.team_template || 'grouped');
// Centred flex rows (client request): an incomplete last row sits in the middle instead of hugging the left.
const gridFor = () => (layout.value === 'circle' ? 'flex flex-wrap justify-center gap-x-6 gap-y-12' : layout.value === 'minimal' ? 'flex flex-wrap justify-center gap-x-10' : 'flex flex-wrap justify-center gap-4 sm:gap-5');
const itemFor = () => (layout.value === 'minimal'
    ? 'w-full sm:w-[calc(50%-1.25rem)] lg:w-[calc(33.333%-1.75rem)]'
    : 'w-[calc(50%-0.5rem)] sm:w-[calc(50%-0.625rem)] md:w-[calc(33.333%-0.84rem)] lg:w-[calc(25%-0.94rem)]');

const everyone = computed(() => (departments.value || []).flatMap((d, k) => d.members.map((m) => ({ ...m, dept: d.name, _lvl: m.level || k + 1 }))));
// Pyramid: one centred row per level. Members without a level take their department's position.
const rows = computed(() => {
    const map = new Map();
    for (const m of everyone.value) map.set(m._lvl, [...(map.get(m._lvl) || []), m]);
    return [...map.entries()].sort((a, b) => a[0] - b[0]).map(([, list]) => list);
});
// Top two rows: full cards, shrinking. Lower rows: compact round avatars so the base stays tidy even with many people.
const pyramidWidth = (i) => ['w-60 sm:w-72', 'w-48 sm:w-56', 'w-36 sm:w-40'][Math.min(i, 2)];
const pyramidLayout = (i) => (i >= 2 || layout.value === 'minimal' ? 'circle' : layout.value);

onMounted(async () => (departments.value = (await api.get('/team')).data));
</script>

<template>
    <PageHero :eyebrow="$t('Our team')" :title="$t('Meet our *team*')" :text="$t('Architects, engineers, managers and master craftsmen — one in-house team from first sketch to final coat of paint.')" />

    <section class="deco-glow container-x pt-14">
        <div v-if="!departments" class="grid grid-cols-2 gap-5 lg:grid-cols-4"><Skeleton v-for="n in 8" :key="n" class="aspect-[3/4]" /></div>

        <!-- PYRAMID -->
        <div v-else-if="template === 'pyramid'" class="space-y-12">
            <div v-for="(row, i) in rows" :key="i" class="relative">
                <span v-if="i" class="absolute -top-8 left-1/2 h-6 border-l border-dashed border-line"></span>
                <div :class="['flex flex-wrap justify-center', i >= 2 ? 'gap-x-4 gap-y-8' : 'gap-5']">
                    <div v-for="(m, k) in row" :key="m.id" :class="pyramidWidth(i)" v-reveal="k * 60">
                        <TeamCard :member="m" :layout="pyramidLayout(i)" />
                    </div>
                </div>
            </div>
        </div>

        <!-- TABLE -->
        <div v-else-if="template === 'table'" class="overflow-hidden rounded-3xl border border-line bg-surface">
            <table class="w-full text-left text-sm">
                <thead class="bg-surface-2 text-xs tracking-wider text-muted uppercase">
                    <tr><th class="px-5 py-4">{{ $t("Name") }}</th><th class="hidden px-5 py-4 sm:table-cell">{{ $t("Designation") }}</th><th class="hidden px-5 py-4 md:table-cell">{{ $t("Department") }}</th><th class="hidden px-5 py-4 lg:table-cell">{{ $t("Qualifications") }}</th></tr>
                </thead>
                <tbody class="divide-y divide-line">
                    <tr v-for="m in everyone" :key="m.id" class="transition hover:bg-surface-2/60">
                        <td class="px-5 py-3">
                            <div class="flex items-center gap-3">
                                <img v-if="m.photo_url" :src="m.photo_url" :alt="m.name" loading="lazy" class="size-11 rounded-full object-cover object-top" />
                                <span v-else class="grid size-11 place-items-center rounded-full bg-brand/10 font-display text-brand">{{ m.name[0] }}</span>
                                <div><p class="font-semibold">{{ m.name }}</p><p class="text-xs text-muted sm:hidden">{{ m.designation }}</p></div>
                            </div>
                        </td>
                        <td class="hidden px-5 py-3 text-brand sm:table-cell">{{ m.designation }}</td>
                        <td class="hidden px-5 py-3 text-muted md:table-cell">{{ m.dept }}</td>
                        <td class="hidden px-5 py-3 text-xs text-muted lg:table-cell">{{ (m.qualifications || []).join(' · ') }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- GROUPED (default) -->
        <div v-else class="space-y-16">
            <div v-for="d in departments" :key="d.id">
                <div class="mb-8 flex items-center justify-center gap-5" v-reveal>
                    <h2 class="text-2xl sm:text-3xl">{{ d.name }}</h2>
                    <span class="h-px flex-1 bg-line"></span>
                    <span class="text-sm text-muted">{{ $n(d.members.length) }}</span>
                </div>
                <div :class="gridFor()">
                    <div v-for="(m, i) in d.members" :key="m.id" :class="itemFor()" v-reveal="(i % 4) * 70"><TeamCard :member="m" :layout="layout" /></div>
                </div>
            </div>
        </div>
    </section>
    <CtaBand />
</template>
