<script setup>
import { useHead } from '@unhead/vue';
import Illustration from '@/components/site/Illustration.vue';
// SPA 404 (server also returns a real 404 status for unknown URLs). Matches resources/views/errors/404.blade.php.
useHead({ title: 'Page not found', meta: [{ name: 'robots', content: 'noindex' }] });
</script>

<template>
    <section class="relative grid min-h-[85vh] place-items-center overflow-hidden pt-32 pb-16 text-center">
        <div class="pointer-events-none absolute -top-40 -left-32 size-[420px] rounded-full bg-brand/15 blur-3xl"></div>
        <div class="pointer-events-none absolute -right-24 -bottom-32 size-[360px] rounded-full bg-gold/20 blur-3xl"></div>
        <div class="container-x relative">
            <Illustration name="arch" class="float mx-auto w-40 text-gold" />
            <p class="rise rise-1 font-display text-8xl leading-none text-brand sm:text-9xl">40<em>4</em></p>
            <h1 class="rise rise-2 mt-4 text-3xl sm:text-4xl">This room doesn’t <em>exist</em></h1>
            <p class="rise rise-3 mx-auto mt-4 max-w-md text-muted">The page may have moved or never been built. Let’s get you back to a space that does.</p>
            <div class="rise rise-4 mt-8 flex flex-wrap justify-center gap-3">
                <RouterLink to="/" class="btn-brand shine">Back to home</RouterLink>
                <RouterLink to="/portfolio" class="btn-ghost">See our projects</RouterLink>
            </div>
        </div>
    </section>
</template>
