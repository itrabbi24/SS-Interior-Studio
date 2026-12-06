<script setup>
import { ref, onMounted } from 'vue';
import { useRoute } from 'vue-router';
import draggable from 'vuedraggable';
import { Plus, Trash2, GripVertical, Check, Pencil, X } from 'lucide-vue-next';
import { useCrud } from '@/lib/crud';
import PageHeader from '@/components/admin/PageHeader.vue';
import { useSite } from '@/stores/site';
const site = useSite();

// Shared screen for portfolio categories and blog categories (configured via route meta).
const route = useRoute();
const { resource, title, count } = route.meta;
const crud = useCrud(resource, { label: 'category' });
const name = ref('');
const editing = ref(null);
onMounted(() => crud.load());

async function add() {
    if (!name.value.trim()) return;
    await crud.save({ name: name.value.trim() });
    name.value = '';
    crud.load();
}
async function rename(c) {
    await crud.save({ id: c.id, name: editing.value.name, slug: editing.value.slug, translations: { ...(c.translations || {}), bn: { ...(c.translations?.bn || {}), name: editing.value.name_bn } } });
    editing.value = null;
    crud.load();
}
</script>

<template>
    <div class="max-w-3xl">
        <PageHeader :title="$t(title)" :subtitle="resource === 'project-categories' ? $t('Used as filters on the portfolio page. Drag to reorder.') : $t('Group your journal articles.')" />
        <form @submit.prevent="add" class="card mb-5 flex gap-2 p-3">
            <input v-model="name" class="input" :placeholder="$t('New category name…')" />
            <button class="btn-brand shrink-0"><Plus class="size-4" /> {{ $t("Add") }}</button>
        </form>
        <draggable v-model="crud.items.value" item-key="id" handle=".handle" class="space-y-2" :disabled="resource !== 'project-categories'" @end="crud.reorder()">
            <template #item="{ element: c }">
                <div class="card flex items-center gap-3 p-3">
                    <button v-if="resource === 'project-categories'" class="handle grid size-8 cursor-grab place-items-center text-muted" :aria-label="$t('Drag')"><GripVertical class="size-4" /></button>
                    <template v-if="editing?.id === c.id">
                        <input v-model="editing.name" class="input" @keydown.enter.prevent="rename(c)" />
                        <input v-if="site.settings.general?.enable_bangla" v-model="editing.name_bn" class="input" placeholder="বাংলা নাম" />
                        <input v-model="editing.slug" class="input max-w-48" :placeholder="$t('slug')" />
                        <button class="grid size-9 shrink-0 place-items-center rounded-lg bg-brand text-brand-ink" @click="rename(c)" :aria-label="$t('Save')"><Check class="size-4" /></button>
                        <button class="grid size-9 shrink-0 place-items-center rounded-lg hover:bg-surface-2" @click="editing = null" :aria-label="$t('Cancel')"><X class="size-4" /></button>
                    </template>
                    <template v-else>
                        <div class="flex-1"><p class="font-semibold">{{ c.name }}</p><p class="text-xs text-muted">/{{ c.slug }} · {{ c[count] }} {{ $t("item(s)") }}</p></div>
                        <button class="grid size-9 place-items-center rounded-lg hover:bg-surface-2" @click="editing = { ...c, name_bn: c.translations?.bn?.name || '' }" :aria-label="$t('Rename')"><Pencil class="size-4" /></button>
                        <button class="grid size-9 place-items-center rounded-lg text-red-500 hover:bg-red-500/10" @click="crud.remove(c, c.name)" :aria-label="$t('Delete')"><Trash2 class="size-4" /></button>
                    </template>
                </div>
            </template>
        </draggable>
    </div>
</template>
