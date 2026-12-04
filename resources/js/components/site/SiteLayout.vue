<script setup>
import { onMounted } from 'vue';
import { useSite } from '@/stores/site';
import SiteHeader from './SiteHeader.vue';
import SiteFooter from './SiteFooter.vue';
import { MessageCircle } from 'lucide-vue-next';

const site = useSite();
onMounted(() => site.load());
</script>

<template>
    <a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-[100] btn-brand">Skip to content</a>
    <SiteHeader />
    <main id="main" class="min-h-[60vh]">
        <RouterView v-slot="{ Component, route }">
            <Transition name="page" mode="out-in">
                <component :is="Component" :key="route.path" />
            </Transition>
        </RouterView>
    </main>
    <SiteFooter />
    <a v-if="site.whatsappLink" :href="site.whatsappLink" target="_blank" rel="noopener" aria-label="Chat on WhatsApp"
       class="fixed right-4 bottom-4 z-40 grid size-14 place-items-center rounded-full bg-[#25d366] text-white shadow-xl shadow-black/20 transition hover:scale-110 sm:right-6 sm:bottom-6">
        <MessageCircle class="size-7" />
    </a>
</template>
