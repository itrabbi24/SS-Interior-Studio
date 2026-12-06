<script setup>
import TransFields from '@/components/admin/TransFields.vue';
import { ref, onMounted } from 'vue';
import draggable from 'vuedraggable';
import { Plus, Pencil, Trash2, GripVertical } from 'lucide-vue-next';
import { useCrud } from '@/lib/crud';
import PageHeader from '@/components/admin/PageHeader.vue';
import Drawer from '@/components/admin/Drawer.vue';
import ImageField from '@/components/admin/ImageField.vue';
import Toggle from '@/components/admin/Toggle.vue';

const crud = useCrud('slides', { label: 'slide' });
const form = ref(null);
onMounted(() => crud.load());
const edit = (s) => (form.value = s ? { ...s } : { title: '', eyebrow: '', subtitle: '', image: null, button_text: 'View our work', button_link: '/portfolio', is_active: true });
async function submit() {
    await crud.save(form.value);
    form.value = null;
    crud.load();
}
</script>

<template>
    <div>
        <PageHeader :title="$t('Hero Slider')" :subtitle="$t('Full-screen slides at the top of the home page. Drag to reorder.')">
            <button class="btn-brand" @click="edit()"><Plus class="size-4" /> {{ $t("Add slide") }}</button>
        </PageHeader>
        <draggable v-model="crud.items.value" item-key="id" handle=".handle" class="grid gap-4 md:grid-cols-2 xl:grid-cols-3" @end="crud.reorder()">
            <template #item="{ element: s }">
                <div class="card overflow-hidden">
                    <div class="relative aspect-video bg-surface-2">
                        <img v-if="s.image_url" :src="s.image_url" alt="" class="size-full object-cover" />
                        <button class="handle absolute top-2 left-2 grid size-9 cursor-grab place-items-center rounded-lg bg-black/50 text-white" :aria-label="$t('Drag to reorder')"><GripVertical class="size-4" /></button>
                        <span v-if="!s.is_active" class="absolute top-2 right-2 rounded-full bg-black/60 px-2 py-0.5 text-xs text-white">{{ $t("Hidden") }}</span>
                    </div>
                    <div class="flex items-start justify-between gap-3 p-4">
                        <div class="min-w-0"><p class="text-xs text-muted">{{ s.eyebrow }}</p><p class="truncate font-semibold">{{ s.title }}</p></div>
                        <div class="flex shrink-0 gap-1">
                            <button class="grid size-9 place-items-center rounded-lg hover:bg-surface-2" @click="edit(s)" :aria-label="$t('Edit')"><Pencil class="size-4" /></button>
                            <button class="grid size-9 place-items-center rounded-lg text-red-500 hover:bg-red-500/10" @click="crud.remove(s, s.title)" :aria-label="$t('Delete')"><Trash2 class="size-4" /></button>
                        </div>
                    </div>
                </div>
            </template>
        </draggable>
        <p v-if="!crud.loading.value && !crud.items.value.length" class="card p-10 text-center text-muted">{{ $t("No slides yet.") }}</p>

        <Drawer :open="!!form" :title="form?.id ? $t('Edit slide') : $t('New slide')" @close="form = null">
            <form v-if="form" id="slide-form" class="space-y-4" @submit.prevent="submit">
                <ImageField v-model="form.image" :url="form.image_url" :label="$t('Background image')" folder="slides" :hint="$t('Landscape, at least 1920px wide works best.')" />
                <div><label class="field-label">{{ $t("Small heading") }}</label><input v-model="form.eyebrow" class="input" /></div>
                <div><label class="field-label">{{ $t("Title *") }}</label><input v-model="form.title" class="input" required /></div>
                <div><label class="field-label">{{ $t("Subtitle") }}</label><textarea v-model="form.subtitle" class="input" rows="3"></textarea></div>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div><label class="field-label">{{ $t("Button text") }}</label><input v-model="form.button_text" class="input" /></div>
                    <div><label class="field-label">{{ $t("Button link") }}</label><input v-model="form.button_link" class="input" :placeholder="$t('/portfolio')" /></div>
                </div>
                <TransFields :form="form" :fields="[{ key: 'eyebrow', label: 'Small heading' }, { key: 'title', label: 'Title' }, { key: 'subtitle', label: 'Subtitle', type: 'textarea' }, { key: 'button_text', label: 'Button text' }]" />
                <Toggle v-model="form.is_active" :label="$t('Show on website')" />
            </form>
            <template #footer>
                <button class="btn-ghost" @click="form = null">{{ $t("Cancel") }}</button>
                <button class="btn-brand" form="slide-form" :disabled="crud.saving.value" :aria-busy="!!(crud.saving.value)">{{ crud.saving.value ? $t('Saving…') : $t('Save slide') }}</button>
            </template>
        </Drawer>
    </div>
</template>
