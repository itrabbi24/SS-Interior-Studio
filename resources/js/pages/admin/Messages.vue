<script setup>
import { fmtDateTime, t } from '@/lib/i18n';
import { ref, onMounted, watch } from 'vue';
import { useRoute } from 'vue-router';
import { toast } from 'vue-sonner';
import { Search, Trash2, Mail, Phone, MailOpen, Inbox, Download } from 'lucide-vue-next';
import api from '@/lib/api';
import { confirmDelete } from '@/lib/confirm';
import PageHeader from '@/components/admin/PageHeader.vue';

// Download every enquiry as a CSV (opens in Excel / Google Sheets).
async function exportCsv() {
    const res = await api.get('/admin/messages/export', { responseType: 'blob', silent: true });
    const a = Object.assign(document.createElement('a'), { href: URL.createObjectURL(res.data), download: `enquiries-${new Date().toISOString().slice(0, 10)}.csv` });
    a.click();
    URL.revokeObjectURL(a.href);
    toast.success(t('Enquiries exported'));
}
import Drawer from '@/components/admin/Drawer.vue';

const route = useRoute();
const items = ref([]);
const meta = ref(null);
const q = ref('');
const status = ref('');
const page = ref(1);
const current = ref(null);

async function load() {
    const { data } = await api.get('/admin/messages', { params: { q: q.value || undefined, status: status.value || undefined, page: page.value } });
    items.value = data.data;
    meta.value = data;
}
async function open(m) {
    current.value = (await api.get(`/admin/messages/${m.id ?? m}`)).data;
    const row = items.value.find((i) => i.id === current.value.id);
    if (row) row.read_at = current.value.read_at;
}
async function toggleRead(m) {
    const { data } = await api.post(`/admin/messages/${m.id}/toggle-read`);
    Object.assign(items.value.find((i) => i.id === m.id) || {}, data);
    if (current.value?.id === m.id) current.value = data;
    toast.success(t(data.read_at ? 'Marked as read' : 'Marked as unread'));
}
async function remove(m) {
    if (!(await confirmDelete(t('message from {name}', { name: m.name })))) return;
    await api.delete(`/admin/messages/${m.id}`);
    items.value = items.value.filter((i) => i.id !== m.id);
    current.value = null;
    toast.success(t('Message deleted'));
}
let timer;
watch(q, () => { clearTimeout(timer); timer = setTimeout(() => { page.value = 1; load(); }, 300); });
watch([status, page], load);
onMounted(async () => { await load(); if (route.query.open) open(route.query.open); });
const fmt = (d) => fmtDateTime(d, { day: 'numeric', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit' });
</script>

<template>
    <div>
        <PageHeader :title="$t('Messages')" :subtitle="$t('Enquiries sent from the website contact form.')">
            <button class="btn-ghost" @click="exportCsv"><Download class="size-4" /> {{ $t("Export (Excel / CSV)") }}</button>
        </PageHeader>
        <div class="mb-5 flex flex-col gap-3 sm:flex-row">
            <label class="relative flex-1"><Search class="absolute top-1/2 left-3.5 size-4 -translate-y-1/2 text-muted" /><input v-model="q" class="input pl-10" :placeholder="$t('Search name, phone, email, message…')" /></label>
            <select v-model="status" class="input sm:w-44"><option value="">{{ $t("All messages") }}</option><option value="unread">{{ $t("Unread only") }}</option></select>
        </div>
        <div class="card divide-y divide-line">
            <button v-for="m in items" :key="m.id" @click="open(m)" class="flex w-full items-start gap-3 p-4 text-left transition hover:bg-surface-2">
                <span :class="['mt-2 size-2 shrink-0 rounded-full', m.read_at ? 'bg-transparent' : 'bg-brand']"></span>
                <div class="min-w-0 flex-1">
                    <p class="flex flex-wrap justify-between gap-x-3 text-sm"><span :class="m.read_at ? '' : 'font-bold'">{{ m.name }}</span><span class="text-xs text-muted">{{ fmt(m.created_at) }}</span></p>
                    <p class="text-xs text-muted">{{ [m.phone, m.email, m.service].filter(Boolean).join(' · ') }}</p>
                    <p class="mt-1 truncate text-sm text-muted">{{ m.message }}</p>
                </div>
            </button>
            <div v-if="!items.length" class="p-12 text-center text-muted"><Inbox class="mx-auto mb-2 size-8" />{{ $t("No messages.") }}</div>
        </div>
        <nav v-if="meta?.last_page > 1" class="mt-8 flex justify-center gap-2">
            <button v-for="n in meta.last_page" :key="n" @click="page = n" :class="['size-10 rounded-full text-sm', n === page ? 'bg-ink text-paper' : 'border border-line']">{{ n }}</button>
        </nav>

        <Drawer :open="!!current" :title="$t('Message')" @close="current = null">
            <div v-if="current" class="space-y-5">
                <div>
                    <p class="text-2xl font-display">{{ current.name }}</p>
                    <p class="text-sm text-muted">{{ fmt(current.created_at) }}<template v-if="current.service"> · {{ current.service }}</template></p>
                </div>
                <div class="flex flex-wrap gap-2">
                    <a v-if="current.phone" :href="`tel:${current.phone}`" class="btn-ghost"><Phone class="size-4" /> {{ current.phone }}</a>
                    <a v-if="current.email" :href="`mailto:${current.email}?subject=Re: your enquiry to SS Interior Studio`" class="btn-ghost"><Mail class="size-4" /> {{ current.email }}</a>
                </div>
                <p class="card p-5 leading-relaxed whitespace-pre-line">{{ current.message }}</p>
            </div>
            <template #footer>
                <button class="btn-ghost mr-auto text-red-500" @click="remove(current)"><Trash2 class="size-4" /> {{ $t("Delete") }}</button>
                <button class="btn-ghost" @click="toggleRead(current)"><MailOpen class="size-4" /> {{ $t("Mark") }} {{ current?.read_at ? 'unread' : 'read' }}</button>
            </template>
        </Drawer>
    </div>
</template>
