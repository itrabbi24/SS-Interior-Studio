<script setup>
import { ref, onMounted, watch } from 'vue';
import { Plus, Pencil, Trash2, Search, Star, Images, ExternalLink } from 'lucide-vue-next';
import api from '@/lib/api';
import { useCrud } from '@/lib/crud';
import PageHeader from '@/components/admin/PageHeader.vue';

const crud = useCrud('projects', { label: 'project' });
const q = ref('');
const category = ref('');
const categories = ref([]);
const page = ref(1);
const load = () => crud.load({ q: q.value || undefined, category: category.value || undefined, page: page.value });
let t;
watch(q, () => { clearTimeout(t); t = setTimeout(() => { page.value = 1; load(); }, 300); });
watch(category, () => { page.value = 1; load(); });
watch(page, load);
onMounted(async () => {
    load();
    categories.value = (await api.get('/admin/project-categories')).data;
});
</script>

<template>
    <div>
        <PageHeader :title="$t('Projects & Galleries')" :subtitle="$t('Your portfolio. Each project has its own photo gallery.')">
            <RouterLink to="/admin/projects/new" class="btn-brand"><Plus class="size-4" /> {{ $t("New project") }}</RouterLink>
        </PageHeader>
        <div class="mb-5 flex flex-col gap-3 sm:flex-row">
            <label class="relative flex-1"><Search class="absolute top-1/2 left-3.5 size-4 -translate-y-1/2 text-muted" /><input v-model="q" class="input pl-10" :placeholder="$t('Search projects…')" /></label>
            <select v-model="category" class="input sm:w-56"><option value="">{{ $t("All categories") }}</option><option v-for="c in categories" :key="c.id" :value="c.id">{{ c.name }}</option></select>
        </div>
        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
            <div v-for="p in crud.items.value" :key="p.id" class="card group overflow-hidden">
                <RouterLink :to="`/admin/projects/${p.id}`" class="relative block aspect-[4/3] bg-surface-2">
                    <img v-if="p.cover_url" :src="p.cover_url" alt="" class="size-full object-cover" loading="lazy" />
                    <span class="absolute top-3 left-3 inline-flex items-center gap-1 rounded-full bg-black/60 px-2.5 py-1 text-xs text-white backdrop-blur"><Images class="size-3.5" /> {{ $n(p.images_count) }}</span>
                    <span v-if="p.is_featured" class="absolute top-3 right-3 grid size-7 place-items-center rounded-full bg-gold text-white" :title="$t('Featured on home page')"><Star class="size-3.5 fill-current" /></span>
                </RouterLink>
                <div class="flex items-start justify-between gap-2 p-4">
                    <div class="min-w-0">
                        <p class="line-clamp-2 font-semibold leading-snug">{{ p.title }}</p>
                        <p class="text-xs text-muted">{{ p.category?.name || $t('Uncategorised') }}</p>
                    </div>
                    <div class="flex shrink-0 items-center gap-1">
                        <button @click="crud.toggle(p, 'is_published')" :class="['rounded-full px-2.5 py-1 text-[11px]', p.is_published ? 'bg-emerald-500/15 text-emerald-600' : 'bg-surface-2 text-muted']">{{ p.is_published ? $t('Live') : $t('Draft') }}</button>
                        <a :href="`/portfolio/${p.slug}`" target="_blank" class="grid size-8 place-items-center rounded-lg hover:bg-surface-2" :aria-label="$t('View')"><ExternalLink class="size-4" /></a>
                        <RouterLink :to="`/admin/projects/${p.id}`" class="grid size-8 place-items-center rounded-lg hover:bg-surface-2" :aria-label="$t('Edit')"><Pencil class="size-4" /></RouterLink>
                        <button class="grid size-8 place-items-center rounded-lg text-red-500 hover:bg-red-500/10" @click="crud.remove(p, p.title)" :aria-label="$t('Delete')"><Trash2 class="size-4" /></button>
                    </div>
                </div>
            </div>
        </div>
        <p v-if="!crud.loading.value && !crud.items.value.length" class="card p-10 text-center text-muted">{{ $t("No projects found.") }}</p>
        <nav v-if="crud.meta.value?.last_page > 1" class="mt-8 flex justify-center gap-2">
            <button v-for="n in crud.meta.value.last_page" :key="n" @click="page = n" :class="['size-10 rounded-full text-sm', n === page ? 'bg-ink text-paper' : 'border border-line']">{{ n }}</button>
        </nav>
    </div>
</template>
