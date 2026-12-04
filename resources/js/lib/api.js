import axios from 'axios';
import { toast } from 'vue-sonner';
import { trackStart, trackEnd } from './loading';

const api = axios.create({ baseURL: '/api', headers: { Accept: 'application/json' } });

api.interceptors.request.use((config) => {
    const token = localStorage.getItem('admin_token');
    if (token && config.url?.startsWith('/admin')) config.headers.Authorization = `Bearer ${token}`;
    // page-load tracking for skeletons (GETs only; background/silent calls don't block the page)
    if (config.method === 'get' && !config.silent) { config._tracked = true; trackStart(); }
    return config;
});

api.interceptors.response.use(
    (r) => { if (r.config._tracked) trackEnd(); return r; },
    (error) => {
        if (error.config?._tracked) trackEnd();
        const status = error.response?.status;
        if (status === 401 && error.config?.url?.startsWith('/admin') && !error.config.url.endsWith('/login')) {
            localStorage.removeItem('admin_token');
            if (!location.pathname.startsWith('/admin/login')) location.assign('/admin/login');
        } else if (status === 422) {
            const errs = error.response.data?.errors;
            toast.error(errs ? Object.values(errs)[0][0] : error.response.data?.message || 'Please check the form.');
        } else if (status === 429) {
            toast.error('Too many attempts — please wait a minute and try again.');
        } else if (status !== 404 && !error.config?.silent) {
            const ref = error.response?.data?.ref; // server error reference (Admin -> Error log)
            toast.error(error.response?.data?.message || 'Something went wrong. Please try again.', ref ? { description: `Reference: ${ref}` } : undefined);
        }
        return Promise.reject(error);
    },
);

export default api;
