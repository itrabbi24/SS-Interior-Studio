<script setup>
import { t } from '@/lib/i18n';
import { ref } from 'vue';
import { ImagePlus, Trash2, Loader2 } from 'lucide-vue-next';
import { toast } from 'vue-sonner';
import api from '@/lib/api';

// v-model holds the stored path; `url` prop shows the current image when only the URL is known.
const model = defineModel({ type: String, default: null });
const props = defineProps({ url: String, label: String, folder: { type: String, default: 'uploads' }, aspect: { type: String, default: 'aspect-video' }, hint: String });
const preview = ref(props.url || null);
const busy = ref(false);
const drag = ref(false);
const input = ref(null);

async function upload(file) {
    if (!file) return;
    if (!file.type.startsWith('image/')) return toast.error(t('Please choose an image file.'));
    busy.value = true;
    try {
        const fd = new FormData();
        fd.append('file', file);
        fd.append('folder', props.folder);
        const { data } = await api.post('/admin/upload', fd);
        model.value = data.path;
        preview.value = data.url;
        toast.success(t('Image uploaded'));
    } finally { busy.value = false; }
}
const pick = (e) => upload(e.target.files[0]);
const drop = (e) => { drag.value = false; upload(e.dataTransfer.files[0]); };
const clear = () => { model.value = null; preview.value = null; };
</script>

<template>
    <div>
        <label v-if="label" class="field-label">{{ label }}</label>
        <div :class="['group relative overflow-hidden rounded-xl border-2 border-dashed transition', aspect, drag ? 'border-brand bg-brand/5' : 'border-line bg-surface-2/50']"
             @dragover.prevent="drag = true" @dragleave="drag = false" @drop.prevent="drop">
            <img v-if="preview || model" :src="preview || (model?.startsWith('/') ? model : `/storage/${model}`)" alt="" class="size-full object-contain" />
            <button v-else type="button" @click="input.click()" class="absolute inset-0 flex flex-col items-center justify-center gap-2 text-sm text-muted hover:text-ink">
                <ImagePlus class="size-7" /> <span>{{ $t("Click or drop an image") }}</span>
            </button>
            <div v-if="(preview || model) && !busy" class="absolute inset-0 flex items-center justify-center gap-2 bg-black/50 opacity-0 transition group-hover:opacity-100">
                <button type="button" @click="input.click()" class="btn bg-white px-4 py-2 text-black">{{ $t("Replace") }}</button>
                <button type="button" @click="clear" class="grid size-10 place-items-center rounded-full bg-red-500 text-white" :aria-label="$t('Remove image')"><Trash2 class="size-4" /></button>
            </div>
            <div v-if="busy" class="absolute inset-0 grid place-items-center bg-paper/70"><Loader2 class="size-7 animate-spin text-brand" /></div>
        </div>
        <p v-if="hint" class="mt-1 text-xs text-muted">{{ hint }}</p>
        <input ref="input" type="file" accept="image/*" class="hidden" @change="pick" />
    </div>
</template>
