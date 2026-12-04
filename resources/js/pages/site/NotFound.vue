<script setup>
import { useHead } from '@unhead/vue';
useHead({ title: 'Page not found', meta: [{ name: 'robots', content: 'noindex' }] });
</script>

<template>
    <section class="container-x grid min-h-[80vh] place-items-center pt-32 text-center">
        <div>
            <p class="font-display text-[9rem] leading-none text-line sm:text-[14rem]">404</p>
            <h1 class="-mt-4 text-3xl sm:text-5xl">This room doesn’t exist</h1>
            <p class="mt-4 text-muted">The page may have moved. Let’s get you somewhere beautiful.</p>
            <div class="mt-8 flex justify-center gap-3"><RouterLink to="/" class="btn-primary">Go home</RouterLink><RouterLink to="/portfolio" class="btn-ghost">See portfolio</RouterLink></div>
        </div>
    </section>
</template>
