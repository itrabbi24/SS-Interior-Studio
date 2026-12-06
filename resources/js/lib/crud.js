import { t } from '@/lib/i18n';
import { ref } from 'vue';
import { toast } from 'vue-sonner';
import api from '@/lib/api';
import { confirmDelete } from '@/lib/confirm';

// Shared list/save/delete/reorder logic for admin resource screens.
export function useCrud(resource, { label = 'item' } = {}) {
    const items = ref([]);
    const meta = ref(null);
    const loading = ref(false);
    const saving = ref(false);

    async function load(params = {}) {
        loading.value = true;
        try {
            const { data } = await api.get(`/admin/${resource}`, { params });
            if (Array.isArray(data)) { items.value = data; meta.value = null; }
            else { items.value = data.data; meta.value = data; }
        } finally { loading.value = false; }
    }

    async function save(form) {
        saving.value = true;
        try {
            const { data } = form.id
                ? await api.put(`/admin/${resource}/${form.id}`, form)
                : await api.post(`/admin/${resource}`, form);
            toast.success(t(form.id ? '{label} updated' : '{label} created', { label: t(cap(label)) }));
            return data;
        } finally { saving.value = false; }
    }

    async function remove(item, name) {
        if (!(await confirmDelete(name ? `“${name}”` : t('this {label}', { label: t(label) })))) return false;
        await api.delete(`/admin/${resource}/${item.id}`);
        items.value = items.value.filter((i) => i.id !== item.id);
        toast.success(t('{label} deleted', { label: t(cap(label)) }));
        return true;
    }

    async function toggle(item, field) {
        const prev = item[field];
        item[field] = !prev;
        try {
            await api.put(`/admin/${resource}/${item.id}`, { ...strip(item), [field]: item[field] });
            toast.success(t('Saved'));
        } catch { item[field] = prev; }
    }

    async function reorder(list = items.value) {
        await api.post(`/admin/${resource}/reorder`, { ids: list.map((i) => i.id) });
        toast.success(t('Order saved'));
    }

    return { items, meta, loading, saving, load, save, remove, toggle, reorder };
}

const cap = (s) => s.charAt(0).toUpperCase() + s.slice(1);
// Drop computed/relationship keys before sending a row back to the API.
const strip = (o) => Object.fromEntries(Object.entries(o).filter(([k, v]) => !k.endsWith('_url') && !k.endsWith('_count') && (v === null || typeof v !== 'object' || Array.isArray(v))));
