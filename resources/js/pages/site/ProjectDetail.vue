<script setup>
import { fmtDate, t } from '@/lib/i18n';
import { ref, watch, computed } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { Expand, MapPin, Calendar, User, Ruler, Share2, Building2 } from 'lucide-vue-next';
import { toast } from 'vue-sonner';
import api from '@/lib/api';
import { useSeo, strip } from '@/lib/seo';
import Lightbox from '@/components/site/Lightbox.vue';
import ProjectCard from '@/components/site/ProjectCard.vue';
import Skeleton from '@/components/site/Skeleton.vue';
import NotFound from './NotFound.vue';
import CtaBand from '@/components/site/CtaBand.vue';

const route = useRoute();
const router = useRouter();
const data = ref(null);
const missing = ref(false);
const lb = ref(-1);
const p = computed(() => data.value?.project);
useSeo(() => p.value && { title: p.value.meta_title || p.value.title, description: p.value.meta_description || p.value.excerpt || strip(p.value.body) });

watch(() => route.params.slug, async (slug) => {
    if (!slug) return;
    data.value = null; missing.value = false; lb.value = -1;
    try {
        data.value = (await api.get(`/projects/${slug}`)).data;
        if (data.value.project.slug !== slug) router.replace(`/portfolio/${data.value.project.slug}`);
    } catch { missing.value = true; }
}, { immediate: true });

const facts = computed(() => [
    [MapPin, 'Location', p.value?.location],
    [Building2, 'Client', p.value?.client],
    [Ruler, 'Area', p.value?.area],
    [Calendar, 'Completed', fmtDate(p.value?.completed_at, { month: 'long', year: 'numeric' })],
    [User, 'Architect', p.value?.architect],
].filter((f) => f[2]));

const openCover = () => { lb.value = Math.max(0, p.value.images.findIndex((i) => i.url === p.value.cover_url)); };

async function share() {
    const url = location.href;
    if (navigator.share) { try { await navigator.share({ title: p.value.title, url }); } catch { /* cancelled */ } }
    else { await navigator.clipboard.writeText(url); toast.success(t('Link copied to clipboard')); }
}
</script>

<template>
    <NotFound v-if="missing" />
    <article v-else>
        <section class="deco-grid container-x pt-32 sm:pt-40">
            <RouterLink to="/portfolio" class="text-sm text-muted hover:text-ink">{{ $t("← Back to portfolio") }}</RouterLink>
            <template v-if="p">
                <div class="mt-8 flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
                    <div class="max-w-4xl">
                        <p v-if="p.category" class="eyebrow">{{ p.category.name }}</p>
                        <h1 class="mt-4 text-4xl leading-[1.05] sm:text-6xl">{{ p.title }}</h1>
                    </div>
                    <button @click="share" class="btn-ghost shrink-0 self-start lg:self-auto"><Share2 class="size-4" /> {{ $t("Share") }}</button>
                </div>

                <button v-if="p.cover_url" @click="openCover" class="group relative mt-10 block w-full overflow-hidden rounded-3xl bg-surface-2">
                    <img :src="p.cover_url" :alt="p.title" fetchpriority="high" class="aspect-[4/3] w-full object-cover transition duration-1000 group-hover:scale-[1.02] sm:aspect-[21/9]" />
                    <span v-if="p.images.length" class="absolute right-4 bottom-4 inline-flex items-center gap-2 rounded-full bg-black/60 px-4 py-2 text-sm text-white backdrop-blur"><Expand class="size-4" /> {{ $t("View") }} {{ $n(p.images.length) }} {{ $t("photos") }}</span>
                </button>

                <div v-if="facts.length || p.excerpt || p.body" class="mt-12 grid gap-12 lg:grid-cols-12">
                    <dl v-if="facts.length" class="grid grid-cols-2 gap-6 self-start lg:col-span-4 lg:grid-cols-1">
                        <div v-for="[ico, label, val] in facts" :key="label" class="border-l-2 border-gold pl-4">
                            <dt class="flex items-center gap-2 text-xs font-semibold tracking-[0.2em] text-muted uppercase"><component :is="ico" class="size-3.5" />{{ $t(label) }}</dt>
                            <dd class="mt-1 text-lg">{{ val }}</dd>
                        </div>
                    </dl>
                    <div :class="facts.length ? 'lg:col-span-8' : 'max-w-3xl lg:col-span-12'">
                        <p v-if="p.excerpt" class="text-xl leading-relaxed">{{ p.excerpt }}</p>
                        <div v-if="p.body" class="prose-cms mt-6" v-html="p.body"></div>
                    </div>
                </div>
            </template>
            <div v-else class="mt-8 space-y-6"><Skeleton class="h-16 w-2/3" /><Skeleton class="aspect-[21/9]" /></div>
        </section>

        <!-- GALLERY: layout chosen per project in admin (masonry / grid / carousel) -->
        <section v-if="p?.images.length" class="deco-dots container-x mt-20">
            <h2 class="mb-8 text-3xl">{{ $t("Project gallery") }} <span class="text-lg text-muted">({{ $n(p.images.length) }})</span></h2>
            <div v-if="p.gallery_layout === 'carousel'" class="-mx-5 flex snap-x snap-mandatory gap-4 overflow-x-auto px-5 pb-4">
                <button v-for="(img, k) in p.images" :key="img.id" @click="lb = k" class="w-[85%] shrink-0 snap-center overflow-hidden rounded-2xl sm:w-[60%] lg:w-[45%]">
                    <img :src="img.url" :alt="img.caption || `${p.title} photo ${k + 1}`" loading="lazy" class="aspect-[4/3] w-full object-cover transition duration-700 hover:scale-105" />
                </button>
            </div>
            <div v-else :class="p.gallery_layout === 'grid' ? 'grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-3' : 'columns-2 gap-3 sm:gap-4 lg:columns-3 [&>*]:mb-3 sm:[&>*]:mb-4'">
                <button v-for="(img, k) in p.images" :key="img.id" @click="lb = k"
                        class="group relative block w-full break-inside-avoid overflow-hidden rounded-xl bg-surface-2 sm:rounded-2xl">
                    <img :src="img.url" :alt="img.caption || `${p.title} photo ${k + 1}`" loading="lazy" decoding="async"
                         :width="img.width" :height="img.height"
                         :class="['w-full transition duration-700 group-hover:scale-105', p.gallery_layout === 'grid' ? 'aspect-square object-cover' : 'h-auto']" />
                    <span class="absolute inset-0 grid place-items-center text-white opacity-0 transition group-hover:bg-black/30 group-hover:opacity-100"><Expand class="size-6" /></span>
                </button>
            </div>
            <Lightbox v-model="lb" :images="p.images" />
        </section>

        <section v-if="data?.related.length" class="deco-glow container-x mt-24">
            <h2 class="mb-8 text-3xl">{{ $t("More projects") }}</h2>
            <div class="grid gap-5 md:grid-cols-3"><ProjectCard v-for="r in data.related" :key="r.id" :project="r" /></div>
        </section>
        <CtaBand />
    </article>
</template>
