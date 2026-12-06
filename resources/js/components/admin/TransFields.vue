<script setup>
// "বাংলা" section for admin edit forms: Bangla versions of a record's text, saved in its `translations.bn`.
// Blank fields fall back to the English text on the Bangla website. Hidden while Bangla is disabled in Settings.
import { computed, ref, defineAsyncComponent } from 'vue';
import { Languages, ChevronDown } from 'lucide-vue-next';
import { useSite } from '@/stores/site';
import ListInput from './ListInput.vue';

const RichEditor = defineAsyncComponent(() => import('./RichEditor.vue'));
const props = defineProps({
    form: { type: Object, required: true },   // the record being edited (English values = placeholders)
    fields: { type: Array, required: true },  // [{ key, label, type: 'text' | 'textarea' | 'rich' | 'list' }]
});
const site = useSite();
const enabled = computed(() => !!site.settings.general?.enable_bangla);
const open = ref(false);

// Make sure form.translations.bn exists (DB may hold null or [] for older rows).
const bn = computed(() => {
    if (!props.form.translations || Array.isArray(props.form.translations)) props.form.translations = {};
    if (!props.form.translations.bn || Array.isArray(props.form.translations.bn)) props.form.translations.bn = {};
    return props.form.translations.bn;
});
const filledCount = computed(() => props.fields.filter((f) => { const v = bn.value[f.key]; return Array.isArray(v) ? v.length : v && String(v).trim(); }).length);
const listModel = (key) => computed({ get: () => bn.value[key] || [], set: (v) => (bn.value[key] = v) });
const lists = Object.fromEntries(props.fields.filter((f) => f.type === 'list').map((f) => [f.key, listModel(f.key)]));
</script>

<template>
    <div v-if="enabled" class="rounded-2xl border border-brand/30 bg-brand/[0.03]">
        <button type="button" class="flex w-full items-center gap-3 px-4 py-3 text-left" @click="open = !open">
            <Languages class="size-5 text-brand" />
            <span class="flex-1"><span class="block text-sm font-semibold">বাংলা (Bangla)</span>
                <span class="block text-xs text-muted">{{ $t('{n} of {total} filled · empty fields show the English text', { n: $n(filledCount), total: $n(fields.length) }) }}</span></span>
            <ChevronDown :class="['size-4 transition', open && 'rotate-180']" />
        </button>
        <div v-if="open" class="space-y-4 border-t border-brand/20 p-4">
            <div v-for="f in fields" :key="f.key">
                <ListInput v-if="f.type === 'list'" v-model="lists[f.key].value" :label="`${$t(f.label)} (বাংলা)`" />
                <RichEditor v-else-if="f.type === 'rich'" v-model="bn[f.key]" :label="`${$t(f.label)} (বাংলা)`" />
                <template v-else>
                    <label class="field-label">{{ $t(f.label) }} (বাংলা)</label>
                    <textarea v-if="f.type === 'textarea'" v-model="bn[f.key]" class="input" rows="3" :placeholder="form[f.key] || ''"></textarea>
                    <input v-else v-model="bn[f.key]" class="input" :placeholder="form[f.key] || ''" />
                </template>
            </div>
        </div>
    </div>
</template>
