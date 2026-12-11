<script setup>
import { ref, computed, onMounted, onBeforeUnmount } from 'vue';
import { ArrowRight, ArrowUpRight, Check, Star, Sparkles, Plus } from 'lucide-vue-next';
import api from '@/lib/api';
import { useSite } from '@/stores/site';
import { useSeo } from '@/lib/seo';
import { emph, pad } from '@/lib/text';
import Icon from '@/components/site/Icon.vue';
import PostCard from '@/components/site/PostCard.vue';
import TeamCard from '@/components/site/TeamCard.vue';
import SectionHeading from '@/components/site/SectionHeading.vue';
import CtaBand from '@/components/site/CtaBand.vue';
import Skeleton from '@/components/site/Skeleton.vue';
import Counter from '@/components/site/Counter.vue';
import Illustration from '@/components/site/Illustration.vue';
import WhyArt from '@/components/site/WhyArt.vue';

/*
 * v4 home "Emerald & Brass": elegant serif headings at moderate size, arched photo frames,
 * line illustrations, load + scroll animations (images reveal with a clip curtain, never slide),
 * bento project grid and a dark-green process band. v2/v3 versions are in git history.
 */
const site = useSite();
useSeo({});
const data = ref(null);
const home = computed(() => site.settings.home || {});
const appearance = computed(() => site.settings.appearance || {});
const founded = computed(() => site.settings.general?.founded_year || 2019);

// Server preloads the first hero photo (window.__HERO__) so a design image is visible the moment the site opens
// (client request 2026-12-09); the full slide list replaces it once /api/home arrives.
const firstHero = window.__HERO__ || '/images/stock/interior-1.webp';
const heroImages = computed(() => {
    if (!data.value) return [firstHero];
    const list = [firstHero, ...data.value.slides.map((s) => s.image_url), ...data.value.projects.map((p) => p.cover_url)];
    return [...new Set(list.filter(Boolean))].slice(0, 5);
});
// Section order / visibility from CMS. Keys missing from a saved list (newly added sections) go to the end, enabled.
const ALL = ['about', 'services', 'why', 'projects', 'process', 'stats', 'gallery', 'testimonials', 'team', 'faq', 'blog'];
const sections = computed(() => {
    const saved = home.value.sections || [];
    return [...saved, ...ALL.filter((k) => !saved.some((s) => s.key === k)).map((key) => ({ key, enabled: true }))];
});
const on = (key) => sections.value.find((s) => s.key === key)?.enabled !== false;
const ord = (key) => ({ order: sections.value.findIndex((s) => s.key === key) });

const current = ref(0);
let timer;
onMounted(async () => {
    data.value = (await api.get('/home')).data;
    timer = setInterval(() => heroImages.value.length && (current.value = (current.value + 1) % heroImages.value.length), 6000);
});
onBeforeUnmount(() => clearInterval(timer));
</script>

<template>
    <!-- HERO -->
    <section class="deco-grid relative overflow-hidden pt-[5.25rem] pb-16 sm:pt-32 sm:pb-20">
        <!-- soft background shapes -->
        <div class="pointer-events-none absolute -top-40 -left-40 size-[520px] rounded-full bg-brand/10 blur-3xl"></div>
        <div class="pointer-events-none absolute top-40 -right-32 size-[420px] rounded-full bg-gold/15 blur-3xl"></div>
        <Illustration name="leaf" class="float-slow pointer-events-none absolute bottom-6 left-[44%] hidden w-20 text-gold/60 lg:block" />

        <div class="container-x relative grid items-center gap-10 max-sm:px-3 sm:gap-14 lg:grid-cols-12">
            <!-- mobile/tablet: hero text sits in a soft card (client request 2026-12-08); desktop stays open -->
            <div class="rounded-[1.75rem] border border-line bg-surface/85 p-5 shadow-[0_18px_50px_-24px_rgb(0_0_0/.25)] backdrop-blur-md sm:p-9 lg:col-span-6 lg:rounded-none lg:border-0 lg:bg-transparent lg:p-0 lg:shadow-none lg:backdrop-blur-none">
                <p class="rise rise-1 inline-flex items-center gap-2 rounded-full border border-gold/40 bg-gold/10 px-3.5 py-1.5 text-xs font-medium text-ink">
                    <Sparkles class="size-3.5 text-gold" /> {{ $t("Interior design & build studio · Dhaka") }} </p>
                <h1 class="rise rise-2 mt-6 text-[2.15rem] leading-[1.1] sm:text-6xl lg:text-[4rem]" v-html="emph(home.hero_title)"></h1>
                <p class="rise rise-3 mt-5 max-w-lg text-base leading-relaxed sm:text-lg text-muted">{{ home.hero_text }}</p>
                <div class="rise rise-4 mt-9 flex flex-wrap items-center gap-3">
                    <RouterLink to="/contact-us" class="btn-brand shine">{{ $t("Book a free consultation") }} <ArrowRight class="size-4" /></RouterLink>
                    <RouterLink to="/portfolio" class="group inline-flex items-center gap-2 py-2 text-sm font-medium sm:px-3">
                        <span class="grid size-10 place-items-center rounded-full border border-line transition group-hover:border-brand group-hover:bg-brand group-hover:text-white"><ArrowUpRight class="size-4" /></span> {{ $t("Explore our work") }} </RouterLink>
                </div>
                <dl class="rise rise-4 mt-10 flex border-t border-line pt-6 lg:border-0 lg:pt-0 flex-wrap gap-x-10 gap-y-5">
                    <div v-for="s in (home.stats || []).slice(1, 4)" :key="s.label">
                        <dt class="font-display text-3xl text-brand sm:text-4xl"><Counter :value="s.value" /></dt>
                        <dd class="mt-1 text-sm text-muted">{{ s.label }}</dd>
                    </div>
                </dl>
            </div>

            <!-- arched photo composition -->
            <div class="relative mx-auto w-full max-w-[520px] lg:col-span-6 lg:mr-0">
                <div class="rise rise-2 relative aspect-[4/5] overflow-hidden rounded-t-[999px] rounded-b-3xl bg-surface-2 shadow-2xl shadow-brand/20 ring-8 ring-surface">
                    <template v-for="(src, k) in heroImages" :key="src">
                        <img v-if="k === current" :src="src" :alt="$t('SS Interior Studio project')" :fetchpriority="k === 0 ? 'high' : 'auto'"
                             class="kenburns absolute inset-0 size-full object-cover" />
                    </template>
                    <Skeleton v-if="!heroImages.length" class="absolute inset-0" />
                </div>
                <div class="float absolute -bottom-6 -left-4 w-40 overflow-hidden rounded-2xl border-4 border-surface shadow-xl sm:-left-12 sm:w-48">
                    <img v-if="heroImages[1]" :src="heroImages[(current + 1) % heroImages.length]" alt="" class="aspect-square size-full object-cover transition-opacity duration-700" />
                </div>
                <div class="float-slow absolute top-10 -right-2 rounded-2xl border border-line bg-surface/95 px-4 py-3 shadow-xl backdrop-blur sm:-right-8">
                    <p class="font-display text-2xl text-brand">{{ $n(new Date().getFullYear() - founded) }}{{ $t("+ yrs") }}</p>
                    <p class="text-xs text-muted">{{ $t("designing & building") }}</p>
                </div>
                <Illustration name="chair" class="pointer-events-none absolute -right-6 -bottom-10 hidden w-36 text-brand/70 sm:block" />
            </div>
        </div>
    </section>

    <!-- SERVICE TICKER -->
    <div class="overflow-hidden border-y border-line bg-surface py-4">
        <div class="marquee flex w-max gap-10 whitespace-nowrap" style="--marquee-speed: 50s">
            <template v-for="n in 2" :key="n">
                <span v-for="s in data?.services || []" :key="`${n}-${s.id}`" class="flex items-center gap-10 font-display text-xl text-ink/80">
                    {{ s.title }} <Star class="size-3.5 fill-gold text-gold" />
                </span>
            </template>
        </div>
    </div>

    <!-- Sections below are ordered / hidden from Admin -> Settings -> Home -> Page sections (CSS order on a flex column). -->
    <div class="flex flex-col">
    <!-- ABOUT -->
    <section v-if="on('about')" :style="ord('about')" class="container-x deco-grid grid items-center gap-14 py-24 lg:grid-cols-2">
        <div class="relative">
            <div class="aspect-[5/6] max-w-md overflow-hidden rounded-t-[999px] rounded-b-2xl bg-surface-2" v-reveal:img>
                <img v-if="home.about_image_url || data?.projects[1]" :src="home.about_image_url || data.projects[1].cover_url" :alt="$t('Our studio\'s work')" loading="lazy" class="size-full object-cover" />
            </div>
            <div class="absolute right-0 bottom-8 w-56 rounded-2xl bg-brand p-5 text-white shadow-xl lg:right-8">
                <Illustration name="plan" class="w-full text-white/70" />
                <p class="mt-3 text-sm">{{ $t("2D plans & 3D views before a single wall is touched.") }}</p>
            </div>
        </div>
        <div>
            <SectionHeading :eyebrow="home.about_eyebrow" :title="home.about_title" class="!mb-0" />
            <p class="mt-6 leading-relaxed text-muted" v-reveal>{{ home.about_text }}</p>
            <ul class="mt-8 grid gap-4 sm:grid-cols-2">
                <li v-for="(p, k) in home.about_points" :key="p" class="flex items-start gap-3 rounded-xl border border-line bg-surface p-4 text-sm" v-reveal="k * 80">
                    <span class="grid size-7 shrink-0 place-items-center rounded-full bg-gold/15 text-gold"><Check class="size-4" /></span>{{ p }}
                </li>
            </ul>
            <RouterLink to="/team" class="btn-primary mt-9">{{ $t("Meet the studio") }} <ArrowRight class="size-4" /></RouterLink>
        </div>
    </section>

    <!-- SERVICES -->
    <section v-if="on('services')" :style="ord('services')" class="relative deco-dots bg-surface py-24">
        <div class="container-x">
            <SectionHeading :eyebrow="$t('What we do')" :title="$t('Services shaped around *you*')" center :text="$t('From a single bedroom to a full office floor — one team designs it, builds it and hands you the keys.')" />
            <div v-if="data" class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                <RouterLink v-for="(s, k) in data.services" :key="s.id" :to="`/services/${s.slug}`" v-reveal="(k % 3) * 90"
                            class="group relative overflow-hidden rounded-3xl border border-line bg-paper p-7 transition duration-500 hover:-translate-y-1 hover:border-transparent hover:bg-brand hover:text-white hover:shadow-2xl hover:shadow-brand/25">
                    <span class="absolute top-6 right-7 font-display text-5xl text-line transition group-hover:text-white/15">{{ pad(k + 1) }}</span>
                    <span class="grid size-14 place-items-center rounded-2xl bg-gold/15 text-gold transition group-hover:bg-white/15 group-hover:text-white [&>svg]:size-6"><Icon :name="s.icon" /></span>
                    <h3 class="mt-6 text-2xl">{{ s.title }}</h3>
                    <p class="mt-3 line-clamp-3 text-sm leading-relaxed text-muted transition group-hover:text-white/75">{{ s.excerpt }}</p>
                    <span class="mt-6 inline-flex items-center gap-1.5 text-sm font-medium text-brand transition group-hover:text-gold">{{ $t("Discover") }} <ArrowRight class="size-4 transition group-hover:translate-x-1" /></span>
                </RouterLink>
            </div>
            <div v-else class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3"><Skeleton v-for="n in 6" :key="n" class="h-64" /></div>
        </div>
    </section>

    <!-- PROJECTS: bento -->
    <section v-if="on('projects')" :style="ord('projects')" class="container-x deco-glow py-24">
        <SectionHeading :eyebrow="$t('Portfolio')" :title="$t('Spaces we’ve *brought to life*')">
            <RouterLink to="/portfolio" class="btn-arrow shrink-0">{{ $t("View all projects") }} <ArrowRight class="size-5" /></RouterLink>
        </SectionHeading>
        <div v-if="data" class="grid auto-rows-[220px] gap-4 sm:auto-rows-[260px] sm:grid-cols-2 lg:grid-cols-4">
            <RouterLink v-for="(p, k) in data.projects.slice(0, 5)" :key="p.id" :to="`/portfolio/${p.slug}`" v-reveal:img="k * 90"
                        :class="['group relative overflow-hidden rounded-3xl bg-surface-2', k === 0 ? 'sm:col-span-2 sm:row-span-2' : '']">
                <img :src="p.cover_url" :alt="p.title" loading="lazy" class="size-full object-cover transition duration-[1.2s] group-hover:scale-105" />
                <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/0 to-transparent opacity-80 transition group-hover:opacity-100"></div>
                <div class="absolute inset-x-0 bottom-0 flex items-end justify-between gap-3 p-5 text-white">
                    <div>
                        <p class="text-xs tracking-wider text-gold uppercase">{{ p.category?.name }}</p>
                        <h3 :class="['mt-1 leading-snug', k === 0 ? 'text-2xl sm:text-3xl' : 'text-lg']">{{ p.title }}</h3>
                    </div>
                    <span class="grid size-10 shrink-0 translate-y-2 place-items-center rounded-full bg-white text-ink opacity-0 transition group-hover:translate-y-0 group-hover:opacity-100"><ArrowUpRight class="size-4" /></span>
                </div>
            </RouterLink>
        </div>
        <div v-else class="grid auto-rows-[260px] gap-4 sm:grid-cols-2 lg:grid-cols-4"><Skeleton v-for="n in 5" :key="n" :class="n === 1 ? 'sm:col-span-2 sm:row-span-2' : ''" /></div>
    </section>

    <!-- PROCESS: dark green band, vertical timeline (client request 2026-12-09: 6 detailed steps like their reference site).
         Old 4-column centred version kept in git history (1d1b809). -->
    <section v-if="on('process')" :style="ord('process')" class="relative overflow-hidden bg-night py-24 text-white">
        <img src="/images/stock/interior-3.webp" alt="" loading="lazy" class="pointer-events-none absolute inset-0 size-full object-cover opacity-[0.12]" />
        <Illustration name="arch" class="pointer-events-none absolute -right-10 -bottom-10 w-80 text-white/10" />
        <div class="container-x relative grid gap-12 lg:grid-cols-12">
            <div class="lg:col-span-5">
                <div class="lg:sticky lg:top-32" v-reveal>
                    <p class="eyebrow-box">{{ $t("How we work") }}</p>
                    <h2 class="mt-3 text-3xl sm:text-5xl" v-html="emph(home.process_title)"></h2>
                    <p v-if="home.process_intro" class="mt-6 max-w-md leading-relaxed text-white/65">{{ home.process_intro }}</p>
                    <RouterLink to="/contact-us" class="btn mt-8 bg-gold text-night hover:bg-white">{{ $t("Book a free consultation") }} <ArrowRight class="size-4" /></RouterLink>
                </div>
            </div>
            <ol class="relative lg:col-span-7">
                <span class="absolute top-2 bottom-2 left-[1.6rem] w-px bg-gradient-to-b from-gold via-white/20 to-gold/0 sm:left-7"></span>
                <li v-for="(p, k) in home.process" :key="k" class="relative pb-12 pl-20 last:pb-0 sm:pl-24" v-reveal="k * 90">
                    <span class="absolute top-0 left-0 grid size-[3.25rem] place-items-center rounded-full border border-gold/60 bg-night font-display text-lg text-gold sm:size-14 sm:text-xl">{{ $n(pad(k + 1)) }}</span>
                    <h3 class="pt-2 text-2xl sm:text-3xl">{{ p.title }}</h3>
                    <p class="mt-3 leading-relaxed whitespace-pre-line text-white/65">{{ p.text }}</p>
                </li>
            </ol>
        </div>
    </section>

    <!-- STATS -->
    <section v-if="on('stats')" :style="ord('stats')" class="container-x deco-grid py-20">
        <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
            <div v-for="(s, k) in home.stats" :key="s.label" class="lift rounded-3xl border border-line bg-surface p-7 text-center" v-reveal="k * 80">
                <p class="font-display text-4xl text-brand sm:text-5xl"><Counter :value="s.value" /></p>
                <p class="mt-2 text-sm text-muted">{{ s.label }}</p>
            </div>
        </div>
    </section>

    <!-- TESTIMONIALS -->
    <section v-if="on('testimonials') && appearance.show_testimonials && data?.testimonials.length" :style="ord('testimonials')" class="container-x deco-glow py-20">
        <SectionHeading :eyebrow="$t('Testimonials')" :title="$t('Kind words from *clients*')" center />
        <div class="grid gap-5 md:grid-cols-3">
            <figure v-for="t in data.testimonials.slice(0, 3)" :key="t.id" class="lift flex flex-col rounded-3xl border border-line bg-surface p-7">
                <div class="flex text-gold"><Star v-for="n in t.rating" :key="n" class="size-4 fill-current" /></div>
                <blockquote class="mt-4 flex-1 font-display text-lg leading-relaxed">“{{ t.quote }}”</blockquote>
                <figcaption class="mt-6 flex items-center gap-3">
                    <img v-if="t.avatar_url" :src="t.avatar_url" :alt="t.name" class="size-10 rounded-full object-cover" loading="lazy" />
                    <div><p class="text-sm font-semibold">{{ t.name }}</p><p class="text-xs text-muted">{{ t.role }}</p></div>
                </figcaption>
            </figure>
        </div>
    </section>

    <!-- TEAM -->
    <section v-if="on('team') && data?.team.length" :style="ord('team')" class="container-x deco-dots py-20">
        <SectionHeading :eyebrow="$t('Our people')" :title="$t('The hands behind the *work*')">
            <RouterLink to="/team" class="btn-arrow shrink-0">{{ $t("Full team") }} <ArrowRight class="size-5" /></RouterLink>
        </SectionHeading>
        <div class="grid grid-cols-2 gap-5 lg:grid-cols-4">
            <div v-for="(m, k) in data.team.slice(0, 4)" :key="m.id" v-reveal="k * 80">
                <TeamCard :member="m" :layout="appearance.team_layout === 'minimal' ? 'cards' : appearance.team_layout" />
            </div>
        </div>
    </section>

    <!-- JOURNAL -->
    <section v-if="on('blog') && appearance.show_blog_on_home && data?.posts.length" :style="ord('blog')" class="container-x deco-glow py-20">
        <SectionHeading :eyebrow="$t('Journal')" :title="$t('Ideas for your *next room*')">
            <RouterLink to="/blog" class="btn-arrow shrink-0">{{ $t("All articles") }} <ArrowRight class="size-5" /></RouterLink>
        </SectionHeading>
        <div class="grid gap-8 md:grid-cols-3">
            <div v-for="(p, k) in data.posts" :key="p.id" v-reveal="k * 80"><PostCard :post="p" /></div>
        </div>
    </section>

    <!-- WHY CHOOSE US (new) -->
    <section v-if="on('why') && home.why_items?.length" :style="ord('why')" class="container-x deco-dots py-24">
        <div class="grid gap-12 lg:grid-cols-12">
            <div class="lg:col-span-4">
                <div class="lg:sticky lg:top-32">
                    <SectionHeading :eyebrow="$t('Why us')" :title="home.why_title" class="!mb-6" />
                    <p class="text-muted">{{ $t("Interior work is a big decision. Here is what you can count on when you work with us.") }}</p>
                    <Illustration name="chair" class="mt-8 hidden w-48 text-brand/60 lg:block" />
                </div>
            </div>
            <div class="grid gap-5 sm:grid-cols-2 lg:col-span-8">
                <div v-for="(w, k) in home.why_items" :key="k" class="group lift relative overflow-hidden rounded-3xl border border-line bg-surface p-6 hover:border-gold/50" v-reveal="(k % 2) * 90">
                    <WhyArt :name="w.icon" class="pointer-events-none absolute top-4 right-4 w-20 text-brand/75 transition duration-500 group-hover:-rotate-3 group-hover:scale-105 sm:w-24" />
                    <span class="grid size-12 place-items-center rounded-2xl bg-brand text-white transition group-hover:rotate-6 [&>svg]:size-5"><Icon :name="w.icon" /></span>
                    <h3 class="mt-5 pr-14 text-xl sm:pr-16">{{ w.title }}</h3>
                    <p class="mt-2 text-sm leading-relaxed text-muted">{{ w.text }}</p>
                </div>
            </div>
        </div>
    </section>

    <!-- PHOTO GALLERY STRIP (new) — recent project photos, scrolls gently -->
    <section v-if="on('gallery') && data?.gallery?.length" :style="ord('gallery')" class="deco-dots overflow-hidden py-20">
        <div class="container-x"><SectionHeading :eyebrow="$t('From our sites')" :title="$t('A closer look at the *details*')" center /></div>
        <div class="marquee flex w-max gap-4" style="--marquee-speed: 80s">
            <RouterLink v-for="(g, k) in [...data.gallery, ...data.gallery]" :key="k" to="/portfolio"
                        :class="['shrink-0 overflow-hidden rounded-2xl bg-surface-2', k % 2 ? 'h-56 w-44 sm:h-72 sm:w-56' : 'h-56 w-72 sm:h-72 sm:w-96']">
                <img :src="g.url" :alt="$t('Project detail')" loading="lazy" class="size-full object-cover transition duration-700 hover:scale-105" />
            </RouterLink>
        </div>
    </section>

    <!-- FAQ (new) -->
    <section v-if="on('faq') && home.faq?.length" :style="ord('faq')" class="deco-glow bg-surface py-24">
        <div class="container-x grid gap-12 lg:grid-cols-12">
            <div class="lg:col-span-5">
                <SectionHeading :eyebrow="$t('FAQ')" :title="$t('Questions we *often hear*')" class="!mb-6" />
                <p class="text-muted">{{ $t("Can’t find your answer? Call us or send a message — we usually reply within a working day.") }}</p>
                <RouterLink to="/contact-us" class="btn-brand mt-8">{{ $t("Ask a question") }} <ArrowRight class="size-4" /></RouterLink>
            </div>
            <div class="divide-y divide-line rounded-3xl border border-line bg-paper lg:col-span-7">
                <details v-for="(f, k) in home.faq" :key="k" class="group px-6 py-5" :open="k === 0">
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-4 font-display text-lg">
                        {{ f.q }}
                        <span class="grid size-8 shrink-0 place-items-center rounded-full border border-line text-gold transition group-open:rotate-45 group-open:bg-gold group-open:text-white"><Plus class="size-4" /></span>
                    </summary>
                    <p class="mt-3 text-sm leading-relaxed text-muted">{{ f.a }}</p>
                </details>
            </div>
        </div>
    </section>
    </div>

    <CtaBand />
</template>
