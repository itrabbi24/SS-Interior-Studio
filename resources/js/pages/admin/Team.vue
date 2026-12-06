<script setup>
import TransFields from '@/components/admin/TransFields.vue';
import { t } from '@/lib/i18n';
import { ref, computed, onMounted } from 'vue';
import draggable from 'vuedraggable';
import { toast } from 'vue-sonner';
import { Plus, Pencil, Trash2, GripVertical, Star, Palette, FolderPlus, ChevronUp, ChevronDown, LayoutGrid, Triangle, Table } from 'lucide-vue-next';
import api from '@/lib/api';
import { useCrud } from '@/lib/crud';
import { useSite } from '@/stores/site';
import { confirmDelete } from '@/lib/confirm';
import PageHeader from '@/components/admin/PageHeader.vue';
import Drawer from '@/components/admin/Drawer.vue';
import ImageField from '@/components/admin/ImageField.vue';
import Toggle from '@/components/admin/Toggle.vue';
import ListInput from '@/components/admin/ListInput.vue';
import TeamCard from '@/components/site/TeamCard.vue';

const members = useCrud('team-members', { label: 'member' });
const depts = useCrud('team-departments', { label: 'department' });
const site = useSite();
const form = ref(null);
const deptForm = ref(null);
const layout = ref('cards');
const template = ref('grouped');
const TEMPLATES = [
    { v: 'grouped', label: 'By department', hint: 'A section per department', icon: LayoutGrid },
    { v: 'pyramid', label: 'Pyramid', hint: 'Rows by level - leaders on top', icon: Triangle },
    { v: 'table', label: 'Flat table', hint: 'Simple list of everyone', icon: Table },
];

onMounted(async () => {
    await Promise.all([members.load(), depts.load()]);
    const ap = (await api.get('/admin/settings')).data.appearance;
    layout.value = ap.team_layout;
    template.value = ap.team_template || 'grouped';
});

// Members grouped per department, each list draggable; dropping into another group moves the member.
const groups = computed(() => [...depts.items.value.map((d) => ({ dept: d, list: members.items.value.filter((m) => m.team_department_id === d.id) })),
    { dept: { id: null, name: 'No department' }, list: members.items.value.filter((m) => !m.team_department_id) }].filter((g) => g.dept.id || g.list.length));

async function onDrop(group, evt) {
    if (evt.added) {
        const m = evt.added.element;
        m.team_department_id = group.dept.id;
        await api.put(`/admin/team-members/${m.id}`, { name: m.name, team_department_id: group.dept.id });
    }
    const ordered = groups.value.flatMap((g) => g.list);
    await members.reorder(ordered);
}
function setList(group, list) {
    const others = members.items.value.filter((m) => !list.includes(m) && m.team_department_id !== group.dept.id);
    members.items.value = [...others, ...list];
}

const edit = (m, deptId = null) => (form.value = m
    ? { ...m, qualifications: [...(m.qualifications || [])] }
    : { name: '', designation: '', bio: '', qualifications: [], photo: null, level: null, team_department_id: deptId ?? depts.items.value[0]?.id ?? null, is_active: true, is_featured: false });
async function submit() {
    const payload = { ...form.value };
    delete payload.department;
    await members.save(payload);
    form.value = null;
    members.load();
}
async function saveDept() {
    await depts.save(deptForm.value);
    deptForm.value = null;
    depts.load();
}
async function removeDept(d) {
    if (!(await confirmDelete(`“${d.name}”`, t('Members in it will be kept but moved to “No department”.')))) return;
    await api.delete(`/admin/team-departments/${d.id}`);
    toast.success(t('Department deleted'));
    await Promise.all([depts.load(), members.load()]);
}
async function saveLayout(v) {
    layout.value = v;
    await api.put('/admin/settings/appearance', { values: { team_layout: v } });
    site.settings.appearance.team_layout = v;
    toast.success(t('Team design updated on the website'));
}
async function saveTemplate(v) {
    template.value = v;
    await api.put('/admin/settings/appearance', { values: { team_template: v } });
    site.settings.appearance.team_template = v;
    toast.success(t('Team page arrangement updated'));
}
// Move a department up/down (department order = section order and default pyramid level).
async function moveDept(d, dir) {
    const list = [...depts.items.value];
    const i = list.indexOf(d), j = i + dir;
    if (j < 0 || j >= list.length) return;
    [list[i], list[j]] = [list[j], list[i]];
    depts.items.value = list;
    await depts.reorder(list);
}
const STYLE_NAMES = { spotlight: 'Spotlight', cards: 'Cards', overlay: 'Overlay', grid: 'Grid', circle: 'Circle', minimal: 'Minimal' };
const sample = { name: 'Tasmia Jaman', designation: 'Principal Architect', qualifications: ['B.Arch'], photo_url: null };
</script>

<template>
    <div>
        <PageHeader :title="$t('Team')" :subtitle="$t('Departments and members. Drag members to reorder or move between departments.')">
            <button class="btn-ghost" @click="deptForm = { name: '', is_active: true }"><FolderPlus class="size-4" /> {{ $t("Department") }}</button>
            <button class="btn-brand" @click="edit()"><Plus class="size-4" /> {{ $t("Add member") }}</button>
        </PageHeader>

        <!-- Page arrangement -->
        <section class="card mb-4 p-5">
            <div class="mb-4 flex items-center gap-2"><LayoutGrid class="size-4 text-brand" /><h2 class="text-lg">{{ $t("Team page arrangement") }}</h2></div>
            <div class="grid gap-3 sm:grid-cols-3">
                <button v-for="t in TEMPLATES" :key="t.v" type="button" @click="saveTemplate(t.v)"
                        :class="['flex items-center gap-3 rounded-xl border-2 p-4 text-left transition', template === t.v ? 'border-brand bg-brand/5' : 'border-line hover:border-muted']">
                    <component :is="t.icon" class="size-6 text-brand" />
                    <span><span class="block text-sm font-semibold">{{ $t(t.label) }}</span><span class="text-xs text-muted">{{ $t(t.hint) }}</span></span>
                </button>
            </div>
            <p v-if="template === 'pyramid'" class="mt-3 text-xs text-muted">{{ $t("Tip: set each member's") }} <b>{{ $t("Level") }}</b> {{ $t("(1 = top row). Members without a level use their department's position.") }}</p>
        </section>

        <!-- Design switcher -->
        <section class="card mb-8 p-5">
            <div class="mb-4 flex items-center gap-2"><Palette class="size-4 text-brand" /><h2 class="text-lg">{{ $t("Card style") }}</h2><span class="text-xs text-muted">{{ $t("— applies instantly to the website") }}</span></div>
            <div class="grid grid-cols-2 gap-3 lg:grid-cols-4">
                <button v-for="v in ['spotlight', 'cards', 'overlay', 'grid', 'circle', 'minimal']" :key="v" type="button" @click="saveLayout(v)"
                        :class="['overflow-hidden rounded-xl border-2 p-3 text-left transition', layout === v ? 'border-brand' : 'border-line hover:border-muted']">
                    <div class="pointer-events-none mx-auto h-40 origin-top scale-[.6] overflow-hidden" :class="v === 'minimal' ? 'w-[160%] -ml-[30%]' : 'w-40'"><TeamCard :member="sample" :layout="v" /></div>
                    <p class="-mt-10 text-sm font-semibold capitalize">{{ $t(STYLE_NAMES[v] || v) }}</p>
                </button>
            </div>
        </section>

        <div class="space-y-8">
            <section v-for="g in groups" :key="g.dept.id ?? 'none'">
                <div class="mb-3 flex items-center gap-2">
                    <h2 class="text-xl">{{ g.dept.name }}</h2>
                    <span class="text-xs text-muted">({{ $n(g.list.length) }})</span>
                    <span v-if="g.dept.id && !g.dept.is_active" class="rounded-full bg-surface-2 px-2 text-xs text-muted">{{ $t("Hidden") }}</span>
                    <span class="flex-1"></span>
                    <template v-if="g.dept.id">
                        <button class="grid size-8 place-items-center rounded-lg hover:bg-surface-2" @click="moveDept(g.dept, -1)" :aria-label="$t('Move department up')"><ChevronUp class="size-4" /></button>
                        <button class="grid size-8 place-items-center rounded-lg hover:bg-surface-2" @click="moveDept(g.dept, 1)" :aria-label="$t('Move department down')"><ChevronDown class="size-4" /></button>
                        <button class="grid size-8 place-items-center rounded-lg hover:bg-surface-2" @click="edit(null, g.dept.id)" :aria-label="$t('Add member here')"><Plus class="size-4" /></button>
                        <button class="grid size-8 place-items-center rounded-lg hover:bg-surface-2" @click="deptForm = { ...g.dept }" :aria-label="$t('Edit department')"><Pencil class="size-4" /></button>
                        <button class="grid size-8 place-items-center rounded-lg text-red-500 hover:bg-red-500/10" @click="removeDept(g.dept)" :aria-label="$t('Delete department')"><Trash2 class="size-4" /></button>
                    </template>
                </div>
                <draggable :model-value="g.list" @update:model-value="setList(g, $event)" item-key="id" group="team" handle=".handle"
                           class="grid min-h-16 gap-2 rounded-xl sm:grid-cols-2 xl:grid-cols-3" @change="onDrop(g, $event)">
                    <template #item="{ element: m }">
                        <div class="card flex items-center gap-3 p-3">
                            <button class="handle cursor-grab text-muted" :aria-label="$t('Drag')"><GripVertical class="size-4" /></button>
                            <img v-if="m.photo_url" :src="m.photo_url" alt="" class="size-11 rounded-full object-cover" />
                            <span v-else class="grid size-11 place-items-center rounded-full bg-surface-2 text-sm font-semibold text-muted">{{ m.name[0] }}</span>
                            <div class="min-w-0 flex-1">
                                <p class="flex items-center gap-1 truncate text-sm font-semibold">{{ m.name }} <Star v-if="m.is_featured" class="size-3 shrink-0 fill-gold text-gold" /></p>
                                <p class="truncate text-xs text-muted">{{ m.designation }}</p>
                            </div>
                            <span v-if="m.level" class="rounded bg-brand/10 px-1.5 text-[10px] font-semibold text-brand">L{{ m.level }}</span>
                            <span v-if="!m.is_active" class="text-[10px] text-muted uppercase">{{ $t("Hidden") }}</span>
                            <button class="grid size-8 place-items-center rounded-lg hover:bg-surface-2" @click="edit(m)" :aria-label="$t('Edit')"><Pencil class="size-4" /></button>
                            <button class="grid size-8 place-items-center rounded-lg text-red-500 hover:bg-red-500/10" @click="members.remove(m, m.name)" :aria-label="$t('Delete')"><Trash2 class="size-4" /></button>
                        </div>
                    </template>
                </draggable>
            </section>
        </div>

        <Drawer :open="!!form" :title="form?.id ? $t('Edit member') : $t('New member')" @close="form = null">
            <form v-if="form" id="member-form" class="space-y-4" @submit.prevent="submit">
                <ImageField :key="form.id" v-model="form.photo" :url="form.photo_url" :label="$t('Photo')" folder="team" aspect="aspect-[4/5] max-w-56" :hint="$t('Portrait photo works best.')" />
                <div><label class="field-label">{{ $t("Name *") }}</label><input v-model="form.name" class="input" required /></div>
                <div><label class="field-label">{{ $t("Designation") }}</label><input v-model="form.designation" class="input" :placeholder="$t('e.g. Senior Architect')" /></div>
                <div><label class="field-label">{{ $t("Department") }}</label><select v-model="form.team_department_id" class="input"><option :value="null">{{ $t("— None —") }}</option><option v-for="d in depts.items.value" :key="d.id" :value="d.id">{{ d.name }}</option></select></div>
                <div><label class="field-label">{{ $t("Level (for pyramid layout)") }}</label><select v-model="form.level" class="input"><option :value="null">{{ $t("Auto - by department") }}</option><option v-for="n in 6" :key="n" :value="n">{{ $t("Level") }} {{ n }}{{ n === 1 ? ' (top)' : '' }}</option></select></div>
                <ListInput v-model="form.qualifications" :label="$t('Qualifications / credentials')" :placeholder="$t('e.g. B.Arch (BUET)')" />
                <div><label class="field-label">{{ $t("Short bio") }}</label><textarea v-model="form.bio" class="input" rows="3"></textarea></div>
                <TransFields :form="form" :fields="[{ key: 'name', label: 'Name' }, { key: 'designation', label: 'Designation' }, { key: 'bio', label: 'Short bio', type: 'textarea' }, { key: 'qualifications', label: 'Qualifications', type: 'list' }]" />
                <Toggle v-model="form.is_featured" :label="$t('Featured')" :hint="$t('Show on the home page team section')" />
                <Toggle v-model="form.is_active" :label="$t('Show on website')" />
            </form>
            <template #footer>
                <button class="btn-ghost" @click="form = null">{{ $t("Cancel") }}</button>
                <button class="btn-brand" form="member-form" :disabled="members.saving.value" :aria-busy="!!(members.saving.value)">{{ $t("Save member") }}</button>
            </template>
        </Drawer>

        <Drawer :open="!!deptForm" :title="deptForm?.id ? $t('Edit department') : $t('New department')" @close="deptForm = null">
            <form v-if="deptForm" id="dept-form" class="space-y-4" @submit.prevent="saveDept">
                <div><label class="field-label">{{ $t("Name *") }}</label><input v-model="deptForm.name" class="input" required /></div>
                <TransFields :form="deptForm" :fields="[{ key: 'name', label: 'Name' }]" />
                <Toggle v-model="deptForm.is_active" :label="$t('Show on website')" />
            </form>
            <template #footer><button class="btn-brand" form="dept-form">{{ $t("Save") }}</button></template>
        </Drawer>
    </div>
</template>
