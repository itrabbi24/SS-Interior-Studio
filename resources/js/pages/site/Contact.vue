<script setup>
import { reactive, ref } from 'vue';
import { Phone, Mail, MapPin, Clock, Send, MessageCircle } from 'lucide-vue-next';
import api from '@/lib/api';
import { useSeo } from '@/lib/seo';
import { useSite } from '@/stores/site';
import { success } from '@/lib/confirm';
import PageHero from '@/components/site/PageHero.vue';

useSeo({ title: 'Contact Us', description: 'Book a free consultation with SS Interior Studio in Dhaka.' });
const site = useSite();
const blank = { name: '', phone: '', email: '', service: '', message: '', website: '' };
const form = reactive({ ...blank });
const errors = ref({});
const sending = ref(false);

async function submit() {
    sending.value = true; errors.value = {};
    try {
        const { data } = await api.post('/contact', form);
        Object.assign(form, blank);
        success('Message sent!', data.message);
    } catch (e) {
        errors.value = e.response?.data?.errors || {};
    } finally { sending.value = false; }
}
</script>

<template>
    <PageHero eyebrow="Contact" title="Tell us about your *space*" text="Tell us a little about your project and we’ll get back within one working day." />
    <section class="container-x grid gap-10 pt-12 lg:grid-cols-12">
        <form @submit.prevent="submit" class="card space-y-5 p-6 sm:p-10 lg:col-span-7" novalidate>
            <input v-model="form.website" type="text" name="website" tabindex="-1" autocomplete="off" class="hidden" aria-hidden="true" />
            <div class="grid gap-5 sm:grid-cols-2">
                <div><label class="field-label" for="c-name">Your name *</label><input id="c-name" v-model="form.name" class="input" required autocomplete="name" /><p v-if="errors.name" class="mt-1 text-xs text-red-500">{{ errors.name[0] }}</p></div>
                <div><label class="field-label" for="c-phone">Phone</label><input id="c-phone" v-model="form.phone" class="input" type="tel" autocomplete="tel" placeholder="01XXXXXXXXX" /><p v-if="errors.phone" class="mt-1 text-xs text-red-500">{{ errors.phone[0] }}</p></div>
            </div>
            <div class="grid gap-5 sm:grid-cols-2">
                <div><label class="field-label" for="c-email">Email</label><input id="c-email" v-model="form.email" class="input" type="email" autocomplete="email" /><p v-if="errors.email" class="mt-1 text-xs text-red-500">{{ errors.email[0] }}</p></div>
                <div><label class="field-label" for="c-svc">Service</label>
                    <select id="c-svc" v-model="form.service" class="input"><option value="">Not sure yet</option><option v-for="s in site.services" :key="s.id">{{ s.title }}</option></select>
                </div>
            </div>
            <div><label class="field-label" for="c-msg">About your project *</label><textarea id="c-msg" v-model="form.message" rows="6" class="input" placeholder="Type of space, size, location, timeline…"></textarea><p v-if="errors.message" class="mt-1 text-xs text-red-500">{{ errors.message[0] }}</p></div>
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                <button class="btn-brand" :disabled="sending"><Send class="size-4" /> {{ sending ? 'Sending…' : 'Send message' }}</button>
                <p class="text-xs text-muted">Phone or email — we need at least one to reach you.</p>
            </div>
        </form>
        <aside class="space-y-4 lg:col-span-5">
            <a :href="`tel:${site.settings.contact?.phone}`" class="card flex items-center gap-4 p-5 transition hover:border-brand"><span class="grid size-12 shrink-0 place-items-center rounded-xl bg-brand/10 text-brand"><Phone class="size-5" /></span><div><p class="text-xs text-muted uppercase">Call</p><p class="font-semibold">{{ site.settings.contact?.phone }}</p></div></a>
            <a v-if="site.whatsappLink" :href="site.whatsappLink" target="_blank" rel="noopener" class="card flex items-center gap-4 p-5 transition hover:border-[#25d366]"><span class="grid size-12 shrink-0 place-items-center rounded-xl bg-[#25d366]/15 text-[#25d366]"><MessageCircle class="size-5" /></span><div><p class="text-xs text-muted uppercase">WhatsApp</p><p class="font-semibold">Chat with us</p></div></a>
            <a :href="`mailto:${site.settings.contact?.email}`" class="card flex items-center gap-4 p-5 transition hover:border-brand"><span class="grid size-12 shrink-0 place-items-center rounded-xl bg-brand/10 text-brand"><Mail class="size-5" /></span><div class="min-w-0"><p class="text-xs text-muted uppercase">Email</p><p class="truncate font-semibold">{{ site.settings.contact?.email }}</p></div></a>
            <div class="card flex gap-4 p-5"><span class="grid size-12 shrink-0 place-items-center rounded-xl bg-brand/10 text-brand"><MapPin class="size-5" /></span><div><p class="text-xs text-muted uppercase">Studio</p><p class="font-semibold">{{ site.settings.contact?.address }}</p></div></div>
            <div class="card flex gap-4 p-5"><span class="grid size-12 shrink-0 place-items-center rounded-xl bg-brand/10 text-brand"><Clock class="size-5" /></span>
                <div class="flex-1 text-sm"><p class="text-xs text-muted uppercase">Hours</p><p v-for="h in site.settings.contact?.hours" :key="h.day" class="flex justify-between gap-3"><span>{{ h.day }}</span><span class="text-muted">{{ h.time }}</span></p></div>
            </div>
        </aside>
        <iframe v-if="site.settings.contact?.map_embed" :src="site.settings.contact.map_embed" class="h-80 w-full rounded-3xl border border-line lg:col-span-12 dark:opacity-80" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Studio location map"></iframe>
    </section>
</template>
