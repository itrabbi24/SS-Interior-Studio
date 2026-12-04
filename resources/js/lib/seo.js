import { useHead } from '@unhead/vue';
import { computed, unref } from 'vue';
import { useSite } from '@/stores/site';

// Updates <title>/description/OG on client-side navigation (server already renders them on first load).
export function useSeo(getter) {
    const site = useSite();
    const meta = computed(() => {
        const m = (typeof getter === 'function' ? getter() : unref(getter)) || {};
        const name = site.settings.general?.site_name || 'SS Interior Studio';
        const title = m.title ? `${m.title} | ${name}` : site.settings.seo?.title;
        const description = m.description || site.settings.seo?.description;
        return { title, description, image: m.image };
    });
    useHead({
        title: () => meta.value.title,
        meta: [
            { name: 'description', content: () => meta.value.description },
            { property: 'og:title', content: () => meta.value.title },
            { property: 'og:description', content: () => meta.value.description },
            { property: 'og:url', content: () => location.href },
        ],
        link: [{ rel: 'canonical', href: () => location.origin + location.pathname }],
    });
}

export const strip = (html, n = 160) => (html || '').replace(/<[^>]+>/g, ' ').replace(/\s+/g, ' ').trim().slice(0, n);
