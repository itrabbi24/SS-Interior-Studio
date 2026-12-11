<script setup>
import { t } from '@/lib/i18n';
import { reactive, ref, computed } from 'vue';
import { Phone, Mail, MapPin, Clock, Send, MessageCircle, Navigation, Facebook, Instagram, Linkedin, Youtube, ArrowUpRight, CheckCircle2 } from 'lucide-vue-next';
import api from '@/lib/api';
import { useSeo } from '@/lib/seo';
import { useSite } from '@/stores/site';
import { success } from '@/lib/confirm';
import PageHero from '@/components/site/PageHero.vue';
import Illustration from '@/components/site/Illustration.vue';

/*
 * Contact v2 (2026-12-12, user: old page looked bad): quick-contact tiles overlapping the hero, dark studio panel +
 * form side by side, service chips instead of a dropdown, framed map with "Get directions". Old version in git history.
 */
useSeo(() => ({ title: t('Contact Us'), description: t('Book a free consultation with SS Interior Studio in Dhaka.') }));
const site = useSite();
const c = computed(() => site.settings.contact || {});
const blank = { name: '', phone: '', email: '', service: '', message: '', website: '' };
const form = reactive({ ...blank });
const errors = ref({});
const sending = ref(false);
const socials = computed(() => [
    ['facebook', Facebook], ['instagram', Instagram], ['linkedin', Linkedin], ['youtube', Youtube],
].filter(([k]) => site.settings.social?.[k]).map(([k, ico]) => ({ k, ico, url: site.settings.social[k] })));
const directions = computed(() => c.value.map_link || `https://www.google.com/maps/search/?api=1&query=${encodeURIComponent(c.value.address || '')}`);

async function submit() {
    sending.value = true; errors.value = {};
    try {
        const { data } = await api.post('/contact', form);
        Object.assign(form, blank);
        success(t('Message sent!'), data.message);
    } catch (e) {
        errors.value = e.response?.data?.errors || {};
    } finally { sending.value = false; }
}
</script>

<template>
    <PageHero :eyebrow="$t('Contact')" :title="$t('Tell us about your *space*')" :text="$t('Tell us a little about your project and we’ll get back within one working day.')" />

    <!-- quick contact tiles -->
    <section class="container-x relative z-10 -mt-6 grid gap-4 sm:grid-cols-3">
        <a :href="`tel:${c.phone}`" class="group lift flex items-center gap-4 rounded-3xl border border-line bg-surface p-5 shadow-xl shadow-black/5">
            <span class="grid size-14 shrink-0 place-items-center rounded-2xl bg-brand text-white transition group-hover:rotate-6"><Phone class="size-6" /></span>
            <div class="min-w-0"><p class="text-xs tracking-wider text-muted uppercase">{{ $t("Call us") }}</p><p class="truncate text-lg font-semibold">{{ c.phone }}</p></div>
        </a>
        <a v-if="site.whatsappLink" :href="site.whatsappLink" target="_blank" rel="noopener" class="group lift flex items-center gap-4 rounded-3xl border border-line bg-surface p-5 shadow-xl shadow-black/5">
            <span class="grid size-14 shrink-0 place-items-center rounded-2xl bg-[#25d366] text-white transition group-hover:rotate-6"><MessageCircle class="size-6" /></span>
            <div><p class="text-xs tracking-wider text-muted uppercase">{{ $t("WhatsApp") }}</p><p class="text-lg font-semibold">{{ $t("Chat with us") }}</p></div>
        </a>
        <a :href="`mailto:${c.email}`" class="group lift flex items-center gap-4 rounded-3xl border border-line bg-surface p-5 shadow-xl shadow-black/5">
            <span class="grid size-14 shrink-0 place-items-center rounded-2xl bg-gold text-night transition group-hover:rotate-6"><Mail class="size-6" /></span>
            <div class="min-w-0"><p class="text-xs tracking-wider text-muted uppercase">{{ $t("Email") }}</p><p class="truncate text-lg font-semibold">{{ c.email }}</p></div>
        </a>
    </section>

    <!-- studio panel + form -->
    <section class="deco-dots py-14 sm:py-20">
        <div class="container-x">
            <div class="grid overflow-hidden rounded-[2rem] border border-line bg-surface shadow-2xl shadow-black/5 lg:grid-cols-12">
                <aside class="relative overflow-hidden bg-night p-7 text-white sm:p-10 lg:col-span-5">
                    <img src="/images/stock/interior-6.webp" alt="" class="pointer-events-none absolute inset-0 size-full object-cover opacity-15" />
                    <Illustration name="chair" class="pointer-events-none absolute -right-6 -bottom-6 w-44 text-white/15" />
                    <div class="relative">
                        <p class="eyebrow-box">{{ $t("Visit the studio") }}</p>
                        <h2 class="mt-5 text-3xl leading-tight sm:text-4xl">{{ $t("Come see samples,") }} <em>{{ $t("feel the materials") }}</em></h2>
                        <ul class="mt-8 space-y-6 text-sm">
                            <li class="flex gap-4"><span class="grid size-11 shrink-0 place-items-center rounded-xl bg-white/10 text-gold"><MapPin class="size-5" /></span>
                                <div><p class="text-xs tracking-wider text-white/50 uppercase">{{ $t("Studio") }}</p><p class="mt-1 leading-relaxed">{{ c.address }}</p>
                                    <a :href="directions" target="_blank" rel="noopener" class="mt-2 inline-flex items-center gap-1.5 text-gold hover:underline"><Navigation class="size-3.5" /> {{ $t("Get directions") }}</a></div></li>
                            <li class="flex gap-4"><span class="grid size-11 shrink-0 place-items-center rounded-xl bg-white/10 text-gold"><Clock class="size-5" /></span>
                                <div class="flex-1"><p class="text-xs tracking-wider text-white/50 uppercase">{{ $t("Opening hours") }}</p>
                                    <p v-for="h in c.hours" :key="h.day" class="mt-1 flex justify-between gap-3 border-b border-white/10 pb-1 last:border-0"><span>{{ h.day }}</span><span class="text-white/60">{{ h.time }}</span></p></div></li>
                        </ul>
                        <div v-if="socials.length" class="mt-8 flex gap-2">
                            <a v-for="s in socials" :key="s.k" :href="s.url" target="_blank" rel="noopener" :aria-label="s.k" class="grid size-10 place-items-center rounded-full border border-white/20 transition hover:border-gold hover:bg-gold hover:text-night"><component :is="s.ico" class="size-4" /></a>
                        </div>
                    </div>
                </aside>

                <form @submit.prevent="submit" class="space-y-5 p-7 sm:p-10 lg:col-span-7" novalidate>
                    <div>
                        <h2 class="text-2xl sm:text-3xl">{{ $t("Send us a message") }}</h2>
                        <p class="mt-1 flex items-center gap-1.5 text-sm text-muted"><CheckCircle2 class="size-4 text-brand" /> {{ $t("Free first consultation · reply within one working day") }}</p>
                    </div>
                    <input v-model="form.website" type="text" name="website" tabindex="-1" autocomplete="off" class="hidden" aria-hidden="true" />
                    <div class="grid gap-5 sm:grid-cols-2">
                        <div><label class="field-label" for="c-name">{{ $t("Your name *") }}</label><input id="c-name" v-model="form.name" class="input" required autocomplete="name" /><p v-if="errors.name" class="mt-1 text-xs text-red-500">{{ errors.name[0] }}</p></div>
                        <div><label class="field-label" for="c-phone">{{ $t("Phone") }}</label><input id="c-phone" v-model="form.phone" class="input" type="tel" autocomplete="tel" :placeholder="$t('01XXXXXXXXX')" /><p v-if="errors.phone" class="mt-1 text-xs text-red-500">{{ errors.phone[0] }}</p></div>
                    </div>
                    <div><label class="field-label" for="c-email">{{ $t("Email") }}</label><input id="c-email" v-model="form.email" class="input" type="email" autocomplete="email" /><p v-if="errors.email" class="mt-1 text-xs text-red-500">{{ errors.email[0] }}</p></div>
                    <div>
                        <p class="field-label">{{ $t("What do you need?") }}</p>
                        <div class="flex flex-wrap gap-2">
                            <button v-for="s in [{ id: 0, title: '' }, ...site.services]" :key="s.id" type="button" @click="form.service = s.title"
                                    :class="['rounded-full border px-4 py-2 text-sm transition', form.service === s.title ? 'border-brand bg-brand text-brand-ink' : 'border-line hover:border-brand']">{{ s.title || $t('Not sure yet') }}</button>
                        </div>
                    </div>
                    <div><label class="field-label" for="c-msg">{{ $t("About your project *") }}</label><textarea id="c-msg" v-model="form.message" rows="5" class="input" :placeholder="$t('Type of space, size, location, timeline…')"></textarea><p v-if="errors.message" class="mt-1 text-xs text-red-500">{{ errors.message[0] }}</p></div>
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                        <button class="btn-brand px-8 py-3.5 text-base" :disabled="sending" :aria-busy="!!(sending)"><Send class="size-4" /> {{ sending ? $t('Sending…') : $t('Send message') }}</button>
                        <p class="text-xs text-muted">{{ $t("Phone or email — we need at least one to reach you.") }}</p>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <!-- map -->
    <section v-if="c.map_embed" class="container-x pb-20">
        <div class="relative overflow-hidden rounded-[2rem] border border-line shadow-xl shadow-black/5">
            <iframe :src="c.map_embed" class="h-[22rem] w-full sm:h-[26rem] dark:opacity-85" loading="lazy" referrerpolicy="no-referrer-when-downgrade" :title="$t('Studio location map')"></iframe>
            <div class="absolute bottom-4 left-4 right-4 flex flex-col gap-3 rounded-2xl border border-line bg-surface/95 p-4 shadow-xl backdrop-blur sm:right-auto sm:max-w-sm">
                <p class="flex gap-2 text-sm"><MapPin class="mt-0.5 size-4 shrink-0 text-gold" /> {{ c.address }}</p>
                <a :href="directions" target="_blank" rel="noopener" class="btn-brand self-start py-2.5 text-sm"><Navigation class="size-4" /> {{ $t("Get directions") }} <ArrowUpRight class="size-4" /></a>
            </div>
        </div>
    </section>
</template>
