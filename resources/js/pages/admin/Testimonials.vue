<script setup>
import TransFields from '@/components/admin/TransFields.vue';
import { ref, onMounted } from 'vue';
import draggable from 'vuedraggable';
import { Plus, Pencil, Trash2, GripVertical, Star } from 'lucide-vue-next';
import { useCrud } from '@/lib/crud';
import PageHeader from '@/components/admin/PageHeader.vue';
import Drawer from '@/components/admin/Drawer.vue';
import ImageField from '@/components/admin/ImageField.vue';
import Toggle from '@/components/admin/Toggle.vue';

const crud = useCrud('testimonials', { label: 'testimonial' });
const form = ref(null);
onMounted(() => crud.load());
const edit = (t) => (form.value = t ? { ...t } : { name: '', role: '', quote: '', avatar: null, rating: 5, is_active: true });
async function submit() {
    await crud.save(form.value);
    form.value = null;
    crud.load();
}
</script>

<template>
    <div>
        <PageHeader :title="$t('Testimonials')" :subtitle="$t('Real feedback from your clients. The home page section appears once you add at least one.')">
            <button class="btn-brand" @click="edit()"><Plus class="size-4" /> {{ $t("Add testimonial") }}</button>
        </PageHeader>
        <draggable v-model="crud.items.value" item-key="id" handle=".handle" class="grid gap-4 md:grid-cols-2" @end="crud.reorder()">
            <template #item="{ element: t }">
                <div class="card p-5">
                    <div class="flex items-center gap-3">
                        <button class="handle cursor-grab text-muted" :aria-label="$t('Drag')"><GripVertical class="size-4" /></button>
                        <img v-if="t.avatar_url" :src="t.avatar_url" alt="" class="size-10 rounded-full object-cover" />
                        <div class="flex-1"><p class="font-semibold">{{ t.name }}</p><p class="text-xs text-muted">{{ t.role }}</p></div>
                        <div class="flex text-gold"><Star v-for="n in t.rating" :key="n" class="size-3.5 fill-current" /></div>
                    </div>
                    <p class="mt-3 line-clamp-3 text-sm text-muted">“{{ t.quote }}”</p>
                    <div class="mt-3 flex justify-end gap-1">
                        <button @click="crud.toggle(t, 'is_active')" :class="['mr-auto rounded-full px-2.5 py-1 text-[11px]', t.is_active ? 'bg-emerald-500/15 text-emerald-600' : 'bg-surface-2 text-muted']">{{ t.is_active ? $t('Visible') : $t('Hidden') }}</button>
                        <button class="grid size-8 place-items-center rounded-lg hover:bg-surface-2" @click="edit(t)" :aria-label="$t('Edit')"><Pencil class="size-4" /></button>
                        <button class="grid size-8 place-items-center rounded-lg text-red-500 hover:bg-red-500/10" @click="crud.remove(t, t.name)" :aria-label="$t('Delete')"><Trash2 class="size-4" /></button>
                    </div>
                </div>
            </template>
        </draggable>
        <p v-if="!crud.loading.value && !crud.items.value.length" class="card p-10 text-center text-muted">{{ $t("No testimonials yet. Ask a happy client for a few words!") }}</p>

        <Drawer :open="!!form" :title="form?.id ? $t('Edit testimonial') : $t('New testimonial')" @close="form = null">
            <form v-if="form" id="t-form" class="space-y-4" @submit.prevent="submit">
                <div><label class="field-label">{{ $t("Client name *") }}</label><input v-model="form.name" class="input" required /></div>
                <div><label class="field-label">{{ $t("Role / project") }}</label><input v-model="form.role" class="input" :placeholder="$t('e.g. Homeowner, Bashundhara')" /></div>
                <div><label class="field-label">{{ $t("Quote *") }}</label><textarea v-model="form.quote" class="input" rows="5" required></textarea></div>
                <div>
                    <label class="field-label">{{ $t("Rating") }}</label>
                    <div class="flex gap-1"><button v-for="n in 5" :key="n" type="button" @click="form.rating = n" :aria-label="`${n} stars`"><Star :class="['size-7', n <= form.rating ? 'fill-gold text-gold' : 'text-line']" /></button></div>
                </div>
                <ImageField :key="form.id" v-model="form.avatar" :url="form.avatar_url" :label="$t('Photo (optional)')" folder="testimonials" aspect="aspect-square max-w-40" />
                <TransFields :form="form" :fields="[{ key: 'name', label: 'Client name' }, { key: 'role', label: 'Role / project' }, { key: 'quote', label: 'Quote', type: 'textarea' }]" />
                <Toggle v-model="form.is_active" :label="$t('Show on website')" />
            </form>
            <template #footer>
                <button class="btn-ghost" @click="form = null">{{ $t("Cancel") }}</button>
                <button class="btn-brand" form="t-form" :disabled="crud.saving.value" :aria-busy="!!(crud.saving.value)">{{ $t("Save") }}</button>
            </template>
        </Drawer>
    </div>
</template>
