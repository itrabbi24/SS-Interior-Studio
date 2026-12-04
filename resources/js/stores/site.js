import { defineStore } from 'pinia';
import api from '@/lib/api';
import { applyAppearance } from '@/lib/theme';

export const useSite = defineStore('site', {
    state: () => ({ settings: window.__SITE__ || {}, services: [], loaded: false }),
    getters: {
        whatsappLink: (s) => (s.settings.contact?.whatsapp ? `https://wa.me/${s.settings.contact.whatsapp.replace(/\D/g, '')}` : null),
        copyright: (s) => (s.settings.footer?.copyright || '').replace('{year}', new Date().getFullYear()),
    },
    actions: {
        async load(force = false) {
            if (this.loaded && !force) return;
            const { data } = await api.get('/site');
            this.settings = data.settings;
            this.services = data.services;
            this.loaded = true;
            applyAppearance(data.settings.appearance);
        },
    },
});
