<script setup>
import { t } from '@/lib/i18n';
import { ref, computed, watch, nextTick, onMounted, onUnmounted } from 'vue';
import { useRouter } from 'vue-router';
import { Search, CornerDownLeft, FolderKanban, Newspaper, Users, Briefcase, Inbox, Plus, Settings, Zap } from 'lucide-vue-next';
import api from '@/lib/api';

// Ctrl+K / Cmd+K: search projects, articles, team, services and enquiries, or jump to a quick action.
const router = useRouter();
const open = ref(false);
const q = ref('');
const results = ref([]);
const index = ref(0);
const input = ref(null);

const ICON = { Project: FolderKanban, Article: Newspaper, Team: Users, Service: Briefcase, Message: Inbox, Action: Zap };
const ACTIONS = [
    { type: 'Action', title: t('New project'), to: '/admin/projects/new', icon: Plus },
    { type: 'Action', title: t('New article'), to: '/admin/posts/new', icon: Plus },
    { type: 'Action', title: t('Add team member'), to: '/admin/team', icon: Users },
    { type: 'Action', title: t('Site settings'), to: '/admin/settings', icon: Settings },
    { type: 'Action', title: t('Read messages'), to: '/admin/messages', icon: Inbox },
];
const list = computed(() => (q.value.trim().length < 2 ? ACTIONS : results.value));

let timer;
watch(q, (v) => {
    index.value = 0;
    clearTimeout(timer);
    if (v.trim().length < 2) return (results.value = []);
    timer = setTimeout(async () => { results.value = (await api.get('/admin/search', { params: { q: v }, silent: true })).data.results; }, 200);
});
watch(open, async (v) => { if (v) { q.value = ''; await nextTick(); input.value?.focus(); } });

function go(item) {
    if (!item) return;
    open.value = false;
    router.push(item.to);
}
function key(e) {
    if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') { e.preventDefault(); open.value = !open.value; return; }
    if (!open.value) return;
    if (e.key === 'Escape') open.value = false;
    else if (e.key === 'ArrowDown') { e.preventDefault(); index.value = (index.value + 1) % Math.max(1, list.value.length); }
    else if (e.key === 'ArrowUp') { e.preventDefault(); index.value = (index.value - 1 + list.value.length) % Math.max(1, list.value.length); }
    else if (e.key === 'Enter') go(list.value[index.value]);
}
onMounted(() => addEventListener('keydown', key));
onUnmounted(() => removeEventListener('keydown', key));
defineExpose({ show: () => (open.value = true) });
</script>

<template>
    <Teleport to="body">
        <Transition enter-from-class="opacity-0" leave-to-class="opacity-0">
            <div v-if="open" class="fixed inset-0 z-[70] grid place-items-start bg-black/50 px-4 pt-[12vh] backdrop-blur-sm transition duration-200" @click.self="open = false">
                <div class="mx-auto w-full max-w-xl overflow-hidden rounded-2xl border border-line bg-surface shadow-2xl">
                    <div class="flex items-center gap-3 border-b border-line px-4">
                        <Search class="size-5 text-muted" />
                        <input ref="input" v-model="q" class="h-14 flex-1 bg-transparent text-base outline-none" :placeholder="$t('Search projects, articles, team, messages…')" />
                        <kbd class="rounded-md border border-line px-1.5 text-[11px] text-muted">{{ $t("Esc") }}</kbd>
                    </div>
                    <p v-if="q.trim().length < 2" class="px-4 pt-3 text-[11px] font-semibold tracking-wider text-muted uppercase">{{ $t("Quick actions") }}</p>
                    <ul class="max-h-[50vh] overflow-y-auto p-2">
                        <li v-for="(r, k) in list" :key="k">
                            <button @click="go(r)" @mouseenter="index = k"
                                    :class="['flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-left text-sm transition', k === index ? 'bg-brand text-brand-ink' : 'hover:bg-surface-2']">
                                <component :is="r.icon || ICON[r.type]" class="size-4 shrink-0 opacity-80" />
                                <span class="flex-1 truncate font-medium">{{ r.title }} <span v-if="r.hint" class="font-normal opacity-60">· {{ r.hint }}</span></span>
                                <span class="text-[11px] opacity-60">{{ r.type }}</span>
                                <CornerDownLeft v-if="k === index" class="size-3.5" />
                            </button>
                        </li>
                        <li v-if="q.trim().length >= 2 && !list.length" class="px-3 py-8 text-center text-sm text-muted">{{ $t("Nothing found for “") }}{{ q }}”.</li>
                    </ul>
                </div>
            </div>
        </Transition>
    </Teleport>
</template>
