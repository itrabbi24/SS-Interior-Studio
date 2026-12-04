import { createApp } from 'vue';
import { createPinia } from 'pinia';
import { createHead } from '@unhead/vue/client';
import App from './App.vue';
import router from './router';
import reveal from './lib/reveal';

createApp(App).use(createPinia()).use(createHead()).use(router).directive('reveal', reveal).mount('#app');

// Remove the 3D first-load loader (resources/views/partials/loader.blade.php) once the first page is ready.
// Page data then shows its own skeletons. Safety timeout so the loader can never get stuck.
const hideLoader = () => {
    const el = document.getElementById('site-loader');
    if (!el) return;
    el.classList.add('done');
    setTimeout(() => el.remove(), 600);
};
router.isReady().then(() => requestAnimationFrame(hideLoader));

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
