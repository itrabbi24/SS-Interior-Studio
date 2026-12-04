<script setup>
import { ref, computed, onMounted, onBeforeUnmount } from 'vue';
import { ArrowRight, Check, Star } from 'lucide-vue-next';
import api from '@/lib/api';
import { useSite } from '@/stores/site';
import { useSeo } from '@/lib/seo';
import { emph, pad } from '@/lib/text';
import Icon from '@/components/site/Icon.vue';
import PostCard from '@/components/site/PostCard.vue';
import TeamCard from '@/components/site/TeamCard.vue';
import ProjectCard from '@/components/site/ProjectCard.vue';
import SectionHeading from '@/components/site/SectionHeading.vue';
import CtaBand from '@/components/site/CtaBand.vue';
import Skeleton from '@/components/site/Skeleton.vue';

/*
 * v3 home: calm, classic layout (client feedback: v2 was too big / "hyper"; v2 is in git history, commit e56d5f2).
 * Split hero with a gently cross-fading photo, services cards, about, project grid, process, team, journal.
 */
const site = useSite();
useSeo({});
const data = ref(null);
const home = computed(() => site.settings.home || {});
const appearance = computed(() => site.settings.appearance || {});
const founded = computed(() => site.settings.general?.founded_year || 2019);

const heroImages = computed(() => {
    if (!data.value) return [];
    const list = [...data.value.slides.map((s) => s.image_url), ...data.value.projects.map((p) => p.cover_url)];
    return [...new Set(list.filter(Boolean))].slice(0, 5);
});
const current = ref(0);
let timer;

onMounted(async () => {
    data.value = (await api.get('/home')).data;
    timer = setInterval(() => heroImages.value.length && (current.value = (current.value + 1) % heroImages.value.length), 5000);
});
onBeforeUnmount(() => clearInterval(timer));
</script>

<template>
    <!-- HERO -->
    <section class="pt-28 pb-16 sm:pt-32 lg:pb-20">
        <div class="container-x grid items-center gap-10 lg:grid-cols-2 lg:gap-14">
            <div>
                <p class="inline-flex items-center gap-2 rounded-full bg-brand/10 px-3 py-1.5 text-xs font-semibold text-brand">
                    <span class="size-1.5 rounded-full bg-brand"></span> Interior design & build · Dhaka
                </p>
                <h1 class="mt-5 text-4xl leading-[1.1] sm:text-5xl lg:text-[3.4rem]" v-html="emph(home.hero_title)"></h1>
                <p class="mt-5 max-w-xl text-lg leading-relaxed text-muted">{{ home.hero_text }}</p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <RouterLink to="/contact-us" class="btn-brand">Get a free consultation <ArrowRight class="size-4" /></RouterLink>
                    <RouterLink to="/portfolio" class="btn-ghost">View our projects</RouterLink>
                </div>
                <dl class="mt-10 grid max-w-lg grid-cols-3 gap-4 border-t border-line pt-6">
                    <div v-for="s in (home.stats || []).slice(1, 4)" :key="s.label">
                        <dt class="font-display text-2xl sm:text-3xl">{{ s.value }}</dt>
                        <dd class="mt-1 text-xs text-muted sm:text-sm">{{ s.label }}</dd>
                    </div>
                </dl>
            </div>

            <div class="relative">
                <div class="relative aspect-[4/3] overflow-hidden rounded-3xl bg-surface-2 shadow-xl lg:aspect-[5/5.2]">
                    <img v-for="(src, k) in heroImages" :key="src" :src="src" alt="SS Interior Studio project" :loading="k === 0 ? 'eager' : 'lazy'" :fetchpriority="k === 0 ? 'high' : 'auto'"
                         :class="['absolute inset-0 size-full object-cover transition-opacity duration-1000', k === current ? 'opacity-100' : 'opacity-0']" />
                    <Skeleton v-if="!heroImages.length" class="absolute inset-0" />
                </div>
                <div class="absolute -bottom-5 left-4 flex items-center gap-3 rounded-2xl border border-line bg-surface px-4 py-3 shadow-lg sm:left-6">
                    <span class="grid size-10 place-items-center rounded-xl bg-brand font-display text-white">{{ new Date().getFullYear() - founded }}+</span>
                    <p class="text-sm leading-tight"><span class="font-semibold">Years of experience</span><br /><span class="text-muted">Design to handover</span></p>
                </div>
                <div v-if="heroImages.length > 1" class="absolute top-4 right-4 flex gap-1.5">
                    <button v-for="(_, k) in heroImages" :key="k" @click="current = k" :aria-label="`Photo ${k + 1}`"
                            :class="['h-1.5 rounded-full bg-white transition-all', k === current ? 'w-6' : 'w-1.5 opacity-60']"></button>
                </div>
            </div>
        </div>
    </section>

    <!-- SERVICES -->
    <section class="bg-surface py-20">
        <div class="container-x">
            <SectionHeading eyebrow="What we do" title="Our *services*" text="Every brief gets its own team — from a single room to a multi-floor fit-out.">
                <RouterLink to="/services" class="btn-ghost shrink-0">All services <ArrowRight class="size-4" /></RouterLink>
            </SectionHeading>
            <div v-if="data" class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                <RouterLink v-for="(s, k) in data.services" :key="s.id" :to="`/services/${s.slug}`" v-reveal="k * 60"
                            class="group rounded-2xl border border-line bg-paper p-6 transition hover:border-brand/40 hover:shadow-lg">
                    <span class="grid size-12 place-items-center rounded-xl bg-brand/10 text-brand transition group-hover:bg-brand group-hover:text-white [&>svg]:size-6"><Icon :name="s.icon" /></span>
                    <h3 class="mt-5 text-xl">{{ s.title }}</h3>
                    <p class="mt-2 line-clamp-3 text-sm leading-relaxed text-muted">{{ s.excerpt }}</p>
                    <span class="mt-4 inline-flex items-center gap-1.5 text-sm font-medium text-brand">Learn more <ArrowRight class="size-4 transition group-hover:translate-x-1" /></span>
                </RouterLink>
            </div>
            <div v-else class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3"><Skeleton v-for="n in 6" :key="n" class="h-56" /></div>
        </div>
    </section>

    <!-- ABOUT -->
    <section class="container-x grid items-center gap-12 py-20 lg:grid-cols-2">
        <div class="aspect-[4/3] overflow-hidden rounded-3xl bg-surface-2" v-reveal>
            <img v-if="home.about_image_url || data?.projects[1]" :src="home.about_image_url || data.projects[1].cover_url" alt="Our studio's work" loading="lazy" class="size-full object-cover" />
        </div>
        <div>
            <SectionHeading :eyebrow="home.about_eyebrow" :title="home.about_title" class="!mb-0" />
            <p class="mt-5 leading-relaxed text-muted">{{ home.about_text }}</p>
            <ul class="mt-6 grid gap-3 sm:grid-cols-2">
                <li v-for="p in home.about_points" :key="p" class="flex items-start gap-2.5 text-sm">
                    <span class="mt-0.5 grid size-5 shrink-0 place-items-center rounded-full bg-brand/10 text-brand"><Check class="size-3.5" /></span>{{ p }}
                </li>
            </ul>
            <RouterLink to="/team" class="btn-primary mt-8">Meet our team <ArrowRight class="size-4" /></RouterLink>
        </div>
    </section>

    <!-- STATS -->
    <section class="container-x">
        <div class="grid grid-cols-2 gap-px overflow-hidden rounded-2xl border border-line bg-line lg:grid-cols-4">
            <div v-for="s in home.stats" :key="s.label" class="bg-surface p-6 text-center sm:p-8">
                <p class="font-display text-3xl text-brand sm:text-4xl">{{ s.value }}</p>
                <p class="mt-1 text-sm text-muted">{{ s.label }}</p>
            </div>
        </div>
    </section>

    <!-- PROJECTS -->
    <section class="container-x py-20">
        <SectionHeading eyebrow="Portfolio" title="Recent *projects*" text="Homes, offices, restaurants and showrooms — designed and built by our own team.">
            <RouterLink to="/portfolio" class="btn-ghost shrink-0">View all projects <ArrowRight class="size-4" /></RouterLink>
        </SectionHeading>
        <div v-if="data" class="grid gap-x-6 gap-y-10 sm:grid-cols-2 lg:grid-cols-3">
            <div v-for="(p, k) in data.projects.slice(0, 6)" :key="p.id" v-reveal="(k % 3) * 60"><ProjectCard :project="p" /></div>
        </div>
        <div v-else class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3"><Skeleton v-for="n in 6" :key="n" class="aspect-[4/3]" /></div>
    </section>

    <!-- PROCESS -->
    <section class="bg-surface py-20">
        <div class="container-x">
            <SectionHeading eyebrow="How we work" :title="home.process_title" center />
            <ol class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                <li v-for="(p, k) in home.process" :key="k" class="rounded-2xl border border-line bg-paper p-6" v-reveal="k * 70">
                    <span class="grid size-11 place-items-center rounded-full bg-brand font-semibold text-white">{{ pad(k + 1) }}</span>
                    <h3 class="mt-5 text-lg">{{ p.title }}</h3>
                    <p class="mt-2 text-sm leading-relaxed text-muted">{{ p.text }}</p>
                </li>
            </ol>
        </div>
    </section>

    <!-- TESTIMONIALS -->
    <section v-if="appearance.show_testimonials && data?.testimonials.length" class="container-x pt-20">
        <SectionHeading eyebrow="Testimonials" title="What our *clients* say" center />
        <div class="grid gap-5 md:grid-cols-3">
            <figure v-for="t in data.testimonials.slice(0, 3)" :key="t.id" class="flex flex-col rounded-2xl border border-line bg-surface p-6">
                <div class="flex text-gold"><Star v-for="n in t.rating" :key="n" class="size-4 fill-current" /></div>
                <blockquote class="mt-4 flex-1 leading-relaxed">“{{ t.quote }}”</blockquote>
                <figcaption class="mt-6 flex items-center gap-3">
                    <img v-if="t.avatar_url" :src="t.avatar_url" :alt="t.name" class="size-10 rounded-full object-cover" loading="lazy" />
                    <div><p class="text-sm font-semibold">{{ t.name }}</p><p class="text-xs text-muted">{{ t.role }}</p></div>
                </figcaption>
            </figure>
        </div>
    </section>

    <!-- TEAM -->
    <section v-if="data?.team.length" class="container-x pt-20">
        <SectionHeading eyebrow="Our people" title="Meet the *team*">
            <RouterLink to="/team" class="btn-ghost shrink-0">Full team <ArrowRight class="size-4" /></RouterLink>
        </SectionHeading>
        <div class="grid grid-cols-2 gap-5 lg:grid-cols-4">
            <TeamCard v-for="m in data.team.slice(0, 4)" :key="m.id" :member="m" :layout="appearance.team_layout === 'minimal' ? 'cards' : appearance.team_layout" />
        </div>
    </section>

    <!-- JOURNAL -->
    <section v-if="appearance.show_blog_on_home && data?.posts.length" class="container-x pt-20">
        <SectionHeading eyebrow="Blog" title="Tips & *ideas*">
            <RouterLink to="/blog" class="btn-ghost shrink-0">All articles <ArrowRight class="size-4" /></RouterLink>
        </SectionHeading>
        <div class="grid gap-8 md:grid-cols-3">
            <PostCard v-for="p in data.posts" :key="p.id" :post="p" />
        </div>
    </section>

    <CtaBand />
</template>
