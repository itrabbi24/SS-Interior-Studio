<script setup>
import { t } from '@/lib/i18n';
import { ref, onMounted } from 'vue';
import { Check } from 'lucide-vue-next';
import api from '@/lib/api';
import { useSeo } from '@/lib/seo';
import PageHero from '@/components/site/PageHero.vue';
import Icon from '@/components/site/Icon.vue';
import Skeleton from '@/components/site/Skeleton.vue';
import CtaBand from '@/components/site/CtaBand.vue';

useSeo(() => ({ title: t('Interior Design Services'), description: t('Residential, office, restaurant, showroom and commercial interior design, 3D visualisation and turnkey fit-out in Dhaka.') }));
const services = ref(null);
onMounted(async () => (services.value = (await api.get('/services')).data));
</script>

<template>
    <PageHero :eyebrow="$t('Services')" :title="$t('Sketch to *handover*')" :text="$t('One accountable team of architects, engineers and craftsmen — so design intent survives all the way to the finished room.')" />
    <section class="deco-dots container-x space-y-6 pt-12">
        <template v-if="services">
            <RouterLink v-for="(s, k) in services" :key="s.id" :to="`/services/${s.slug}`" v-reveal
                        class="group card grid gap-8 overflow-hidden p-6 transition hover:border-brand/40 hover:shadow-2xl hover:shadow-brand/5 sm:p-10 lg:grid-cols-12 lg:items-center">
                <div class="flex items-center gap-5 lg:col-span-5">
                    <span class="font-display text-5xl text-muted/40">{{ String(k + 1).padStart(2, '0') }}</span>
                    <div>
                        <span class="inline-grid size-11 place-items-center rounded-xl bg-brand/10 text-brand [&>svg]:size-5"><Icon :name="s.icon" /></span>
                        <h2 class="mt-3 text-3xl transition group-hover:text-brand">{{ s.title }}</h2>
                    </div>
                </div>
                <p class="text-muted lg:col-span-4">{{ s.excerpt }}</p>
                <ul class="space-y-1.5 text-sm lg:col-span-3">
                    <li v-for="f in (s.features || []).slice(0, 4)" :key="f" class="flex gap-2"><Check class="mt-0.5 size-4 shrink-0 text-gold" />{{ f }}</li>
                </ul>
            </RouterLink>
        </template>
        <Skeleton v-else v-for="n in 4" :key="n" class="h-40" />
    </section>
    <CtaBand />
</template>
