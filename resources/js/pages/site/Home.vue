<script setup>
import { ref, computed, onMounted } from 'vue';
import { ArrowUpRight, ArrowRight, Plus, Minus, Star } from 'lucide-vue-next';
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

const site = useSite();
useSeo({});
const data = ref(null);
const home = computed(() => site.settings.home || {});
const appearance = computed(() => site.settings.appearance || {});
const founded = computed(() => site.settings.general?.founded_year || 2019);

// Hero photo strip: CMS "hero images" first, then project covers.
const strip = computed(() => {
    if (!data.value) return [];
    const slides = data.value.slides.map((s) => ({ src: s.image_url, caption: s.title, to: s.button_link || '/portfolio' }));
    const projects = data.value.projects.map((p) => ({ src: p.cover_url, caption: p.title, to: `/portfolio/${p.slug}` }));
    return [...slides, ...projects].filter((i) => i.src).slice(0, 10);
});

// Project index: floating preview follows the cursor on desktop.
const active = ref(-1);
const pos = ref({ x: 0, y: 0 });
const move = (e) => (pos.value = { x: e.clientX, y: e.clientY });

const openService = ref(0);

onMounted(async () => {
    data.value = (await api.get('/home')).data;
});
</script>

<template>
    <!-- HERO -->
    <section class="relative overflow-hidden pt-28 sm:pt-36">
        <div class="container-x">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-line pb-5 text-[11px] tracking-[0.22em] text-muted uppercase">
                <span class="eyebrow">Interior architecture</span>
                <span class="hidden sm:block">Dhaka, Bangladesh</span>
                <span>Est. {{ founded }}</span>
            </div>

            <div class="grid gap-10 pt-10 pb-12 lg:grid-cols-12 lg:items-end lg:pt-14">
                <h1 class="text-[3.2rem] leading-[0.92] sm:text-8xl lg:col-span-9 lg:text-[8.5rem]" v-html="emph(home.hero_title)"></h1>
                <div class="relative lg:col-span-3">
                    <!-- Rotating badge -->
                    <RouterLink to="/contact-us" class="group absolute -top-36 right-0 hidden size-32 lg:block" aria-label="Book a free consultation">
                        <svg viewBox="0 0 100 100" class="spin-slow size-full text-ink">
                            <defs><path id="circ" d="M50,50 m-38,0 a38,38 0 1,1 76,0 a38,38 0 1,1 -76,0" /></defs>
                            <text font-size="9.5" letter-spacing="3.2" fill="currentColor"><textPath href="#circ">FREE CONSULTATION • BOOK NOW •</textPath></text>
                        </svg>
                        <span class="absolute inset-0 m-auto grid size-12 place-items-center rounded-full bg-brand text-brand-ink transition group-hover:scale-110"><ArrowUpRight class="size-5" /></span>
                    </RouterLink>
                    <p class="text-base leading-relaxed text-muted">{{ home.hero_text }}</p>
                    <div class="mt-6 flex flex-wrap gap-2">
                        <RouterLink to="/portfolio" class="btn-primary">See our work <ArrowRight class="size-4" /></RouterLink>
                        <RouterLink to="/contact-us" class="btn-ghost">Talk to us</RouterLink>
                    </div>
                </div>
            </div>
        </div>

        <!-- Moving photo strip -->
        <div class="relative">
            <div v-if="strip.length" class="marquee flex w-max gap-4 sm:gap-5" style="--marquee-speed: 70s">
                <RouterLink v-for="(img, k) in [...strip, ...strip]" :key="k" :to="img.to"
                            :class="['group relative shrink-0 overflow-hidden rounded-[1.25rem] bg-surface-2', k % 3 === 1 ? 'h-[300px] w-[240px] sm:h-[440px] sm:w-[340px]' : 'h-[300px] w-[420px] sm:h-[440px] sm:w-[600px]']">
                    <img :src="img.src" :alt="img.caption" :loading="k < 3 ? 'eager' : 'lazy'" :fetchpriority="k === 0 ? 'high' : 'auto'" class="size-full object-cover transition duration-[1.4s] group-hover:scale-105" />
                    <span class="absolute bottom-3 left-3 max-w-[85%] truncate rounded-full bg-paper/85 px-3 py-1.5 text-xs font-medium text-ink backdrop-blur">{{ img.caption }}</span>
                </RouterLink>
            </div>
            <div v-else class="container-x"><Skeleton class="h-[300px] sm:h-[440px]" /></div>
        </div>
    </section>

    <!-- NUMBERS -->
    <section class="container-x mt-16 grid grid-cols-2 border-y border-line lg:grid-cols-4">
        <div v-for="(s, k) in home.stats" :key="s.label" :class="['py-8 sm:py-10', k % 2 ? 'pl-5 sm:pl-8' : '', k > 0 ? 'lg:border-l lg:border-line lg:pl-8' : '', k % 2 ? 'border-l border-line' : '']" v-reveal="k * 70">
            <p class="font-display text-5xl tracking-tight sm:text-6xl">{{ s.value }}</p>
            <p class="mt-2 text-sm text-muted">{{ s.label }}</p>
        </div>
    </section>

    <!-- STUDIO -->
    <section class="container-x py-24 lg:py-36">
        <SectionHeading index="01" :eyebrow="home.about_eyebrow" :title="home.about_title" />
        <div class="grid gap-10 lg:grid-cols-12">
            <div class="lg:col-span-5" v-reveal>
                <p class="text-xl leading-relaxed">{{ home.about_text }}</p>
                <ul class="mt-10 divide-y divide-line border-y border-line">
                    <li v-for="(p, k) in home.about_points" :key="p" class="flex items-center justify-between py-4 text-sm">
                        <span>{{ p }}</span><span class="text-xs text-muted tabular-nums">{{ pad(k + 1) }}</span>
                    </li>
                </ul>
                <RouterLink to="/team" class="group mt-8 inline-flex items-center gap-2 text-sm font-medium">Meet the people <ArrowRight class="size-4 transition group-hover:translate-x-1" /></RouterLink>
            </div>
            <div class="grid grid-cols-5 gap-4 lg:col-span-7" v-reveal="120">
                <div class="col-span-3 aspect-[3/4] overflow-hidden rounded-[1.25rem] bg-surface-2">
                    <img v-if="home.about_image_url || data?.projects[1]" :src="home.about_image_url || data.projects[1].cover_url" alt="Studio project" loading="lazy" class="size-full object-cover" />
                </div>
                <div class="col-span-2 flex flex-col gap-4 pt-16">
                    <div class="aspect-square overflow-hidden rounded-[1.25rem] bg-surface-2">
                        <img v-if="data?.projects[3]" :src="data.projects[3].cover_url" alt="" loading="lazy" class="size-full object-cover" />
                    </div>
                    <div class="rounded-[1.25rem] bg-brand p-5 text-brand-ink">
                        <p class="font-display text-4xl">{{ new Date().getFullYear() - founded }}+</p>
                        <p class="mt-1 text-sm opacity-80">years of drawing and building</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- SELECTED WORK — index list with cursor preview -->
    <section class="container-x pb-24 lg:pb-36" @mousemove="move">
        <SectionHeading index="02" eyebrow="Selected work" title="Recent *spaces*">
            <RouterLink to="/portfolio" class="btn-primary shrink-0">All projects <ArrowUpRight class="size-4" /></RouterLink>
        </SectionHeading>
        <ol v-if="data" class="border-t border-line" @mouseleave="active = -1">
            <li v-for="(p, k) in data.projects" :key="p.id" @mouseenter="active = k">
                <RouterLink :to="`/portfolio/${p.slug}`" class="group grid grid-cols-12 items-center gap-4 border-b border-line py-5 transition sm:py-7">
                    <span class="col-span-2 text-xs text-muted tabular-nums sm:col-span-1">{{ pad(k + 1) }}</span>
                    <img :src="p.cover_url" alt="" loading="lazy" class="col-span-3 aspect-[4/3] rounded-lg object-cover lg:hidden" />
                    <h3 class="col-span-7 text-xl leading-tight transition group-hover:translate-x-2 sm:text-3xl lg:col-span-7 lg:text-4xl">{{ p.title }}</h3>
                    <span class="col-span-3 hidden text-sm text-muted lg:block">{{ p.category?.name }}</span>
                    <span class="col-span-1 hidden justify-self-end lg:block"><ArrowUpRight class="size-5 text-muted transition group-hover:rotate-45 group-hover:text-ink" /></span>
                </RouterLink>
            </li>
        </ol>
        <div v-else class="space-y-3"><Skeleton v-for="n in 5" :key="n" class="h-16" /></div>
        <!-- Floating preview (desktop pointer only) -->
        <Teleport to="body">
            <div v-if="data && active >= 0" class="pointer-events-none fixed z-30 hidden h-60 w-80 overflow-hidden rounded-2xl shadow-2xl transition-transform duration-200 ease-out lg:block [@media(hover:none)]:!hidden"
                 :style="{ left: 0, top: 0, transform: `translate(${pos.x + 24}px, ${pos.y - 120}px)` }">
                <img :src="data.projects[active]?.cover_url" alt="" class="size-full object-cover" />
            </div>
        </Teleport>
    </section>

    <!-- SERVICES — accordion -->
    <section class="bg-surface py-24 lg:py-36">
        <div class="container-x grid gap-12 lg:grid-cols-12">
            <div class="lg:col-span-4">
                <div class="lg:sticky lg:top-32">
                    <SectionHeading index="03" eyebrow="Services" title="What we *do*" />
                    <p class="-mt-6 max-w-sm text-muted">Every brief gets its own team — from a single room to a multi-floor fit-out.</p>
                    <RouterLink to="/services" class="btn-ghost mt-8">All services <ArrowUpRight class="size-4" /></RouterLink>
                </div>
            </div>
            <div class="lg:col-span-8">
                <div v-if="data" class="border-t border-line">
                    <div v-for="(s, k) in data.services" :key="s.id" class="border-b border-line">
                        <button class="flex w-full items-center gap-5 py-6 text-left sm:py-8" @click="openService = openService === k ? -1 : k" :aria-expanded="openService === k">
                            <span class="text-xs text-muted tabular-nums">{{ pad(k + 1) }}</span>
                            <span class="flex-1 font-display text-2xl sm:text-4xl">{{ s.title }}</span>
                            <span :class="['grid size-10 shrink-0 place-items-center rounded-full border transition', openService === k ? 'border-ink bg-ink text-paper' : 'border-line']">
                                <Minus v-if="openService === k" class="size-4" /><Plus v-else class="size-4" />
                            </span>
                        </button>
                        <div class="grid transition-all duration-500" :class="openService === k ? 'grid-rows-[1fr] opacity-100' : 'grid-rows-[0fr] opacity-0'">
                            <div class="overflow-hidden">
                                <div class="grid gap-6 pb-8 sm:grid-cols-2 sm:pl-10">
                                    <div>
                                        <span class="inline-grid size-11 place-items-center rounded-xl bg-brand/10 text-brand [&>svg]:size-5"><Icon :name="s.icon" /></span>
                                        <p class="mt-4 text-muted">{{ s.excerpt }}</p>
                                        <RouterLink :to="`/services/${s.slug}`" class="group mt-5 inline-flex items-center gap-2 text-sm font-medium">Read more <ArrowRight class="size-4 transition group-hover:translate-x-1" /></RouterLink>
                                    </div>
                                    <ul class="space-y-2 text-sm">
                                        <li v-for="f in s.features" :key="f" class="flex gap-3 border-b border-line pb-2"><span class="mt-1.5 size-1.5 shrink-0 rounded-full bg-gold"></span>{{ f }}</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div v-else class="space-y-3"><Skeleton v-for="n in 6" :key="n" class="h-20" /></div>
            </div>
        </div>
    </section>

    <!-- PROCESS -->
    <section class="container-x py-24 lg:py-36">
        <SectionHeading index="04" eyebrow="Process" :title="home.process_title" />
        <ol class="grid gap-px overflow-hidden rounded-[1.25rem] border border-line bg-line sm:grid-cols-2 lg:grid-cols-4">
            <li v-for="(p, k) in home.process" :key="k" class="flex min-h-72 flex-col justify-between bg-paper p-7" v-reveal="k * 90">
                <span class="font-serif text-6xl text-gold italic">{{ pad(k + 1) }}</span>
                <div>
                    <h3 class="text-2xl">{{ p.title }}</h3>
                    <p class="mt-3 text-sm leading-relaxed text-muted">{{ p.text }}</p>
                </div>
            </li>
        </ol>
    </section>

    <!-- TESTIMONIALS -->
    <section v-if="appearance.show_testimonials && data?.testimonials.length" class="container-x pb-24">
        <SectionHeading index="05" eyebrow="Clients" title="In their *words*" />
        <div class="-mx-5 flex snap-x snap-mandatory gap-5 overflow-x-auto px-5 pb-4 [scrollbar-width:none] sm:mx-0 sm:px-0">
            <figure v-for="t in data.testimonials" :key="t.id" class="flex w-[85%] shrink-0 snap-start flex-col justify-between rounded-[1.25rem] bg-surface p-8 sm:w-[460px]">
                <blockquote class="font-serif text-2xl leading-snug italic">“{{ t.quote }}”</blockquote>
                <figcaption class="mt-8 flex items-center gap-3 border-t border-line pt-5">
                    <img v-if="t.avatar_url" :src="t.avatar_url" :alt="t.name" class="size-11 rounded-full object-cover" loading="lazy" />
                    <div class="flex-1"><p class="font-medium">{{ t.name }}</p><p class="text-xs text-muted">{{ t.role }}</p></div>
                    <div class="flex text-gold"><Star v-for="n in t.rating" :key="n" class="size-3.5 fill-current" /></div>
                </figcaption>
            </figure>
        </div>
    </section>

    <!-- TEAM — horizontal strip -->
    <section v-if="data?.team.length" class="pb-24">
        <div class="container-x">
            <SectionHeading index="06" eyebrow="People" title="The *team* behind the work">
                <RouterLink to="/team" class="btn-ghost shrink-0">Full team <ArrowUpRight class="size-4" /></RouterLink>
            </SectionHeading>
        </div>
        <div class="container-x">
            <div class="-mx-5 flex snap-x gap-5 overflow-x-auto px-5 pb-4 [scrollbar-width:none] sm:-mx-8 sm:px-8 lg:-mx-12 lg:px-12">
                <div v-for="m in data.team" :key="m.id" class="w-[70%] shrink-0 snap-start sm:w-[300px]">
                    <TeamCard :member="m" :layout="appearance.team_layout === 'minimal' ? 'grid' : appearance.team_layout" />
                </div>
            </div>
        </div>
    </section>

    <!-- JOURNAL -->
    <section v-if="appearance.show_blog_on_home && data?.posts.length" class="container-x">
        <SectionHeading index="07" eyebrow="Journal" title="Notes from the *studio*">
            <RouterLink to="/blog" class="btn-ghost shrink-0">All articles <ArrowUpRight class="size-4" /></RouterLink>
        </SectionHeading>
        <div class="grid gap-10 md:grid-cols-3">
            <div v-for="(p, k) in data.posts" :key="p.id" v-reveal="k * 90"><PostCard :post="p" /></div>
        </div>
    </section>

    <CtaBand />
</template>
