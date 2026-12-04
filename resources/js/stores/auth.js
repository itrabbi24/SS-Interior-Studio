import { defineStore } from 'pinia';
import api from '@/lib/api';

export const useAuth = defineStore('auth', {
    state: () => ({ user: null, token: localStorage.getItem('admin_token') }),
    actions: {
        async login(payload) {
            const { data } = await api.post('/admin/login', payload);
            this.token = data.token;
            this.user = data.user;
            localStorage.setItem('admin_token', data.token);
        },
        async fetchUser() {
            if (!this.token) return null;
            if (this.user) return this.user;
            try {
                this.user = (await api.get('/admin/me', { silent: true })).data;
            } catch {
                this.clear();
            }
            return this.user;
        },
        async logout() {
            try { await api.post('/admin/logout'); } catch { /* token may already be gone */ }
            this.clear();
        },
        clear() {
            this.user = null;
            this.token = null;
            localStorage.removeItem('admin_token');
        },
    },
});
