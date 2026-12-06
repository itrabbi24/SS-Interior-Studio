<script setup>
import { fmtDateTime, t } from '@/lib/i18n';
import { ref, onMounted, watch } from 'vue';
import { toast } from 'vue-sonner';
import { Search, Check, Trash2, RotateCcw, Bug, ChevronLeft, ChevronRight } from 'lucide-vue-next';
import api from '@/lib/api';
import { confirmDelete } from '@/lib/confirm';
import PageHeader from '@/components/admin/PageHeader.vue';
import Drawer from '@/components/admin/Drawer.vue';

// Server errors captured by App\Support\ErrorReporter. Visitors see a reference code they can quote.
const list = ref(null);
const search = ref('');
const onlyOpen = ref(true);
const page = ref(1);
const detail = ref(null);

async function load() {
    list.value = (await api.get('/admin/error-logs', { params: { search: search.value || undefined, status: onlyOpen.value ? 'open' : undefined, page: page.value } })).data;
}
let timer;
watch(search, () => { clearTimeout(timer); timer = setTimeout(() => { page.value = 1; load(); }, 300); });
watch([onlyOpen, page], load);
onMounted(load);

const open = async (e) => (detail.value = (await api.get(`/admin/error-logs/${e.id}`)).data);
async function toggle(e) {
    const r = (await api.post(`/admin/error-logs/${e.id}/toggle`)).data;
    toast.success(t(r.resolved ? 'Marked as resolved' : 'Re-opened'));
    if (detail.value?.id === e.id) detail.value.resolved = r.resolved;
    load();
}
async function remove(e) {
    if (!(await confirmDelete(t('error {ref}', { ref: e.ref })))) return;
    await api.delete(`/admin/error-logs/${e.id}`);
    detail.value = null;
    toast.success(t('Deleted'));
    load();
}
async function clearResolved() {
    if (!(await confirmDelete(t('all resolved errors')))) return;
    const r = (await api.delete('/admin/error-logs/resolved')).data;
    toast.success(t('{n} removed', { n: r.deleted }));
    load();
}
const when = (d) => fmtDateTime(d);
</script>

<template>
    <div>
        <PageHeader :title="$t('Error log')" :subtitle="$t('Server errors with a reference code. Visitors see the same code on the error page — search it here.')">
            <button class="btn-ghost" @click="clearResolved"><Trash2 class="size-4" /> {{ $t("Clear resolved") }}</button>
        </PageHeader>

        <div class="mb-5 flex flex-wrap items-center gap-3">
            <div class="relative min-w-64 flex-1">
                <Search class="absolute top-1/2 left-3 size-4 -translate-y-1/2 text-muted" />
                <input v-model="search" class="input pl-9" :placeholder="$t('Search reference (e.g. 7KQ2ZP1M), message or URL')" />
            </div>
            <label class="flex items-center gap-2 text-sm"><input v-model="onlyOpen" type="checkbox" class="size-4 accent-current" /> {{ $t("Unresolved only") }}</label>
            <span v-if="list" class="rounded-full bg-red-500/10 px-3 py-1 text-xs font-semibold text-red-500">{{ list.open }} {{ $t("open") }}</span>
        </div>

        <div class="card overflow-hidden">
            <div v-if="list && !list.data.length" class="grid place-items-center gap-2 py-16 text-center text-muted">
                <Bug class="size-8" /><p>{{ $t("No errors here. 🎉") }}</p>
            </div>
            <button v-for="e in list?.data || []" :key="e.id" @click="open(e)"
                    class="flex w-full items-start gap-4 border-b border-line px-5 py-4 text-left transition last:border-0 hover:bg-surface-2/60">
                <span :class="['mt-0.5 rounded-md px-2 py-0.5 text-xs font-bold', e.resolved ? 'bg-surface-2 text-muted' : 'bg-red-500/10 text-red-500']">{{ e.status }}</span>
                <div class="min-w-0 flex-1">
                    <p class="truncate text-sm font-semibold">{{ e.message || e.type }}</p>
                    <p class="mt-0.5 truncate text-xs text-muted">{{ e.method }} {{ e.url }}</p>
                </div>
                <div class="shrink-0 text-right">
                    <p class="font-mono text-xs font-semibold">{{ e.ref }}</p>
                    <p class="text-xs text-muted">{{ when(e.created_at) }}</p>
                </div>
            </button>
        </div>

        <div v-if="list?.last_page > 1" class="mt-4 flex items-center justify-end gap-2 text-sm">
            <button class="btn-ghost py-1.5" :disabled="page <= 1" @click="page--"><ChevronLeft class="size-4" /></button>
            <span>{{ list.current_page }} / {{ list.last_page }}</span>
            <button class="btn-ghost py-1.5" :disabled="page >= list.last_page" @click="page++"><ChevronRight class="size-4" /></button>
        </div>

        <Drawer :open="!!detail" :title="detail ? `Error ${detail.ref}` : ''" @close="detail = null">
            <div v-if="detail" class="space-y-4 text-sm">
                <div class="rounded-xl bg-red-500/10 p-4 font-mono text-red-600 dark:text-red-400 break-words">{{ detail.message }}</div>
                <dl class="grid grid-cols-[100px_1fr] gap-x-3 gap-y-2">
                    <dt class="text-muted">{{ $t("Type") }}</dt><dd class="font-mono text-xs break-all">{{ detail.type }}</dd>
                    <dt class="text-muted">{{ $t("Location") }}</dt><dd class="font-mono text-xs break-all">{{ detail.file }}:{{ detail.line }}</dd>
                    <dt class="text-muted">{{ $t("Request") }}</dt><dd class="break-all">{{ detail.method }} {{ detail.url }}</dd>
                    <dt class="text-muted">{{ $t("When") }}</dt><dd>{{ when(detail.created_at) }}</dd>
                    <dt class="text-muted">{{ $t("IP") }}</dt><dd>{{ detail.ip }}</dd>
                    <dt class="text-muted">{{ $t("Browser") }}</dt><dd class="text-xs text-muted">{{ detail.user_agent }}</dd>
                </dl>
                <div><p class="field-label">{{ $t("Stack trace") }}</p><pre class="max-h-96 overflow-auto rounded-xl bg-surface-2 p-3 text-[11px] leading-relaxed">{{ detail.trace }}</pre></div>
                <p class="text-xs text-muted">{{ $t("Also written to") }} <code>storage/logs/errors-YYYY-MM-DD.log</code> {{ $t("on the server.") }}</p>
            </div>
            <template #footer>
                <button v-if="detail" class="btn-ghost text-red-500" @click="remove(detail)"><Trash2 class="size-4" /> {{ $t("Delete") }}</button>
                <button v-if="detail" class="btn-brand" @click="toggle(detail)">
                    <template v-if="detail.resolved"><RotateCcw class="size-4" /> {{ $t("Re-open") }}</template><template v-else><Check class="size-4" /> {{ $t("Mark resolved") }}</template>
                </button>
            </template>
        </Drawer>
    </div>
</template>
