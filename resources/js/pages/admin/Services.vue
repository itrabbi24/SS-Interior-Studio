<script setup>
import TransFields from '@/components/admin/TransFields.vue';
import { ref, onMounted } from 'vue';
import draggable from 'vuedraggable';
import { Plus, Pencil, Trash2, GripVertical, ExternalLink } from 'lucide-vue-next';
import { useCrud } from '@/lib/crud';
import { ICONS } from '@/lib/icons';
import PageHeader from '@/components/admin/PageHeader.vue';
import Drawer from '@/components/admin/Drawer.vue';
import ImageField from '@/components/admin/ImageField.vue';
import Toggle from '@/components/admin/Toggle.vue';
import ListInput from '@/components/admin/ListInput.vue';
import RichEditor from '@/components/admin/RichEditor.vue';
import SeoFields from '@/components/admin/SeoFields.vue';
import Icon from '@/components/site/Icon.vue';

const crud = useCrud('services', { label: 'service' });
const form = ref(null);
onMounted(() => crud.load());
const edit = (s) => (form.value = s ? { ...s, features: [...(s.features || [])] } : { title: '', icon: 'sparkles', excerpt: '', body: '', image: null, features: [], is_active: true });
async function submit() {
    await crud.save(form.value);
    form.value = null;
    crud.load();
}
</script>

<template>
    <div>
        <PageHeader :title="$t('Services')" :subtitle="$t('Shown on the home page, services page and in the menu. Drag to reorder.')">
            <button class="btn-brand" @click="edit()"><Plus class="size-4" /> {{ $t("Add service") }}</button>
        </PageHeader>
        <draggable v-model="crud.items.value" item-key="id" handle=".handle" class="space-y-3" @end="crud.reorder()">
            <template #item="{ element: s }">
                <div class="card flex items-center gap-4 p-4">
                    <button class="handle grid size-9 shrink-0 cursor-grab place-items-center rounded-lg text-muted hover:bg-surface-2" :aria-label="$t('Drag to reorder')"><GripVertical class="size-4" /></button>
                    <span class="grid size-11 shrink-0 place-items-center rounded-xl bg-brand/10 text-brand [&>svg]:size-5"><Icon :name="s.icon" /></span>
                    <div class="min-w-0 flex-1"><p class="font-semibold">{{ s.title }}</p><p class="truncate text-sm text-muted">{{ s.excerpt }}</p></div>
                    <button @click="crud.toggle(s, 'is_active')" :class="['hidden rounded-full px-3 py-1 text-xs sm:block', s.is_active ? 'bg-emerald-500/15 text-emerald-600' : 'bg-surface-2 text-muted']">{{ s.is_active ? $t('Visible') : $t('Hidden') }}</button>
                    <a :href="`/services/${s.slug}`" target="_blank" class="grid size-9 place-items-center rounded-lg hover:bg-surface-2" :aria-label="$t('View')"><ExternalLink class="size-4" /></a>
                    <button class="grid size-9 place-items-center rounded-lg hover:bg-surface-2" @click="edit(s)" :aria-label="$t('Edit')"><Pencil class="size-4" /></button>
                    <button class="grid size-9 place-items-center rounded-lg text-red-500 hover:bg-red-500/10" @click="crud.remove(s, s.title)" :aria-label="$t('Delete')"><Trash2 class="size-4" /></button>
                </div>
            </template>
        </draggable>

        <Drawer :open="!!form" :title="form?.id ? $t('Edit service') : $t('New service')" wide @close="form = null">
            <form v-if="form" id="svc-form" class="space-y-5" @submit.prevent="submit">
                <div class="grid gap-4 sm:grid-cols-2">
                    <div><label class="field-label">{{ $t("Title *") }}</label><input v-model="form.title" class="input" required /></div>
                    <div><label class="field-label">{{ $t("URL slug") }}</label><input v-model="form.slug" class="input" :placeholder="$t('auto from title')" /></div>
                </div>
                <div>
                    <label class="field-label">{{ $t("Icon") }}</label>
                    <div class="flex flex-wrap gap-2">
                        <button v-for="(c, key) in ICONS" :key="key" type="button" @click="form.icon = key" :title="key"
                                :class="['grid size-10 place-items-center rounded-lg border transition [&>svg]:size-4', form.icon === key ? 'border-brand bg-brand text-brand-ink' : 'border-line hover:border-ink']">
                            <component :is="c" />
                        </button>
                    </div>
                </div>
                <div><label class="field-label">{{ $t("Short description") }}</label><textarea v-model="form.excerpt" class="input" rows="3"></textarea></div>
                <ListInput v-model="form.features" :label="$t('Key features')" :placeholder="$t('e.g. Custom kitchens & wardrobes')" />
                <ImageField v-model="form.image" :url="form.image_url" :label="$t('Image (optional)')" folder="services" />
                <RichEditor v-model="form.body" :label="$t('Full description')" />
                <TransFields :form="form" :fields="[{ key: 'title', label: 'Title' }, { key: 'excerpt', label: 'Short summary', type: 'textarea' }, { key: 'features', label: 'Key features', type: 'list' }, { key: 'body', label: 'Full description', type: 'rich' }, { key: 'meta_title', label: 'Meta title' }, { key: 'meta_description', label: 'Meta description', type: 'textarea' }]" />
                <Toggle v-model="form.is_active" :label="$t('Show on website')" />
                <SeoFields :form="form" :fallback-title="form.title" :fallback-desc="form.excerpt" :path="`/services/${form.slug || '…'}`" />
            </form>
            <template #footer>
                <button class="btn-ghost" @click="form = null">{{ $t("Cancel") }}</button>
                <button class="btn-brand" form="svc-form" :disabled="crud.saving.value" :aria-busy="!!(crud.saving.value)">{{ crud.saving.value ? $t('Saving…') : $t('Save service') }}</button>
            </template>
        </Drawer>
    </div>
</template>
