<script setup>
import { fmtDate } from '@/lib/i18n';
import { ref, onMounted, watch } from 'vue';
import { Plus, Pencil, Trash2, Search, ExternalLink } from 'lucide-vue-next';
import { useCrud } from '@/lib/crud';
import PageHeader from '@/components/admin/PageHeader.vue';

const crud = useCrud('posts', { label: 'article' });
const q = ref('');
const page = ref(1);
const load = () => crud.load({ q: q.value || undefined, page: page.value });
let timer;
watch(q, () => { clearTimeout(timer); timer = setTimeout(() => { page.value = 1; load(); }, 300); });
watch(page, load);
onMounted(load);
const fmt = (d) => (d ? fmtDate(d) : '—');
</script>

<template>
    <div>
        <PageHeader :title="$t('Journal articles')" :subtitle="$t('Blog posts help your website rank on Google.')">
            <RouterLink to="/admin/posts/new" class="btn-brand"><Plus class="size-4" /> {{ $t("New article") }}</RouterLink>
        </PageHeader>
        <label class="relative mb-5 block"><Search class="absolute top-1/2 left-3.5 size-4 -translate-y-1/2 text-muted" /><input v-model="q" class="input pl-10" :placeholder="$t('Search articles…')" /></label>
        <div class="card divide-y divide-line">
            <div v-for="p in crud.items.value" :key="p.id" class="flex items-center gap-4 p-4">
                <img v-if="p.cover_url" :src="p.cover_url" alt="" class="hidden size-14 rounded-lg object-cover sm:block" />
                <div class="min-w-0 flex-1">
                    <RouterLink :to="`/admin/posts/${p.id}`" class="block truncate font-semibold hover:text-brand">{{ p.title }}</RouterLink>
                    <p class="text-xs text-muted">{{ p.category?.name || $t('Uncategorised') }} · {{ fmt(p.published_at) }}</p>
                </div>
                <button @click="crud.toggle(p, 'is_published')" :class="['rounded-full px-2.5 py-1 text-[11px]', p.is_published ? 'bg-emerald-500/15 text-emerald-600' : 'bg-surface-2 text-muted']">{{ p.is_published ? $t('Published') : $t('Draft') }}</button>
                <a :href="`/blog/${p.slug}`" target="_blank" class="grid size-9 place-items-center rounded-lg hover:bg-surface-2" :aria-label="$t('View')"><ExternalLink class="size-4" /></a>
                <RouterLink :to="`/admin/posts/${p.id}`" class="grid size-9 place-items-center rounded-lg hover:bg-surface-2" :aria-label="$t('Edit')"><Pencil class="size-4" /></RouterLink>
                <button class="grid size-9 place-items-center rounded-lg text-red-500 hover:bg-red-500/10" @click="crud.remove(p, p.title)" :aria-label="$t('Delete')"><Trash2 class="size-4" /></button>
            </div>
            <p v-if="!crud.loading.value && !crud.items.value.length" class="p-10 text-center text-muted">{{ $t("No articles yet.") }}</p>
        </div>
        <nav v-if="crud.meta.value?.last_page > 1" class="mt-8 flex justify-center gap-2">
            <button v-for="n in crud.meta.value.last_page" :key="n" @click="page = n" :class="['size-10 rounded-full text-sm', n === page ? 'bg-ink text-paper' : 'border border-line']">{{ n }}</button>
        </nav>
    </div>
</template>
