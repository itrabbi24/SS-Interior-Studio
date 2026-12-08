import { createApp } from 'vue';
import { createPinia } from 'pinia';
import { createHead } from '@unhead/vue/client';
import App from './App.vue';
import router from './router';
import reveal from './lib/reveal';
import i18n, { locale } from './lib/i18n';
import { watch } from 'vue';
import { useSite } from './stores/site';

const pinia = createPinia();
createApp(App).use(pinia).use(createHead()).use(i18n).use(router).directive('reveal', reveal).mount('#app');
// Language switched: reload translated site settings (pages re-fetch via the :key on RouterView in the layouts).
watch(locale, () => useSite(pinia).load(true));

// Remove the 3D first-load loader (resources/views/partials/loader.blade.php) once the first page is ready.
// Page data then shows its own skeletons. Safety timeout so the loader can never get stuck.
const hideLoader = () => {
    const el = document.getElementById('site-loader');
    if (!el) return;
    el.classList.add('done');
    setTimeout(() => el.remove(), 600);
};
// Keep it up at least ~900ms from page start so it is actually seen on every reload (SPA navigation never reloads).
const LOADER_MIN_MS = 900;
router.isReady().then(() => setTimeout(() => requestAnimationFrame(hideLoader), Math.max(0, LOADER_MIN_MS - performance.now())));
// old: router.isReady().then(() => requestAnimationFrame(hideLoader));

// Visitor analytics (Admin -> Analytics). Public pages only; browsers with an admin login are not counted.
let firstView = true;
router.afterEach((to, from) => {
    if (to.path.startsWith('/admin') || localStorage.getItem('admin_token') || (!firstView && to.path === from.path)) return;
    const referrer = firstView ? document.referrer : '';
    firstView = false;
    setTimeout(() => { // let the page set its <title> first
        const body = new Blob([JSON.stringify({ path: to.path, title: document.title, referrer })], { type: 'application/json' });
        if (!navigator.sendBeacon?.('/api/track', body)) fetch('/api/track', { method: 'POST', body, keepalive: true, headers: { 'Content-Type': 'application/json', Accept: 'application/json' } }).catch(() => {});
    }, 600);
});
setTimeout(hideLoader, 10000);
