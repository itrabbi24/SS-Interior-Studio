<script setup>
import TransFields from '@/components/admin/TransFields.vue';
import { t } from '@/lib/i18n';
import DatePicker from '@/components/admin/DatePicker.vue';
import { ref, computed, onMounted } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { toast } from 'vue-sonner';
import { ArrowLeft, ExternalLink, Loader2 } from 'lucide-vue-next';
import api from '@/lib/api';
import PageHeader from '@/components/admin/PageHeader.vue';
import Toggle from '@/components/admin/Toggle.vue';
import RichEditor from '@/components/admin/RichEditor.vue';
import ImageField from '@/components/admin/ImageField.vue';
import ListInput from '@/components/admin/ListInput.vue';
import SeoFields from '@/components/admin/SeoFields.vue';

const route = useRoute();
const router = useRouter();
const id = computed(() => route.params.id);
const form = ref(null);
const categories = ref([]);
const saving = ref(false);

onMounted(async () => {
    categories.value = (await api.get('/admin/post-categories')).data;
    form.value = id.value
        ? { ...(await api.get(`/admin/posts/${id.value}`)).data }
        : { title: '', post_category_id: categories.value[0]?.id ?? null, excerpt: '', body: '', cover_image: null, tags: [], is_published: true, published_at: null };
    if (form.value.published_at) form.value.published_at = form.value.published_at.slice(0, 16);
});

async function save() {
    saving.value = true;
    try {
        const payload = { ...form.value };
        delete payload.category;
        if (id.value) {
            await api.put(`/admin/posts/${id.value}`, payload);
            toast.success(t('Article saved'));
        } else {
            const { data } = await api.post('/admin/posts', payload);
            toast.success(t('Article created'));
            router.replace(`/admin/posts/${data.id}`);
        }
    } finally { saving.value = false; }
}
</script>

<template>
    <div v-if="form">
        <RouterLink to="/admin/posts" class="mb-4 inline-flex items-center gap-1 text-sm text-muted hover:text-ink"><ArrowLeft class="size-4" /> {{ $t("All articles") }}</RouterLink>
        <PageHeader :title="id ? $t('Edit article') : $t('New article')">
            <a v-if="id && form.slug" :href="`/blog/${form.slug}`" target="_blank" class="btn-ghost"><ExternalLink class="size-4" /> {{ $t("View") }}</a>
            <button class="btn-brand" :disabled="saving" :aria-busy="!!(saving)" @click="save">{{ saving ? $t('Saving…') : $t('Save article') }}</button>
        </PageHeader>
        <div class="grid gap-6 xl:grid-cols-3">
            <section class="card space-y-4 p-6 xl:col-span-2">
                <div><label class="field-label">{{ $t("Title *") }}</label><input v-model="form.title" class="input text-lg" required /></div>
                <div><label class="field-label">{{ $t("Excerpt") }}</label><textarea v-model="form.excerpt" class="input" rows="2"></textarea></div>
                <RichEditor v-model="form.body" :label="$t('Content')" />
            </section>
            <aside class="space-y-5">
                <section class="card space-y-4 p-6">
                    <Toggle v-model="form.is_published" :label="$t('Published')" />
                    <div><label class="field-label">{{ $t("Publish date") }}</label><!-- was: <input type="datetime-local"> --><DatePicker v-model="form.published_at" time /></div>
                    <div><label class="field-label">{{ $t("Category") }}</label><select v-model="form.post_category_id" class="input"><option :value="null">{{ $t("— None —") }}</option><option v-for="c in categories" :key="c.id" :value="c.id">{{ c.name }}</option></select></div>
                    <ImageField v-model="form.cover_image" :url="form.cover_url" :label="$t('Cover image')" folder="posts" />
                    <ListInput v-model="form.tags" :label="$t('Tags')" />
                    <div><label class="field-label">{{ $t("URL slug") }}</label><input v-model="form.slug" class="input" :placeholder="$t('auto from title')" /></div>
                </section>
                <TransFields :form="form" :fields="[{ key: 'title', label: 'Title' }, { key: 'excerpt', label: 'Excerpt', type: 'textarea' }, { key: 'body', label: 'Content', type: 'rich' }, { key: 'meta_title', label: 'Meta title' }, { key: 'meta_description', label: 'Meta description', type: 'textarea' }]" />
                <SeoFields :form="form" :fallback-title="form.title" :fallback-desc="form.excerpt" :path="`/blog/${form.slug || '…'}`" />
            </aside>
        </div>
    </div>
    <div v-else class="grid h-64 place-items-center"><Loader2 class="size-7 animate-spin text-brand" /></div>
</template>
