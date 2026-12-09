<script setup>
import { ref, watch } from 'vue';
import { useRoute } from 'vue-router';
import { ArrowRight, Check, Phone } from 'lucide-vue-next';
import api from '@/lib/api';
import { useSeo, strip } from '@/lib/seo';
import { useSite } from '@/stores/site';
import Icon from '@/components/site/Icon.vue';
import NotFound from './NotFound.vue';
import Skeleton from '@/components/site/Skeleton.vue';
import CtaBand from '@/components/site/CtaBand.vue';

const route = useRoute();
const site = useSite();
const data = ref(null);
const missing = ref(false);
useSeo(() => data.value && { title: data.value.service.meta_title || data.value.service.title, description: data.value.service.meta_description || data.value.service.excerpt || strip(data.value.service.body) });

watch(() => route.params.slug, async (slug) => {
    if (!slug) return;
    data.value = null; missing.value = false;
    try { data.value = (await api.get(`/services/${slug}`)).data; } catch { missing.value = true; }
}, { immediate: true });
</script>

<template>
    <NotFound v-if="missing" />
    <div v-else>
        <section class="deco-grid container-x pt-32 sm:pt-40">
            <RouterLink to="/services" class="text-sm text-muted hover:text-ink">{{ $t("← All services") }}</RouterLink>
            <div v-if="data" class="mt-8 grid gap-12 lg:grid-cols-12">
                <div class="lg:col-span-8">
                    <span class="inline-grid size-14 place-items-center rounded-2xl bg-brand/10 text-brand [&>svg]:size-6"><Icon :name="data.service.icon" /></span>
                    <h1 class="mt-6 text-4xl leading-tight sm:text-6xl">{{ data.service.title }}</h1>
                    <p class="mt-6 text-xl text-muted">{{ data.service.excerpt }}</p>
                    <img v-if="data.service.image_url" :src="data.service.image_url" :alt="data.service.title" class="mt-10 aspect-[16/9] w-full rounded-3xl object-cover" />
                    <div v-if="data.service.features?.length" class="mt-12 grid gap-3 sm:grid-cols-2">
                        <div v-for="f in data.service.features" :key="f" class="card flex items-center gap-3 p-4"><Check class="size-5 shrink-0 text-gold" />{{ f }}</div>
                    </div>
                    <div class="prose-cms mt-12 text-lg" v-html="data.service.body"></div>
                </div>
                <aside class="lg:col-span-4">
                    <div class="card sticky top-28 p-6">
                        <h2 class="text-xl">{{ $t("Other services") }}</h2>
                        <nav class="mt-4 flex flex-col">
                            <RouterLink v-for="o in data.others" :key="o.id" :to="`/services/${o.slug}`" class="flex items-center justify-between border-b border-line py-3 text-sm last:border-0 hover:text-brand">
                                {{ o.title }} <ArrowRight class="size-4" />
                            </RouterLink>
                        </nav>
                        <div class="mt-6 rounded-2xl bg-brand p-6 text-brand-ink">
                            <p class="font-display text-2xl">{{ $t("Need this for your space?") }}</p>
                            <p class="mt-2 text-sm opacity-80">{{ $t("Talk to a designer today.") }}</p>
                            <a :href="`tel:${site.settings.contact?.phone}`" class="btn mt-5 w-full bg-white text-black"><Phone class="size-4" /> {{ site.settings.contact?.phone }}</a>
                        </div>
                    </div>
                </aside>
            </div>
            <div v-else class="mt-8 space-y-6"><Skeleton class="h-16 w-2/3" /><Skeleton class="h-80" /></div>
        </section>
        <CtaBand />
    </div>
</template>
