<script setup>
import { computed } from 'vue';
// Four visual styles selectable by the client in Admin → Settings → Appearance → Team layout.
const props = defineProps({ member: Object, layout: { type: String, default: 'cards' }, large: Boolean });
const initials = computed(() => props.member.name.split(/\s+/).filter((w) => /^[A-Za-z]/.test(w)).slice(0, 2).map((w) => w[0]).join(''));
</script>

<template>
    <!-- spotlight (v5 default): full photo, frosted name panel, qualifications slide up on hover -->
    <article v-if="layout === 'spotlight'" class="group relative overflow-hidden rounded-[1.75rem] bg-surface-2 shadow-sm transition duration-500 hover:-translate-y-1.5 hover:shadow-2xl hover:shadow-brand/20">
        <div class="relative aspect-[4/5]">
            <img v-if="member.photo_url" :src="member.photo_url" :alt="member.name" loading="lazy" class="size-full object-cover object-top transition duration-[1.2s] group-hover:scale-105" />
            <div v-else class="grid size-full place-items-center bg-gradient-to-br from-brand/30 via-surface-2 to-gold/25">
                <span class="grid size-20 place-items-center rounded-full border border-white/40 bg-white/20 font-display text-2xl text-ink backdrop-blur">{{ initials }}</span>
            </div>
            <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-black/0 to-transparent opacity-0 transition duration-500 group-hover:opacity-100"></div>
            <span class="absolute top-3 right-3 h-1 w-6 rounded-full bg-gold transition-all duration-500 group-hover:w-10"></span>
        </div>
        <div class="absolute inset-x-2.5 bottom-2.5 rounded-2xl border border-white/30 bg-white/75 p-3.5 text-neutral-900 backdrop-blur-md transition duration-500 dark:border-white/10 dark:bg-black/55 dark:text-white sm:inset-x-3 sm:bottom-3">
            <h3 class="text-[15px] leading-snug sm:text-base">{{ member.name }}</h3>
            <p class="text-xs font-medium text-brand dark:text-gold">{{ member.designation }}</p>
            <div v-if="member.qualifications?.length" class="grid grid-rows-[0fr] opacity-0 transition-all duration-500 group-hover:grid-rows-[1fr] group-hover:opacity-100">
                <p class="overflow-hidden text-[11px] leading-relaxed text-neutral-600 dark:text-white/70"><span class="block pt-1.5">{{ member.qualifications.join(' · ') }}</span></p>
            </div>
        </div>
    </article>

    <!-- cards (v3 look): portrait photo, clean info panel below -->
    <article v-else-if="layout === 'cards'" class="group overflow-hidden rounded-2xl border border-line bg-surface transition hover:-translate-y-1 hover:shadow-xl">
        <div class="relative aspect-[4/5] overflow-hidden bg-surface-2">
            <img v-if="member.photo_url" :src="member.photo_url" :alt="member.name" loading="lazy" class="size-full object-cover object-top transition duration-700 group-hover:scale-[1.03]" />
            <div v-else class="grid size-full place-items-center bg-gradient-to-br from-brand/20 to-gold/15">
                <span class="grid size-20 place-items-center rounded-full bg-paper font-display text-2xl text-brand shadow">{{ initials }}</span>
            </div>
        </div>
        <div class="p-4 sm:p-5">
            <h3 class="text-base leading-snug sm:text-lg">{{ member.name }}</h3>
            <p class="mt-0.5 text-sm text-brand">{{ member.designation }}</p>
            <div v-if="member.qualifications?.length" class="mt-3 flex flex-wrap gap-1.5">
                <span v-for="q in member.qualifications" :key="q" class="rounded-full bg-surface-2 px-2 py-0.5 text-[11px] text-muted">{{ q }}</span>
            </div>
        </div>
    </article>

    <!-- overlay: v2 "cards" style (photo with dark overlay), kept selectable -->
    <article v-else-if="layout === 'overlay'" class="group relative overflow-hidden rounded-2xl bg-surface-2">
        <div :class="['relative', large ? 'aspect-[4/5]' : 'aspect-[3/4]']">
            <img v-if="member.photo_url" :src="member.photo_url" :alt="member.name" loading="lazy" class="size-full object-cover transition duration-700 group-hover:scale-105" />
            <div v-else class="grid size-full place-items-center bg-gradient-to-br from-brand/25 via-surface-2 to-gold/20">
                <span class="font-display text-6xl text-ink/30">{{ initials }}</span>
            </div>
            <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-transparent to-transparent"></div>
        </div>
        <div class="absolute inset-x-0 bottom-0 p-5 text-white">
            <h3 class="text-xl">{{ member.name }}</h3>
            <p class="mt-1 text-sm text-white/75">{{ member.designation }}</p>
            <ul v-if="member.qualifications?.length" class="mt-3 max-h-0 space-y-0.5 overflow-hidden text-xs text-white/70 transition-all duration-500 group-hover:max-h-40">
                <li v-for="q in member.qualifications" :key="q">· {{ q }}</li>
            </ul>
        </div>
    </article>

    <!-- circle: round avatar, centred text -->
    <article v-else-if="layout === 'circle'" class="text-center">
        <div class="mx-auto size-36 overflow-hidden rounded-full border-4 border-surface bg-surface-2 shadow-lg ring-1 ring-line sm:size-40">
            <img v-if="member.photo_url" :src="member.photo_url" :alt="member.name" loading="lazy" class="size-full object-cover" />
            <span v-else class="grid size-full place-items-center bg-gradient-to-br from-brand/25 to-gold/20 font-display text-4xl text-ink/40">{{ initials }}</span>
        </div>
        <h3 class="mt-4 text-lg">{{ member.name }}</h3>
        <p class="text-sm text-muted">{{ member.designation }}</p>
        <p v-if="member.qualifications?.length" class="mt-1 text-xs text-muted/80">{{ member.qualifications.join(' · ') }}</p>
    </article>

    <!-- minimal: text row, ideal for large teams -->
    <article v-else-if="layout === 'minimal'" class="flex items-center gap-4 border-b border-line py-4">
        <div class="size-12 shrink-0 overflow-hidden rounded-full bg-surface-2">
            <img v-if="member.photo_url" :src="member.photo_url" :alt="member.name" loading="lazy" class="size-full object-cover" />
            <span v-else class="grid size-full place-items-center text-sm font-semibold text-muted">{{ initials }}</span>
        </div>
        <div class="min-w-0">
            <h3 class="font-sans text-base font-semibold tracking-normal">{{ member.name }}</h3>
            <p class="truncate text-sm text-muted">{{ member.designation }}<template v-if="member.qualifications?.length"> — {{ member.qualifications.join(', ') }}</template></p>
        </div>
    </article>

    <!-- grid: bordered card with square photo -->
    <article v-else class="card overflow-hidden transition hover:-translate-y-1 hover:shadow-xl">
        <div class="aspect-square bg-surface-2">
            <img v-if="member.photo_url" :src="member.photo_url" :alt="member.name" loading="lazy" class="size-full object-cover" />
            <span v-else class="grid size-full place-items-center bg-gradient-to-br from-brand/20 to-gold/15 font-display text-5xl text-ink/30">{{ initials }}</span>
        </div>
        <div class="p-5">
            <h3 class="text-lg">{{ member.name }}</h3>
            <p class="text-sm text-gold">{{ member.designation }}</p>
            <ul v-if="member.qualifications?.length" class="mt-2 space-y-0.5 text-xs text-muted"><li v-for="q in member.qualifications" :key="q">{{ q }}</li></ul>
        </div>
    </article>
</template>
