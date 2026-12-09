import { routing } from './lib/loading';
import { createRouter, createWebHistory } from 'vue-router';
import { useAuth } from '@/stores/auth';
import SiteLayout from '@/components/site/SiteLayout.vue';
import Home from '@/pages/site/Home.vue';

const site = (path, name, loader) => ({ path, name, component: loader });
const admin = (path, name, loader, meta = {}) => ({ path, name, component: loader, meta });

const routes = [
    {
        path: '/',
        component: SiteLayout,
        children: [
            site('', 'home', Home),
            site('services', 'services', () => import('@/pages/site/Services.vue')),
            site('services/:slug', 'service', () => import('@/pages/site/ServiceDetail.vue')),
            site('portfolio', 'portfolio', () => import('@/pages/site/Portfolio.vue')),
            site('portfolio/:slug', 'project', () => import('@/pages/site/ProjectDetail.vue')),
            site('work-samples', 'samples', () => import('@/pages/site/Samples.vue')),
            site('materials', 'materials', () => import('@/pages/site/Samples.vue')),
            site('team', 'team', () => import('@/pages/site/Team.vue')),
            site('blog', 'blog', () => import('@/pages/site/Blog.vue')),
            site('blog/:slug', 'post', () => import('@/pages/site/PostDetail.vue')),
            site('contact-us', 'contact', () => import('@/pages/site/Contact.vue')),
            site(':pathMatch(.*)*', 'not-found', () => import('@/pages/site/NotFound.vue')),
        ],
    },
    { path: '/admin/login', name: 'admin.login', component: () => import('@/pages/admin/Login.vue'), meta: { guest: true } },
    {
        path: '/admin',
        component: () => import('@/components/admin/AdminLayout.vue'),
        meta: { auth: true },
        children: [
            admin('', 'admin.dashboard', () => import('@/pages/admin/Dashboard.vue')),
            admin('slides', 'admin.slides', () => import('@/pages/admin/Slides.vue')),
            admin('services', 'admin.services', () => import('@/pages/admin/Services.vue')),
            admin('projects', 'admin.projects', () => import('@/pages/admin/Projects.vue')),
            admin('projects/new', 'admin.projects.new', () => import('@/pages/admin/ProjectEdit.vue')),
            admin('projects/:id', 'admin.projects.edit', () => import('@/pages/admin/ProjectEdit.vue')),
            admin('project-categories', 'admin.project-categories', () => import('@/pages/admin/Categories.vue'), { resource: 'project-categories', title: 'Portfolio Categories', count: 'projects_count' }),
            admin('team', 'admin.team', () => import('@/pages/admin/Team.vue')),
            admin('posts', 'admin.posts', () => import('@/pages/admin/Posts.vue')),
            admin('posts/new', 'admin.posts.new', () => import('@/pages/admin/PostEdit.vue')),
            admin('posts/:id', 'admin.posts.edit', () => import('@/pages/admin/PostEdit.vue')),
            admin('post-categories', 'admin.post-categories', () => import('@/pages/admin/Categories.vue'), { resource: 'post-categories', title: 'Blog Categories', count: 'posts_count' }),
            admin('testimonials', 'admin.testimonials', () => import('@/pages/admin/Testimonials.vue')),
            admin('samples', 'admin.samples', () => import('@/pages/admin/Samples.vue')),
            admin('messages', 'admin.messages', () => import('@/pages/admin/Messages.vue')),
            admin('analytics', 'admin.analytics', () => import('@/pages/admin/Analytics.vue')),
            admin('error-logs', 'admin.errors', () => import('@/pages/admin/ErrorLogs.vue')),
            admin('settings', 'admin.settings', () => import('@/pages/admin/Settings.vue')),
            admin('profile', 'admin.profile', () => import('@/pages/admin/Profile.vue')),
        ],
    },
];

const router = createRouter({
    history: createWebHistory(),
    routes,
    scrollBehavior(to, from, saved) {
        if (saved) return saved;
        if (to.hash) return { el: to.hash, behavior: 'smooth', top: 90 };
        if (to.path === from.path) return false; // query-only changes (filters, pagination)
        return { top: 0 };
    },
});

// Lazy page chunks download after beforeEach and before afterEach - flag that window for skeletons.
router.beforeEach((to, from) => { if (to.path !== from.path) routing.value = true; });

router.beforeEach(async (to) => {
    if (!to.matched.some((r) => r.meta.auth || r.meta.guest)) return true;
    const auth = useAuth();
    const user = await auth.fetchUser();
    if (to.matched.some((r) => r.meta.auth) && !user) return { name: 'admin.login', query: { redirect: to.fullPath } };
    if (to.meta.guest && user) return { name: 'admin.dashboard' };
    return true;
});

// While a lazy page chunk downloads (slow internet) the layouts show a skeleton (lib/loading.js).
router.afterEach(() => { routing.value = false; });
router.onError(() => { routing.value = false; });

// A new deploy can invalidate lazy chunk names — reload once instead of showing a blank page.
router.onError((err, to) => {
    routing.value = false;
    if (/Failed to fetch dynamically imported module|Importing a module script failed/.test(err?.message)) {
        location.assign(to.fullPath);
    }
});

export default router;
