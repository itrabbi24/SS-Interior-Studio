<script setup>
import { ref } from 'vue';
import { X, Plus } from 'lucide-vue-next';

// Editable list of short strings (features, qualifications, tags).
const model = defineModel({ type: Array, default: () => [] });
defineProps({ label: String, placeholder: { type: String, default: 'Type and press Enter' } });
const draft = ref('');
function add() {
    const v = draft.value.trim();
    if (!v) return;
    model.value = [...(model.value || []), v];
    draft.value = '';
}
const remove = (i) => (model.value = model.value.filter((_, k) => k !== i));
</script>

<template>
    <div>
        <label v-if="label" class="field-label">{{ label }}</label>
        <div class="flex gap-2">
            <input v-model="draft" class="input" :placeholder="$t(placeholder)" @keydown.enter.prevent="add" />
            <button type="button" class="btn-ghost shrink-0 px-4" @click="add" :aria-label="$t('Add')"><Plus class="size-4" /></button>
        </div>
        <div v-if="model?.length" class="mt-2 flex flex-wrap gap-2">
            <span v-for="(v, i) in model" :key="i" class="inline-flex items-center gap-1.5 rounded-full bg-surface-2 py-1 pr-1.5 pl-3 text-xs">
                {{ v }} <button type="button" @click="remove(i)" class="grid size-5 place-items-center rounded-full hover:bg-line" :aria-label="`Remove ${v}`"><X class="size-3" /></button>
            </span>
        </div>
    </div>
</template>
