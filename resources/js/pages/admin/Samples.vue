<script setup>
// Work samples (residential / office rooms) + material samples. Public: /work-samples and /materials.
// Rows without any photo stay hidden on the website.
import TransFields from '@/components/admin/TransFields.vue';
import { ref, computed, onMounted } from 'vue';
import draggable from 'vuedraggable';
import { toast } from 'vue-sonner';
import { Plus, Pencil, Trash2, GripVertical, ImagePlus, Loader2, X } from 'lucide-vue-next';
import api from '@/lib/api';
import { t } from '@/lib/i18n';
import { useCrud } from '@/lib/crud';
import PageHeader from '@/components/admin/PageHeader.vue';
import Drawer from '@/components/admin/Drawer.vue';
import ImageField from '@/components/admin/ImageField.vue';
import Toggle from '@/components/admin/Toggle.vue';

const GROUPS = [['residential', 'Residential'], ['office', 'Office'], ['material', 'Materials']];
const crud = useCrud('samples', { label: 'sample' });
const tab = ref('residential');
const form = ref(null);
onMounted(() => crud.load());

// draggable needs a writable list per tab; reorder sends only this tab's ids.
const list = computed({
    get: () => crud.items.value.filter((s) => s.group === tab.value),
    set: (v) => (crud.items.value = [...crud.items.value.filter((s) => s.group !== tab.value), ...v]),
});
async function reorder() {
    await api.post('/admin/samples/reorder', { ids: list.value.map((s) => s.id) });
}

const url = (p) => (p?.startsWith('/') || p?.startsWith('http') ? p : `/storage/${p}`);
const edit = (s) => (form.value = s ? { ...s, images: [...(s.images || [])] } : { group: tab.value, title: '', description: '', cover_image: null, images: [], is_active: true });
async function submit() {
    await crud.save(form.value);
    form.value = null;
    crud.load();
}

const busy = ref(false);
const picker = ref(null);
async function addPhotos(files) {
    busy.value = true;
    try {
        for (const file of [...files].filter((f) => f.type.startsWith('image/'))) {
            const fd = new FormData();
            fd.append('file', file);
            fd.append('folder', 'samples');
            form.value.images.push((await api.post('/admin/upload', fd)).data.path);
        }
        toast.success(t('Photos uploaded'));
    } finally { busy.value = false; if (picker.value) picker.value.value = ''; }
}
</script>

<template>
    <div>
        <PageHeader :title="$t('Samples')" :subtitle="$t('Work samples by room (residential & office) and material samples. Items without photos are hidden on the website.')">
            <button class="btn-brand" @click="edit()"><Plus class="size-4" /> {{ $t("Add item") }}</button>
        </PageHeader>

        <div class="mb-5 flex flex-wrap gap-2">
            <button v-for="[k, label] in GROUPS" :key="k" @click="tab = k"
                    :class="['rounded-full px-4 py-2 text-sm font-medium transition', tab === k ? 'bg-brand text-brand-ink' : 'bg-surface-2 text-muted hover:text-ink']">
                {{ $t(label) }} <span class="ml-1 opacity-70">{{ crud.items.value.filter((s) => s.group === k).length }}</span>
            </button>
        </div>

        <draggable v-model="list" item-key="id" handle=".handle" class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3" @end="reorder">
            <template #item="{ element: s }">
                <div class="card overflow-hidden">
                    <div class="relative aspect-[4/3] bg-surface-2">
                        <img v-if="s.cover_url" :src="s.cover_url" alt="" class="size-full object-cover" />
                        <p v-else class="grid size-full place-items-center text-sm text-muted">{{ $t("No photos yet") }}</p>
                        <span class="absolute right-2 bottom-2 rounded-full bg-black/60 px-2 py-0.5 text-[11px] text-white">{{ (s.images || []).length }} {{ $t("photos") }}</span>
                    </div>
                    <div class="flex items-center gap-2 p-3">
                        <button class="handle cursor-grab text-muted" :aria-label="$t('Drag')"><GripVertical class="size-4" /></button>
                        <p class="flex-1 truncate font-semibold">{{ s.title }}</p>
                        <button @click="crud.toggle(s, 'is_active')" :class="['rounded-full px-2.5 py-1 text-[11px]', s.is_active ? 'bg-emerald-500/15 text-emerald-600' : 'bg-surface-2 text-muted']">{{ s.is_active ? $t('Visible') : $t('Hidden') }}</button>
                        <button class="grid size-8 place-items-center rounded-lg hover:bg-surface-2" @click="edit(s)" :aria-label="$t('Edit')"><Pencil class="size-4" /></button>
                        <button class="grid size-8 place-items-center rounded-lg text-red-500 hover:bg-red-500/10" @click="crud.remove(s, s.title)" :aria-label="$t('Delete')"><Trash2 class="size-4" /></button>
                    </div>
                </div>
            </template>
        </draggable>
        <p v-if="!crud.loading.value && !list.length" class="card p-10 text-center text-muted">{{ $t("Nothing here yet.") }}</p>

        <Drawer :open="!!form" :title="form?.id ? $t('Edit item') : $t('New item')" @close="form = null">
            <form v-if="form" id="s-form" class="space-y-4" @submit.prevent="submit">
                <div>
                    <label class="field-label">{{ $t("Type") }}</label>
                    <select v-model="form.group" class="input"><option v-for="[k, label] in GROUPS" :key="k" :value="k">{{ $t(label) }}</option></select>
                </div>
                <div><label class="field-label">{{ $t("Title *") }}</label><input v-model="form.title" class="input" required :placeholder="$t('e.g. Kitchen Cabinet')" /></div>
                <div><label class="field-label">{{ $t("Short description") }}</label><textarea v-model="form.description" class="input" rows="3"></textarea></div>
                <ImageField :key="form.id" v-model="form.cover_image" :url="form.cover_image ? url(form.cover_image) : null" :label="$t('Cover photo (optional — first photo is used if empty)')" folder="samples" aspect="aspect-[4/3]" />
                <div>
                    <label class="field-label">{{ $t("Photos") }}</label>
                    <draggable v-model="form.images" :item-key="(p) => p" class="grid grid-cols-3 gap-2">
                        <template #item="{ element: p, index: i }">
                            <div class="group relative aspect-square cursor-grab overflow-hidden rounded-lg bg-surface-2">
                                <img :src="url(p)" alt="" class="size-full object-cover" />
                                <button type="button" class="absolute top-1 right-1 grid size-6 place-items-center rounded-full bg-red-500 text-white opacity-0 transition group-hover:opacity-100" @click="form.images.splice(i, 1)" :aria-label="$t('Remove image')"><X class="size-3.5" /></button>
                            </div>
                        </template>
                        <template #footer>
                            <button type="button" @click="picker.click()" :disabled="busy" class="grid aspect-square place-items-center rounded-lg border-2 border-dashed border-line text-muted hover:border-brand hover:text-brand">
                                <Loader2 v-if="busy" class="size-6 animate-spin" /><ImagePlus v-else class="size-6" />
                            </button>
                        </template>
                    </draggable>
                    <p class="mt-1 text-xs text-muted">{{ $t("Select several photos at once. Drag to reorder.") }}</p>
                    <input ref="picker" type="file" accept="image/*" multiple class="hidden" @change="addPhotos($event.target.files)" />
                </div>
                <TransFields :form="form" :fields="[{ key: 'title', label: 'Title' }, { key: 'description', label: 'Short description', type: 'textarea' }]" />
                <Toggle v-model="form.is_active" :label="$t('Show on website')" />
            </form>
            <template #footer>
                <button class="btn-ghost" @click="form = null">{{ $t("Cancel") }}</button>
                <button class="btn-brand" form="s-form" :disabled="crud.saving.value || busy" :aria-busy="!!(crud.saving.value)">{{ $t("Save") }}</button>
            </template>
        </Drawer>
    </div>
</template>
