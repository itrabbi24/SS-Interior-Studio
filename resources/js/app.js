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
setTimeout(hideLoader, 10000);
