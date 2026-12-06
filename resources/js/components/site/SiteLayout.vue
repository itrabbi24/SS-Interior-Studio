<script setup>
import { ref, onMounted, onUnmounted } from 'vue';
import { useSite } from '@/stores/site';
import SiteHeader from './SiteHeader.vue';
import SiteFooter from './SiteFooter.vue';
import PageSkeleton from './PageSkeleton.vue';
import { routing } from '@/lib/loading';
import { locale } from '@/lib/i18n';
import { MessageCircle, ArrowUp } from 'lucide-vue-next';

const site = useSite();
onMounted(() => site.load());
// Scroll progress bar + back-to-top button (v5).
const progress = ref(0);
const onScroll = () => { const h = document.documentElement.scrollHeight - innerHeight; progress.value = h > 0 ? scrollY / h : 0; };
onMounted(() => addEventListener('scroll', onScroll, { passive: true }));
onUnmounted(() => removeEventListener('scroll', onScroll));
// Templates can't access window globals (scrollTo), so wrap it here.
const toTop = () => window.scrollTo({ top: 0, behavior: 'smooth' });
</script>

<template>
    <a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-[100] btn-brand">{{ $t("Skip to content") }}</a>
    <div class="scroll-progress" :style="{ transform: `scaleX(${progress})` }" aria-hidden="true"></div>
    <SiteHeader />
    <main id="main" class="min-h-[60vh]">
        <PageSkeleton v-if="routing" />
        <div v-show="!routing">
        <RouterView v-slot="{ Component, route }">
            <Transition name="page" mode="out-in">
                <component :is="Component" :key="route.path + locale" />
            </Transition>
        </RouterView>
        </div>
    </main>
    <SiteFooter />
    <a v-if="site.whatsappLink" :href="site.whatsappLink" target="_blank" rel="noopener" :aria-label="$t('Chat on WhatsApp')"
       class="fixed right-4 bottom-4 z-40 grid size-14 place-items-center rounded-full bg-[#25d366] text-white shadow-xl shadow-black/20 transition hover:scale-110 sm:right-6 sm:bottom-6">
        <MessageCircle class="size-7" />
    </a>
    <Transition enter-from-class="opacity-0 translate-y-3" leave-to-class="opacity-0 translate-y-3">
        <button v-if="progress > 0.15" @click="toTop" :aria-label="$t('Back to top')"
                class="fixed right-5 bottom-22 z-40 grid size-11 place-items-center rounded-full border border-line bg-surface/90 text-ink shadow-lg backdrop-blur transition duration-300 hover:-translate-y-1 hover:border-gold hover:text-gold sm:right-7 sm:bottom-24">
            <ArrowUp class="size-4" />
        </button>
    </Transition>
</template>
