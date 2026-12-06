<script setup>
import TransFields from '@/components/admin/TransFields.vue';
import { t as tr } from '@/lib/i18n';
import { ref, computed, onMounted } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import draggable from 'vuedraggable';
import { toast } from 'vue-sonner';
import { UploadCloud, Trash2, Star, Loader2, ExternalLink, ArrowLeft, GripVertical, LayoutGrid, Columns3, GalleryHorizontal } from 'lucide-vue-next';
import api from '@/lib/api';
import { confirmDelete } from '@/lib/confirm';
import PageHeader from '@/components/admin/PageHeader.vue';
import Toggle from '@/components/admin/Toggle.vue';
import RichEditor from '@/components/admin/RichEditor.vue';
import SeoFields from '@/components/admin/SeoFields.vue';
import DatePicker from '@/components/admin/DatePicker.vue';

const route = useRoute();
const router = useRouter();
const id = computed(() => route.params.id);
const categories = ref([]);
const form = ref(null);
const images = ref([]);
const saving = ref(false);
const uploading = ref(0);
const drag = ref(false);
const fileInput = ref(null);

onMounted(async () => {
    categories.value = (await api.get('/admin/project-categories')).data;
    if (id.value) {
        const { data } = await api.get(`/admin/projects/${id.value}`);
        images.value = data.images;
        form.value = data;
    } else {
        form.value = { title: '', project_category_id: categories.value[0]?.id ?? null, client: '', location: '', area: '', architect: '', completed_at: null, excerpt: '', body: '', cover_image: null, gallery_layout: 'masonry', is_featured: false, is_published: true };
    }
});

async function save() {
    saving.value = true;
    try {
        const payload = { ...form.value };
        delete payload.images; delete payload.category;
        if (id.value) {
            form.value = { ...(await api.put(`/admin/projects/${id.value}`, payload)).data };
            toast.success(tr('Project saved'));
        } else {
            const { data } = await api.post('/admin/projects', payload);
            toast.success(tr('Project created — now add photos to its gallery'));
            router.replace(`/admin/projects/${data.id}`);
        }
    } finally { saving.value = false; }
}

// Uploads in batches of 4 so large phone photo sets don't hit request-size limits.
async function upload(files) {
    files = [...files].filter((f) => f.type.startsWith('image/'));
    if (!files.length) return;
    if (!id.value) return toast.error(tr('Save the project first, then add photos.'));
    uploading.value = files.length;
    const t = toast.loading(tr("Uploading {n} photo(s)…", { n: files.length }));
    try {
        for (let i = 0; i < files.length; i += 4) {
            const fd = new FormData();
            files.slice(i, i + 4).forEach((f) => fd.append('images[]', f));
            const { data } = await api.post(`/admin/projects/${id.value}/images`, fd);
            images.value.push(...data);
            uploading.value = Math.max(0, files.length - i - 4);
        }
        if (!form.value.cover_image && images.value[0]) form.value.cover_image = images.value[0].path;
        toast.success(tr('{n} photo(s) added', { n: files.length }), { id: t });
    } catch {
        toast.error(tr('Some photos failed to upload'), { id: t });
    } finally { uploading.value = 0; }
}

async function removeImage(img) {
    if (!(await confirmDelete(tr('this photo')))) return;
    await api.delete(`/admin/projects/${id.value}/images/${img.id}`);
    images.value = images.value.filter((i) => i.id !== img.id);
    if (form.value.cover_image === img.path) form.value.cover_image = null;
    toast.success(tr('Photo deleted'));
}
async function setCover(img) {
    form.value.cover_image = img.path;
    await api.put(`/admin/projects/${id.value}`, { title: form.value.title, cover_image: img.path });
    toast.success(tr('Cover photo updated'));
}
async function saveCaption(img) {
    await api.put(`/admin/projects/${id.value}/images/${img.id}`, { caption: img.caption });
    toast.success(tr('Caption saved'));
}
const reorder = async () => { await api.post(`/admin/projects/${id.value}/images/reorder`, { ids: images.value.map((i) => i.id) }); toast.success(tr('Gallery order saved')); };
const layouts = [['masonry', 'Masonry', Columns3], ['grid', 'Square grid', LayoutGrid], ['carousel', 'Carousel', GalleryHorizontal]];
</script>

<template>
    <div v-if="form">
        <RouterLink to="/admin/projects" class="mb-4 inline-flex items-center gap-1 text-sm text-muted hover:text-ink"><ArrowLeft class="size-4" /> {{ $t("All projects") }}</RouterLink>
        <PageHeader :title="id ? form.title || $t('Edit project') : $t('New project')">
            <a v-if="id && form.slug" :href="`/portfolio/${form.slug}`" target="_blank" class="btn-ghost"><ExternalLink class="size-4" /> {{ $t("View live") }}</a>
            <button class="btn-brand" :disabled="saving" :aria-busy="!!(saving)" @click="save">{{ saving ? $t('Saving…') : id ? $t('Save changes') : $t('Create project') }}</button>
        </PageHeader>

        <div class="grid gap-6 xl:grid-cols-3">
            <div class="space-y-5 xl:col-span-2">
                <section class="card space-y-4 p-6">
                    <div><label class="field-label">{{ $t("Project name *") }}</label><input v-model="form.title" class="input" required /></div>
                    <div><label class="field-label">{{ $t("Short summary") }}</label><textarea v-model="form.excerpt" class="input" rows="2" :placeholder="$t('One or two sentences shown at the top of the project page.')"></textarea></div>
                    <RichEditor v-model="form.body" :label="$t('Project story (optional)')" />
                </section>

                <!-- GALLERY -->
                <section class="card p-6">
                    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
                        <div><h2 class="text-xl">{{ $t("Photo gallery") }} <span class="text-sm text-muted">({{ $n(images.length) }})</span></h2><p class="text-xs text-muted">{{ $t("Drag to reorder · ★ sets the cover · photos are auto-optimised") }}</p></div>
                        <button class="btn-primary" :disabled="!id || uploading" @click="fileInput.click()"><UploadCloud class="size-4" /> {{ $t("Add photos") }}</button>
                    </div>
                    <div :class="['mb-5 rounded-xl border-2 border-dashed p-8 text-center text-sm transition', drag ? 'border-brand bg-brand/5' : 'border-line', !id && 'opacity-50']"
                         @dragover.prevent="drag = true" @dragleave="drag = false" @drop.prevent="drag = false; upload($event.dataTransfer.files)">
                        <template v-if="uploading"><Loader2 class="mx-auto size-6 animate-spin text-brand" /><p class="mt-2">{{ $t("Uploading…") }} {{ uploading }} {{ $t("left") }}</p></template>
                        <template v-else><UploadCloud class="mx-auto size-7 text-muted" /><p class="mt-2">{{ id ? $t('Drop photos here — select many at once') : $t('Create the project first, then add photos') }}</p></template>
                    </div>
                    <input ref="fileInput" type="file" accept="image/*" multiple class="hidden" @change="upload($event.target.files); $event.target.value = ''" />
                    <draggable v-model="images" item-key="id" class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-4" @end="reorder">
                        <template #item="{ element: img }">
                            <div :class="['group overflow-hidden rounded-xl border bg-surface', form.cover_image === img.path ? 'border-gold ring-2 ring-gold/40' : 'border-line']">
                                <div class="relative aspect-square cursor-grab bg-surface-2">
                                    <img :src="img.url" alt="" class="size-full object-cover" loading="lazy" />
                                    <GripVertical class="absolute top-2 left-2 size-5 text-white drop-shadow" />
                                    <div class="absolute top-2 right-2 flex gap-1">
                                        <button @click="setCover(img)" :class="['grid size-8 place-items-center rounded-full', form.cover_image === img.path ? 'bg-gold text-white' : 'bg-black/50 text-white opacity-0 group-hover:opacity-100']" :title="$t('Set as cover')"><Star class="size-4" :class="form.cover_image === img.path && 'fill-current'" /></button>
                                        <button @click="removeImage(img)" class="grid size-8 place-items-center rounded-full bg-red-500 text-white opacity-0 group-hover:opacity-100" :title="$t('Delete photo')"><Trash2 class="size-4" /></button>
                                    </div>
                                </div>
                                <input v-model="img.caption" @change="saveCaption(img)" class="w-full bg-transparent px-2.5 py-2 text-xs outline-none placeholder:text-muted" :placeholder="$t('Caption…')" />
                            </div>
                        </template>
                    </draggable>
                </section>
            </div>

            <aside class="space-y-5">
                <section class="card space-y-4 p-6">
                    <Toggle v-model="form.is_published" :label="$t('Published')" :hint="$t('Visible on the website')" />
                    <Toggle v-model="form.is_featured" :label="$t('Featured')" :hint="$t('Shown on the home page')" />
                    <div>
                        <label class="field-label">{{ $t("Gallery style") }}</label>
                        <div class="grid grid-cols-3 gap-2">
                            <button v-for="[v, l, ico] in layouts" :key="v" type="button" @click="form.gallery_layout = v"
                                    :class="['flex flex-col items-center gap-1 rounded-xl border p-3 text-xs transition', form.gallery_layout === v ? 'border-brand bg-brand/10 text-brand' : 'border-line hover:border-ink']">
                                <component :is="ico" class="size-5" /> {{ l }}
                            </button>
                        </div>
                    </div>
                </section>
                <section class="card space-y-4 p-6">
                    <div>
                        <label class="field-label">{{ $t("Category") }}</label>
                        <select v-model="form.project_category_id" class="input"><option :value="null">{{ $t("— None —") }}</option><option v-for="c in categories" :key="c.id" :value="c.id">{{ c.name }}</option></select>
                        <RouterLink to="/admin/project-categories" class="mt-1 inline-block text-xs text-brand">{{ $t("Manage categories") }}</RouterLink>
                    </div>
                    <div><label class="field-label">{{ $t("Client") }}</label><input v-model="form.client" class="input" /></div>
                    <div><label class="field-label">{{ $t("Location") }}</label><input v-model="form.location" class="input" :placeholder="$t('e.g. Banani, Dhaka')" /></div>
                    <div class="grid grid-cols-2 gap-3">
                        <div><label class="field-label">{{ $t("Area") }}</label><input v-model="form.area" class="input" :placeholder="$t('2,400 sft')" /></div>
                        <div><label class="field-label">{{ $t("Completed") }}</label><!-- was: <input type="date"> --><DatePicker v-model="form.completed_at" /></div>
                    </div>
                    <div><label class="field-label">{{ $t("Architect") }}</label><input v-model="form.architect" class="input" /></div>
                    <div><label class="field-label">{{ $t("URL slug") }}</label><input v-model="form.slug" class="input" :placeholder="$t('auto from name')" /></div>
                </section>
                <TransFields :form="form" :fields="[{ key: 'title', label: 'Title' }, { key: 'location', label: 'Location' }, { key: 'excerpt', label: 'Short summary', type: 'textarea' }, { key: 'body', label: 'Project story (optional)', type: 'rich' }, { key: 'meta_title', label: 'Meta title' }, { key: 'meta_description', label: 'Meta description', type: 'textarea' }]" />
                <SeoFields :form="form" :fallback-title="form.title" :fallback-desc="form.excerpt" :path="`/portfolio/${form.slug || '…'}`" />
            </aside>
        </div>
    </div>
    <div v-else class="grid h-64 place-items-center"><Loader2 class="size-7 animate-spin text-brand" /></div>
</template>
