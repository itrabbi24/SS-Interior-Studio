<script setup>
import { ref, onMounted, onUnmounted, computed } from 'vue';
import { ArrowRight, ArrowUpRight, Check, Quote, Star, ChevronLeft, ChevronRight } from 'lucide-vue-next';
import api from '@/lib/api';
import { useSite } from '@/stores/site';
import { useSeo } from '@/lib/seo';
import Icon from '@/components/site/Icon.vue';
import ProjectCard from '@/components/site/ProjectCard.vue';
import PostCard from '@/components/site/PostCard.vue';
import TeamCard from '@/components/site/TeamCard.vue';
import SectionHeading from '@/components/site/SectionHeading.vue';
import CtaBand from '@/components/site/CtaBand.vue';
import Skeleton from '@/components/site/Skeleton.vue';

const site = useSite();
useSeo({});
const data = ref(null);
const slide = ref(0);
let timer;
const home = computed(() => site.settings.home || {});
const appearance = computed(() => site.settings.appearance || {});

const next = (d = 1) => {
    const n = data.value?.slides.length || 1;
    slide.value = (slide.value + d + n) % n;
    restart();
};
const restart = () => { clearInterval(timer); timer = setInterval(() => next(), 6500); };

onMounted(async () => {
    data.value = (await api.get('/home')).data;
    restart();
});
onUnmounted(() => clearInterval(timer));
</script>

<template>
    <!-- HERO -->
    <section class="relative h-[100svh] min-h-[600px] overflow-hidden bg-black text-white">
        <template v-if="data?.slides.length">
            <TransitionGroup enter-from-class="opacity-0" leave-to-class="opacity-0" enter-active-class="transition-opacity duration-[1400ms]" leave-active-class="transition-opacity duration-[1400ms]">
                <div v-for="(s, k) in data.slides" v-show="k === slide" :key="s.id" class="absolute inset-0">
                    <img :src="s.image_url" :alt="s.title" :fetchpriority="k === 0 ? 'high' : 'low'" :loading="k === 0 ? 'eager' : 'lazy'"
                         :class="['size-full object-cover transition-transform duration-[8000ms] ease-out', k === slide ? 'scale-110' : 'scale-100']" />
                </div>
            </TransitionGroup>
        </template>
        <div class="absolute inset-0 bg-gradient-to-r from-black/75 via-black/40 to-black/10"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-black/30"></div>

        <div class="container-x relative flex h-full flex-col justify-end pb-20 sm:pb-28">
            <Transition mode="out-in" enter-from-class="opacity-0 translate-y-6" leave-to-class="opacity-0 -translate-y-3" enter-active-class="transition duration-700" leave-active-class="transition duration-300">
                <div v-if="data?.slides[slide]" :key="slide" class="max-w-3xl">
                    <p class="eyebrow !text-white/80">{{ data.slides[slide].eyebrow }}</p>
                    <h1 class="mt-5 text-5xl leading-[1.02] sm:text-7xl lg:text-8xl">{{ data.slides[slide].title }}</h1>
                    <p class="mt-6 max-w-xl text-lg text-white/80">{{ data.slides[slide].subtitle }}</p>
                    <div class="mt-9 flex flex-wrap gap-3">
                        <RouterLink :to="data.slides[slide].button_link || '/portfolio'" class="btn bg-white text-black hover:bg-brand hover:text-white">
                            {{ data.slides[slide].button_text || 'View our work' }} <ArrowRight class="size-4" />
                        </RouterLink>
                        <RouterLink to="/contact-us" class="btn border border-white/40 hover:border-white hover:bg-white/10">Free consultation</RouterLink>
                    </div>
                </div>
                <div v-else class="max-w-3xl">
                    <h1 class="text-5xl leading-[1.02] sm:text-7xl">{{ site.settings.general?.tagline }}</h1>
                </div>
            </Transition>

            <div v-if="data?.slides.length > 1" class="mt-12 flex items-center gap-4">
                <button @click="next(-1)" class="grid size-11 place-items-center rounded-full border border-white/30 hover:bg-white/10" aria-label="Previous slide"><ChevronLeft class="size-5" /></button>
                <button @click="next(1)" class="grid size-11 place-items-center rounded-full border border-white/30 hover:bg-white/10" aria-label="Next slide"><ChevronRight class="size-5" /></button>
                <div class="ml-2 flex gap-2">
                    <button v-for="(s, k) in data.slides" :key="s.id" @click="slide = k; restart()" :aria-label="`Slide ${k + 1}`"
                            class="h-1 overflow-hidden rounded-full bg-white/25 transition-all" :class="k === slide ? 'w-14' : 'w-6'">
                        <span v-if="k === slide" class="block h-full animate-[grow_6.5s_linear] bg-white"></span>
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- ABOUT -->
    <section class="container-x grid items-center gap-14 py-24 lg:grid-cols-2 lg:py-32">
        <div class="relative" v-reveal>
            <div class="aspect-[4/5] overflow-hidden rounded-[2rem] bg-surface-2">
                <img v-if="home.about_image_url || data?.projects[0]" :src="home.about_image_url || data.projects[0].cover_url" alt="SS Interior Studio project" loading="lazy" class="size-full object-cover" />
            </div>
            <div class="card absolute -right-3 -bottom-8 w-48 p-6 shadow-2xl sm:-right-8">
                <p class="font-display text-5xl text-brand">{{ new Date().getFullYear() - (site.settings.general?.founded_year || 2019) }}+</p>
                <p class="mt-1 text-sm text-muted">years shaping spaces since {{ site.settings.general?.founded_year }}</p>
            </div>
        </div>
        <div v-reveal="120">
            <p class="eyebrow">{{ home.about_eyebrow }}</p>
            <h2 class="mt-5 text-4xl leading-tight sm:text-5xl">{{ home.about_title }}</h2>
            <p class="mt-6 text-lg leading-relaxed text-muted">{{ home.about_text }}</p>
            <ul class="mt-8 grid gap-3 sm:grid-cols-2">
                <li v-for="p in home.about_points" :key="p" class="flex items-start gap-3 text-sm">
                    <span class="mt-0.5 grid size-5 shrink-0 place-items-center rounded-full bg-brand/15 text-brand"><Check class="size-3" /></span>{{ p }}
                </li>
            </ul>
            <RouterLink to="/team" class="btn-primary mt-10">Meet the team <ArrowRight class="size-4" /></RouterLink>
        </div>
    </section>

    <!-- STATS -->
    <section class="border-y border-line bg-surface">
        <div class="container-x grid grid-cols-2 divide-line lg:grid-cols-4 lg:divide-x">
            <div v-for="(s, k) in home.stats" :key="s.label" class="px-4 py-10 text-center sm:py-14" v-reveal="k * 80">
                <p class="font-display text-4xl sm:text-6xl">{{ s.value }}</p>
                <p class="mt-2 text-xs font-semibold tracking-[0.2em] text-muted uppercase">{{ s.label }}</p>
            </div>
        </div>
    </section>

    <!-- SERVICES -->
    <section class="container-x py-24 lg:py-32">
        <SectionHeading eyebrow="What we do" title="Design and build, under one roof" text="Every space is different, so every brief gets its own team and approach.">
            <RouterLink to="/services" class="btn-ghost shrink-0">All services <ArrowUpRight class="size-4" /></RouterLink>
        </SectionHeading>
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            <template v-if="data">
                <RouterLink v-for="(s, k) in data.services" :key="s.id" :to="`/services/${s.slug}`" v-reveal="(k % 3) * 90"
                            class="group card relative overflow-hidden p-8 transition duration-500 hover:-translate-y-1 hover:border-brand/40 hover:shadow-2xl hover:shadow-brand/10">
                    <span class="absolute top-6 right-7 font-display text-5xl text-line transition group-hover:text-brand/20">0{{ k + 1 }}</span>
                    <span class="grid size-14 place-items-center rounded-2xl bg-brand/10 text-brand transition group-hover:bg-brand group-hover:text-brand-ink [&>svg]:size-6"><Icon :name="s.icon" /></span>
                    <h3 class="mt-8 text-2xl">{{ s.title }}</h3>
                    <p class="mt-3 line-clamp-3 text-sm leading-relaxed text-muted">{{ s.excerpt }}</p>
                    <span class="mt-6 inline-flex items-center gap-1.5 text-sm font-semibold">Learn more <ArrowRight class="size-4 transition group-hover:translate-x-1" /></span>
                </RouterLink>
            </template>
            <Skeleton v-else v-for="n in 6" :key="n" class="h-72" />
        </div>
    </section>

    <!-- PORTFOLIO -->
    <section class="bg-surface py-24 lg:py-32">
        <div class="container-x">
            <SectionHeading eyebrow="Selected work" title="Spaces we’ve brought to life">
                <RouterLink to="/portfolio" class="btn-primary shrink-0">Full portfolio <ArrowUpRight class="size-4" /></RouterLink>
            </SectionHeading>
            <div v-if="data" class="grid gap-5 md:grid-cols-2 lg:grid-cols-12">
                <div v-for="(p, k) in data.projects.slice(0, 5)" :key="p.id" v-reveal="(k % 2) * 100"
                     :class="[k === 0 ? 'lg:col-span-7 lg:row-span-2' : k === 1 || k === 2 ? 'lg:col-span-5' : 'lg:col-span-6']">
                    <ProjectCard :project="p" :tall="k === 0" class="h-full [&>img]:h-full" />
                </div>
            </div>
            <div v-else class="grid gap-5 md:grid-cols-2"><Skeleton v-for="n in 4" :key="n" class="aspect-[4/3]" /></div>
        </div>
    </section>

    <!-- PROCESS -->
    <section class="container-x py-24 lg:py-32">
        <SectionHeading eyebrow="How we work" :title="home.process_title" center />
        <ol class="grid gap-6 md:grid-cols-2 lg:grid-cols-4">
            <li v-for="(p, k) in home.process" :key="k" class="relative" v-reveal="k * 100">
                <div class="flex items-center gap-4">
                    <span class="grid size-14 shrink-0 place-items-center rounded-full border border-line bg-surface font-display text-xl">{{ String(k + 1).padStart(2, '0') }}</span>
                    <span v-if="k < home.process.length - 1" class="hidden h-px flex-1 bg-gradient-to-r from-line to-transparent lg:block"></span>
                </div>
                <h3 class="mt-6 text-2xl">{{ p.title }}</h3>
                <p class="mt-3 text-sm leading-relaxed text-muted">{{ p.text }}</p>
            </li>
        </ol>
    </section>

    <!-- TESTIMONIALS -->
    <section v-if="appearance.show_testimonials && data?.testimonials.length" class="bg-surface py-24">
        <div class="container-x">
            <SectionHeading eyebrow="Client words" title="What our clients say" center />
            <div class="-mx-5 flex snap-x snap-mandatory gap-5 overflow-x-auto px-5 pb-4 [scrollbar-width:none] sm:mx-0 sm:px-0">
                <figure v-for="t in data.testimonials" :key="t.id" class="card w-[85%] shrink-0 snap-start p-8 sm:w-[420px]">
                    <Quote class="size-8 text-gold" />
                    <div class="mt-4 flex gap-0.5 text-gold"><Star v-for="n in t.rating" :key="n" class="size-4 fill-current" /></div>
                    <blockquote class="mt-4 leading-relaxed">“{{ t.quote }}”</blockquote>
                    <figcaption class="mt-6 flex items-center gap-3">
                        <img v-if="t.avatar_url" :src="t.avatar_url" :alt="t.name" class="size-11 rounded-full object-cover" loading="lazy" />
                        <div><p class="font-semibold">{{ t.name }}</p><p class="text-xs text-muted">{{ t.role }}</p></div>
                    </figcaption>
                </figure>
            </div>
        </div>
    </section>

    <!-- TEAM -->
    <section v-if="data?.team.length" class="container-x py-24 lg:py-32">
        <SectionHeading eyebrow="The people" title="Led by architects & engineers">
            <RouterLink to="/team" class="btn-ghost shrink-0">Whole team <ArrowUpRight class="size-4" /></RouterLink>
        </SectionHeading>
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            <div v-for="(m, k) in data.team" :key="m.id" v-reveal="k * 80"><TeamCard :member="m" :layout="appearance.team_layout === 'minimal' ? 'grid' : appearance.team_layout" /></div>
        </div>
    </section>

    <!-- JOURNAL -->
    <section v-if="appearance.show_blog_on_home && data?.posts.length" class="container-x py-12">
        <SectionHeading eyebrow="Journal" title="Ideas & insights">
            <RouterLink to="/blog" class="btn-ghost shrink-0">Read the journal <ArrowUpRight class="size-4" /></RouterLink>
        </SectionHeading>
        <div class="grid gap-10 md:grid-cols-3">
            <div v-for="(p, k) in data.posts" :key="p.id" v-reveal="k * 90"><PostCard :post="p" /></div>
        </div>
    </section>

    <CtaBand />
</template>

<style>
@keyframes grow { from { width: 0 } to { width: 100% } }
</style>
