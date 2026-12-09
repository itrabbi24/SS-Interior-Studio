<script setup>
// Settings → বাংলা tab: Bangla versions of settings text (SiteSettings::TRANSLATABLE).
// Each field shows the English as placeholder; blank = English is shown on the Bangla site.
import { ref, onMounted } from 'vue';
import { toast } from 'vue-sonner';
import api from '@/lib/api';
import { t } from '@/lib/i18n';

const props = defineProps({ en: { type: Object, required: true } }); // current English settings
const fields = ref(null);
const bn = ref({});
const saving = ref(false);

const GROUPS = { general: 'Brand', contact: 'Contact', seo: 'SEO & tracking', home: 'Home page', footer: 'Footer' };
const LABELS = {
    site_name: 'Site name', tagline: 'Tagline', address: 'Address', hours: 'Opening hours', title: 'Default page title',
    description: 'Default description', hero_title: 'Headline', hero_text: 'Intro text', about_eyebrow: 'Small heading',
    about_title: 'Heading', about_text: 'Text', about_points: 'Highlights (checklist)', stats: 'Numbers',
    process_title: 'Section title', process_intro: 'Process intro', process: 'Work process', cta_title: 'Call-to-action band', cta_text: 'Sub-heading',
    why_title: 'Why choose us', why_items: 'Why choose us', faq: 'FAQ', about: 'Footer about text',
    copyright: 'Copyright line', // credit_text: 'Developer credit text', (credit no longer editable)
};
const SKIP = ['icon']; // non-text keys inside list items
const long = (v) => typeof v === 'string' && v.length > 70;

onMounted(async () => {
    const { data } = await api.get('/admin/settings/translations');
    fields.value = data.fields;
    const stored = data.values?.bn || {};
    // Build a Bangla object shaped exactly like the English one (lists item by item).
    const shape = (en, tr) => {
        if (Array.isArray(en)) return en.map((v, i) => shape(v, tr?.[i]));
        if (en && typeof en === 'object') return Object.fromEntries(Object.entries(en).filter(([k]) => !SKIP.includes(k)).map(([k, v]) => [k, shape(v, tr?.[k])]));
        return typeof tr === 'string' ? tr : '';
    };
    const out = {};
    for (const [g, keys] of Object.entries(data.fields)) {
        out[g] = {};
        for (const k of keys) out[g][k] = shape(props.en[g]?.[k], stored[g]?.[k]);
    }
    bn.value = out;
});

async function save() {
    saving.value = true;
    try {
        await api.put('/admin/settings/translations/bn', { values: bn.value });
        toast.success(t('Bangla text saved'));
    } finally { saving.value = false; }
}
defineExpose({ save, saving });
</script>

<template>
    <div v-if="fields" class="space-y-8">
        <p class="rounded-xl bg-surface-2 p-4 text-sm text-muted">
            {{ $t('Write the Bangla version of each text. Leave a box empty to show the English text on the Bangla site. Projects, services, team, articles etc. have their own "বাংলা" section in their edit forms.') }}
        </p>
        <div v-for="(keys, g) in fields" :key="g" class="space-y-4">
            <h3 class="border-b border-line pb-2 font-display text-lg">{{ $t(GROUPS[g] || g) }}</h3>
            <div v-for="k in keys" :key="k">
                <label class="field-label">{{ $t(LABELS[k] || k) }}</label>
                <!-- plain text -->
                <template v-if="typeof en[g]?.[k] === 'string'">
                    <textarea v-if="long(en[g][k])" v-model="bn[g][k]" class="input" rows="3" :placeholder="en[g][k]"></textarea>
                    <input v-else v-model="bn[g][k]" class="input" :placeholder="en[g][k]" />
                </template>
                <!-- list of strings / list of objects -->
                <div v-else-if="Array.isArray(en[g]?.[k])" class="space-y-2">
                    <div v-for="(item, i) in en[g][k]" :key="i" class="rounded-xl border border-line p-3">
                        <input v-if="typeof item === 'string'" v-model="bn[g][k][i]" class="input" :placeholder="item" />
                        <div v-else class="grid gap-2">
                            <template v-for="(v, f) in item" :key="f">
                                <template v-if="!SKIP.includes(f) && typeof v === 'string'">
                                    <textarea v-if="long(v)" v-model="bn[g][k][i][f]" class="input" rows="2" :placeholder="v"></textarea>
                                    <input v-else v-model="bn[g][k][i][f]" class="input" :placeholder="v" />
                                </template>
                            </template>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
