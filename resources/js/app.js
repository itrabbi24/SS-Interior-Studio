import { createApp } from 'vue';
import { createPinia } from 'pinia';
import { createHead } from '@unhead/vue/client';
import App from './App.vue';
import router from './router';
import reveal from './lib/reveal';

createApp(App).use(createPinia()).use(createHead()).use(router).directive('reveal', reveal).mount('#app');
