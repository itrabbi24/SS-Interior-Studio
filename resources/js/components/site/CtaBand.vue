<script setup>
import { useSite } from '@/stores/site';
import { ArrowRight, Phone } from 'lucide-vue-next';
const site = useSite();
</script>

<template>
    <section class="container-x mt-24">
        <div class="relative overflow-hidden rounded-[2rem] bg-[#121419] px-6 py-16 text-white ring-1 ring-white/5 sm:px-14 sm:py-20" v-reveal>
            <img v-if="site.settings.home?.cta_image_url" :src="site.settings.home.cta_image_url" alt="" class="absolute inset-0 size-full object-cover opacity-25" loading="lazy" />
            <div class="absolute -right-24 -bottom-24 size-96 rounded-full bg-brand/40 blur-3xl"></div>
            <div class="relative flex flex-col gap-8 lg:flex-row lg:items-end lg:justify-between">
                <div class="max-w-2xl">
                    <h2 class="text-3xl leading-tight sm:text-5xl">{{ site.settings.home?.cta_title }}</h2>
                    <p class="mt-4 text-white/70">{{ site.settings.home?.cta_text }}</p>
                </div>
                <div class="flex flex-wrap gap-3">
                    <RouterLink to="/contact-us" class="btn bg-white text-black hover:bg-brand hover:text-white">Book a consultation <ArrowRight class="size-4" /></RouterLink>
                    <a :href="`tel:${site.settings.contact?.phone}`" class="btn border border-white/30 hover:border-white"><Phone class="size-4" /> Call now</a>
                </div>
            </div>
        </div>
    </section>
</template>
