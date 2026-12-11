<script setup>
import { t } from '@/lib/i18n';
import { ref, onMounted } from 'vue';
import { toast } from 'vue-sonner';
import { Plus, Trash2, Loader2, GripVertical } from 'lucide-vue-next';
import draggable from 'vuedraggable';
import api from '@/lib/api';
import { useSite } from '@/stores/site';
import { useTheme, applyAppearance } from '@/lib/theme';
import { watch } from 'vue';
import PageHeader from '@/components/admin/PageHeader.vue';
import ImageField from '@/components/admin/ImageField.vue';
import Toggle from '@/components/admin/Toggle.vue';
import ListInput from '@/components/admin/ListInput.vue';
import SettingsTranslations from '@/components/admin/SettingsTranslations.vue';

const site = useSite();
const theme = useTheme();
const s = ref(null);
const tab = ref('general');
const saving = ref(false);
const tabs = [['general', 'Brand'], ['contact', 'Contact'], ['social', 'Social'], ['home', 'Home page'], ['appearance', 'Appearance'], ['seo', 'SEO & tracking'], ['footer', 'Footer'], ['bangla', 'বাংলা']];
const trRef = ref(null); // বাংলা tab saves through its own endpoint

onMounted(async () => (s.value = (await api.get('/admin/settings')).data));

async function clearCache() {
    toast.success((await api.post('/admin/tools/clear-cache')).data.message);
}
async function save() {
    if (tab.value === 'bangla') return trRef.value?.save();
    saving.value = true;
    try {
        if (tab.value === 'general') s.value.general.enable_bangla = !!s.value.general.enable_bangla;
        const values = Object.fromEntries(Object.entries(s.value[tab.value]).filter(([k]) => !k.endsWith('_url')));
        const { data } = await api.put(`/admin/settings/${tab.value}`, { values });
        s.value = data;
        site.settings = data;
        applyAppearance(data.appearance);
        toast.success(t('Settings saved — live on the website'));
    } finally { saving.value = false; }
}
const add = (arr, item) => arr.push(item);

// Theme colour presets (brand + accent + light/dark backgrounds). "Studio Blue" matches the SS logo.
const PRESETS = [
    { name: 'Emerald & Brass (default)', primary_color: '#1f4d47', accent_color: '#c49a5a', light_bg: '#faf7f2', dark_bg: '#0e1716' },
    { name: 'Atelier blue', primary_color: '#3b55a6', accent_color: '#b3643f', light_bg: '#f7f6f3', dark_bg: '#0b0b0c' },
    { name: 'Warm Walnut', primary_color: '#8a5a3b', accent_color: '#b89a6a', light_bg: '#f6f1ea', dark_bg: '#14110e' },
    { name: 'Forest Green', primary_color: '#2f6b4f', accent_color: '#b08d57', light_bg: '#f3f4ef', dark_bg: '#0d120f' },
    { name: 'Terracotta', primary_color: '#b5543c', accent_color: '#c79a5b', light_bg: '#faf4ef', dark_bg: '#151010' },
    { name: 'Monochrome', primary_color: '#222222', accent_color: '#8c8c8c', light_bg: '#f5f5f4', dark_bg: '#0b0b0b' },
    { name: 'Royal Navy', primary_color: '#1f3a68', accent_color: '#c2a14d', light_bg: '#f4f5f8', dark_bg: '#0a0e17' },
];
const FONTS = [
    ['modern', 'Modern', 'Grotesk + italic serif accents', "'Inter Tight Variable', sans-serif"],
    ['serif', 'Editorial', 'All-serif, magazine feel', "'Instrument Serif', serif"],
    ['classic', 'Classic', 'Traditional luxury serif', "'Fraunces Variable', serif"],
];
const COLORS = [
    ['primary_color', 'Primary colour', 'Buttons, links and highlights'],
    ['accent_color', 'Accent colour', 'Small headings, icons and dividers'],
    ['light_bg', 'Light mode background', 'Page background when light'],
    ['dark_bg', 'Dark mode background', 'Page background when dark'],
];
const usePreset = ({ name, ...colors }) => Object.assign(s.value.appearance, colors);
const isPreset = (p) => ['primary_color', 'accent_color', 'light_bg', 'dark_bg'].every((k) => s.value.appearance[k]?.toLowerCase() === p[k]);
// Live preview while editing.
watch(() => s.value && { ...s.value.appearance }, (a) => a && applyAppearance(a), { deep: true });
const del = (arr, i) => arr.splice(i, 1);
</script>

<template>
    <div v-if="s" class="max-w-4xl">
        <PageHeader :title="$t('Site settings')" :subtitle="$t('Everything shown across the website. Each tab saves separately.')">
            <button class="btn-ghost" :title="$t('Use if the website doesn\'t show a change')" @click="clearCache">{{ $t("Clear cache") }}</button>
            <button class="btn-brand" :disabled="saving || trRef?.saving" :aria-busy="!!(saving || trRef?.saving)" @click="save">{{ saving || trRef?.saving ? $t('Saving…') : $t('Save this tab') }}</button>
        </PageHeader>
        <div class="mb-6 flex gap-1 overflow-x-auto rounded-2xl border border-line bg-surface p-1 [scrollbar-width:none]">
            <button v-for="[k, l] in tabs" :key="k" @click="tab = k" :class="['shrink-0 rounded-xl px-4 py-2 text-sm font-medium transition', tab === k ? 'bg-brand text-brand-ink' : 'text-muted hover:text-ink']">{{ $t(l) }}</button>
        </div>

        <section class="card space-y-5 p-6">
            <SettingsTranslations v-if="tab === 'bangla'" ref="trRef" :en="s" />
            <template v-else-if="tab === 'general'">
                <Toggle v-model="s.general.enable_bangla" :label="$t('Enable Bangla (EN / বাং switch)')"
                        :hint="$t('Shows a language switch on the website and admin panel. English is always the default. Write Bangla text in the বাংলা tab and in the বাংলা section of each item.')" />
                <div class="grid gap-4 sm:grid-cols-2">
                    <div><label class="field-label">{{ $t("Site name") }}</label><input v-model="s.general.site_name" class="input" /></div>
                    <div><label class="field-label">{{ $t("Founded year") }}</label><input v-model.number="s.general.founded_year" type="number" class="input" /></div>
                </div>
                <div><label class="field-label">{{ $t("Tagline") }}</label><input v-model="s.general.tagline" class="input" /></div>
                <div class="grid gap-4 sm:grid-cols-3">
                    <ImageField v-model="s.general.logo" :url="s.general.logo_url" :label="$t('Logo (light mode)')" folder="brand" aspect="aspect-[3/1]" />
                    <ImageField v-model="s.general.logo_dark" :url="s.general.logo_dark_url" :label="$t('Logo (dark mode)')" folder="brand" aspect="aspect-[3/1] !bg-neutral-900" />
                    <ImageField v-model="s.general.favicon" :url="s.general.favicon_url" :label="$t('Favicon')" folder="brand" aspect="aspect-square max-w-24" />
                </div>
            </template>

            <template v-else-if="tab === 'contact'">
                <div class="grid gap-4 sm:grid-cols-2">
                    <div><label class="field-label">{{ $t("Phone") }}</label><input v-model="s.contact.phone" class="input" /></div>
                    <div><label class="field-label">{{ $t("Alternative phone") }}</label><input v-model="s.contact.phone_alt" class="input" /></div>
                    <div><label class="field-label">{{ $t("WhatsApp number (with country code)") }}</label><input v-model="s.contact.whatsapp" class="input" :placeholder="$t('8801XXXXXXXXX')" /></div>
                    <div><label class="field-label">{{ $t("Email") }}</label><input v-model="s.contact.email" type="email" class="input" /></div>
                </div>
                <div><label class="field-label">{{ $t("Address") }}</label><textarea v-model="s.contact.address" class="input" rows="2"></textarea></div>
                <div><label class="field-label">{{ $t("Google Maps share link (Get directions)") }}</label><input v-model="s.contact.map_link" class="input" placeholder="https://maps.app.goo.gl/…" /></div>
                <div><label class="field-label">{{ $t("Google Maps embed URL") }}</label><input v-model="s.contact.map_embed" class="input" placeholder="https://www.google.com/maps/embed?pb=…" /><p class="mt-1 text-xs text-muted">{{ $t("Google Maps → Share → Embed a map → copy only the src=\"…\" link.") }}</p></div>
                <div>
                    <label class="field-label">{{ $t("Opening hours") }}</label>
                    <div v-for="(h, i) in s.contact.hours" :key="i" class="mb-2 flex gap-2">
                        <input v-model="h.day" class="input" :placeholder="$t('Day(s)')" /><input v-model="h.time" class="input" :placeholder="$t('Time')" />
                        <button class="grid size-10 shrink-0 place-items-center rounded-lg text-red-500 hover:bg-red-500/10" @click="del(s.contact.hours, i)" :aria-label="$t('Remove')"><Trash2 class="size-4" /></button>
                    </div>
                    <button class="btn-ghost py-2" @click="add(s.contact.hours, { day: '', time: '' })"><Plus class="size-4" /> {{ $t("Add row") }}</button>
                </div>
            </template>

            <template v-else-if="tab === 'social'">
                <div v-for="k in Object.keys(s.social)" :key="k"><label class="field-label capitalize">{{ k }} {{ $t("URL") }}</label><input v-model="s.social[k]" class="input" :placeholder="`https://${k}.com/…`" /></div>
                <p class="text-xs text-muted">{{ $t("Leave empty to hide an icon.") }}</p>
            </template>

            <template v-else-if="tab === 'home'">
                <h3 class="text-xl">{{ $t("Page sections") }}</h3>
                <p class="-mt-2 text-xs text-muted">{{ $t("Drag to change the order on the home page; switch off to hide a section. Save to apply.") }}</p>
                <draggable v-model="s.home.sections" item-key="key" handle=".handle" class="space-y-2">
                    <template #item="{ element: sec }">
                        <div class="flex items-center gap-3 rounded-xl border border-line bg-surface px-3 py-2.5">
                            <button type="button" class="handle cursor-grab text-muted" :aria-label="$t('Drag')"><GripVertical class="size-4" /></button>
                            <span :class="['flex-1 text-sm font-medium', !sec.enabled && 'text-muted line-through']">{{ $t(sec.label) }}</span>
                            <Toggle v-model="sec.enabled" />
                        </div>
                    </template>
                </draggable>
                <h3 class="pt-4 text-xl">{{ $t("Hero") }}</h3>
                <div><label class="field-label">{{ $t("Headline") }}</label><input v-model="s.home.hero_title" class="input" /></div>
                <div><label class="field-label">{{ $t("Intro text") }}</label><textarea v-model="s.home.hero_text" rows="3" class="input"></textarea></div>
                <p class="text-xs text-muted">{{ $t("Wrap a word in *stars* to show it in the italic accent font.") }}</p>
                <h3 class="pt-4 text-xl">{{ $t("About section") }}</h3>
                <div><label class="field-label">{{ $t("Small heading") }}</label><input v-model="s.home.about_eyebrow" class="input" /></div>
                <div><label class="field-label">{{ $t("Title") }}</label><input v-model="s.home.about_title" class="input" /></div>
                <div><label class="field-label">{{ $t("Text") }}</label><textarea v-model="s.home.about_text" class="input" rows="4"></textarea></div>
                <ListInput v-model="s.home.about_points" :label="$t('Highlights (checklist)')" />
                <ImageField v-model="s.home.about_image" :url="s.home.about_image_url" :label="$t('About image')" folder="home" aspect="aspect-[4/5] max-w-56" />
                <hr class="border-line" />
                <h3 class="text-xl">{{ $t("Numbers") }}</h3>
                <div v-for="(st, i) in s.home.stats" :key="i" class="flex gap-2">
                    <input v-model="st.value" class="input w-32" placeholder="250+" /><input v-model="st.label" class="input" :placeholder="$t('Projects delivered')" />
                    <button class="grid size-10 shrink-0 place-items-center rounded-lg text-red-500 hover:bg-red-500/10" @click="del(s.home.stats, i)" :aria-label="$t('Remove')"><Trash2 class="size-4" /></button>
                </div>
                <button class="btn-ghost py-2" @click="add(s.home.stats, { value: '', label: '' })"><Plus class="size-4" /> {{ $t("Add number") }}</button>
                <hr class="border-line" />
                <h3 class="text-xl">{{ $t("Work process") }}</h3>
                <div><label class="field-label">{{ $t("Section title") }}</label><input v-model="s.home.process_title" class="input" /></div>
                <div><label class="field-label">{{ $t("Intro text") }}</label><textarea v-model="s.home.process_intro" class="input" rows="3"></textarea></div>
                <div v-for="(p, i) in s.home.process" :key="i" class="flex gap-2">
                    <span class="grid size-10 shrink-0 place-items-center rounded-full bg-surface-2 text-sm">{{ i + 1 }}</span>
                    <div class="flex-1 space-y-2"><input v-model="p.title" class="input" :placeholder="$t('Step title')" /><textarea v-model="p.text" class="input" rows="2" :placeholder="$t('Step description')"></textarea></div>
                    <button class="grid size-10 shrink-0 place-items-center rounded-lg text-red-500 hover:bg-red-500/10" @click="del(s.home.process, i)" :aria-label="$t('Remove')"><Trash2 class="size-4" /></button>
                </div>
                <button class="btn-ghost py-2" @click="add(s.home.process, { title: '', text: '' })"><Plus class="size-4" /> {{ $t("Add step") }}</button>
                <hr class="border-line" />
                <h3 class="text-xl">{{ $t("Why choose us") }}</h3>
                <div><label class="field-label">{{ $t("Section title") }}</label><input v-model="s.home.why_title" class="input" /></div>
                <div v-for="(p, i) in s.home.why_items" :key="i" class="flex gap-2">
                    <div class="flex-1 space-y-2">
                        <div class="flex gap-2"><input v-model="p.icon" class="input w-36" :placeholder="$t('Icon e.g. ruler')" /><input v-model="p.title" class="input" :placeholder="$t('Title')" /></div>
                        <textarea v-model="p.text" class="input" rows="2" :placeholder="$t('Short description')"></textarea>
                    </div>
                    <button class="grid size-10 shrink-0 place-items-center rounded-lg text-red-500 hover:bg-red-500/10" @click="del(s.home.why_items, i)" :aria-label="$t('Remove')"><Trash2 class="size-4" /></button>
                </div>
                <button class="btn-ghost py-2" @click="add(s.home.why_items, { icon: 'sparkles', title: '', text: '' })"><Plus class="size-4" /> {{ $t("Add reason") }}</button>
                <hr class="border-line" />
                <h3 class="text-xl">{{ $t("FAQ") }}</h3>
                <div v-for="(p, i) in s.home.faq" :key="i" class="flex gap-2">
                    <div class="flex-1 space-y-2"><input v-model="p.q" class="input" :placeholder="$t('Question')" /><textarea v-model="p.a" class="input" rows="2" :placeholder="$t('Answer')"></textarea></div>
                    <button class="grid size-10 shrink-0 place-items-center rounded-lg text-red-500 hover:bg-red-500/10" @click="del(s.home.faq, i)" :aria-label="$t('Remove')"><Trash2 class="size-4" /></button>
                </div>
                <button class="btn-ghost py-2" @click="add(s.home.faq, { q: '', a: '' })"><Plus class="size-4" /> {{ $t("Add question") }}</button>
                <hr class="border-line" />
                <h3 class="text-xl">{{ $t("Call-to-action band") }}</h3>
                <div><label class="field-label">{{ $t("Title") }}</label><input v-model="s.home.cta_title" class="input" /></div>
                <div><label class="field-label">{{ $t("Text") }}</label><input v-model="s.home.cta_text" class="input" /></div>
                <ImageField v-model="s.home.cta_image" :url="s.home.cta_image_url" :label="$t('Background image (optional)')" folder="home" />
            </template>

            <template v-else-if="tab === 'appearance'">
                <div>
                    <label class="field-label">{{ $t("Ready-made colour themes") }}</label>
                    <div class="grid grid-cols-2 gap-2 sm:grid-cols-3">
                        <button v-for="p in PRESETS" :key="p.name" type="button" @click="usePreset(p)"
                                :class="['flex items-center gap-3 rounded-xl border p-3 text-left text-sm transition', isPreset(p) ? 'border-brand ring-2 ring-brand/20' : 'border-line hover:border-ink']">
                            <span class="flex -space-x-1.5">
                                <span v-for="c in [p.primary_color, p.accent_color, p.light_bg, p.dark_bg]" :key="c" class="size-6 rounded-full border-2 border-surface" :style="{ background: c }"></span>
                            </span>
                            {{ $t(p.name) }}
                        </button>
                    </div>
                </div>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div v-for="[key, label, hint] in COLORS" :key="key">
                        <label class="field-label">{{ $t(label) }}</label>
                        <div class="flex gap-2">
                            <input v-model="s.appearance[key]" type="color" class="h-11 w-14 shrink-0 cursor-pointer rounded-xl border border-line bg-surface p-1" />
                            <input v-model="s.appearance[key]" class="input font-mono" maxlength="7" />
                        </div>
                        <p class="mt-1 text-xs text-muted">{{ $t(hint) }}</p>
                    </div>
                </div>
                <div>
                    <label class="field-label">{{ $t("Heading font") }}</label>
                    <div class="grid gap-2 sm:grid-cols-3">
                        <button v-for="[v, title, sub, fam] in FONTS" :key="v" type="button" @click="s.appearance.heading_font = v"
                                :class="['rounded-xl border p-4 text-left', (s.appearance.heading_font || 'modern') === v ? 'border-brand bg-brand/10' : 'border-line']">
                            <span class="block text-2xl" :style="{ fontFamily: fam }">{{ $t(title) }}</span><span class="text-xs text-muted">{{ $t(sub) }}</span>
                        </button>
                    </div>
                </div>
                <div class="rounded-xl border border-dashed border-brand/50 bg-brand/5 p-3 text-xs text-muted">{{ $t("Changes preview live in this admin panel. Click") }} <b>{{ $t("Save this tab") }}</b> {{ $t("to publish them to the website, or reload the page to discard.") }}</div>
                <div>
                    <label class="field-label">{{ $t("Default theme for new visitors") }}</label>
                    <div class="grid grid-cols-3 gap-2">
                        <button v-for="m in ['system', 'light', 'dark']" :key="m" type="button" @click="s.appearance.default_theme = m" :class="['rounded-xl border p-3 text-sm capitalize', s.appearance.default_theme === m ? 'border-brand bg-brand/10 text-brand' : 'border-line']">{{ m === 'system' ? $t('Follow device') : $t(m) }}</button>
                    </div>
                    <p class="mt-1 text-xs text-muted">{{ $t("Visitors can still switch with the sun/moon button. Your own preview:") }} <button class="text-brand underline" @click="theme.toggle()">{{ $t("toggle now") }}</button></p>
                </div>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div><label class="field-label">{{ $t("Team page design") }}</label><select v-model="s.appearance.team_layout" class="input"><option value="spotlight">{{ $t("Spotlight (modern, glass panel)") }}</option><option value="cards">{{ $t("Cards (photo + info)") }}</option><option value="overlay">{{ $t("Photo overlay") }}</option><option value="grid">{{ $t("Grid (bordered)") }}</option><option value="circle">{{ $t("Circle avatars") }}</option><option value="minimal">{{ $t("Minimal list") }}</option></select></div>
                    <div><label class="field-label">{{ $t("Portfolio layout") }}</label><select v-model="s.appearance.portfolio_layout" class="input"><option value="masonry">{{ $t("Masonry") }}</option><option value="grid">{{ $t("Even grid") }}</option></select></div>
                </div>
                <Toggle v-model="s.appearance.show_testimonials" :label="$t('Show testimonials on home page')" />
                <Toggle v-model="s.appearance.show_blog_on_home" :label="$t('Show latest articles on home page')" />
            </template>

            <template v-else-if="tab === 'seo'">
                <div><label class="field-label">{{ $t("Default page title") }} <span class="float-right normal-case">{{ $n(s.seo.title.length) }}/60</span></label><input v-model="s.seo.title" class="input" /></div>
                <div><label class="field-label">{{ $t("Default description") }} <span class="float-right normal-case">{{ $n(s.seo.description.length) }}/160</span></label><textarea v-model="s.seo.description" class="input" rows="3"></textarea></div>
                <div><label class="field-label">{{ $t("Keywords") }}</label><textarea v-model="s.seo.keywords" class="input" rows="2"></textarea></div>
                <ImageField v-model="s.seo.og_image" :url="s.seo.og_image_url" :label="$t('Social share image (1200×630)')" folder="brand" aspect="aspect-[1200/630] max-w-md" :hint="$t('Shown when the site link is shared on Facebook/WhatsApp.')" />
                <div class="grid gap-4 sm:grid-cols-3">
                    <div><label class="field-label">{{ $t("Google Analytics ID") }}</label><input v-model="s.seo.google_analytics_id" class="input" :placeholder="$t('G-XXXXXXX')" /></div>
                    <div><label class="field-label">{{ $t("Facebook Pixel ID") }}</label><input v-model="s.seo.facebook_pixel_id" class="input" /></div>
                    <div><label class="field-label">{{ $t("Google verification code") }}</label><input v-model="s.seo.google_site_verification" class="input" /></div>
                </div>
                <p class="text-xs text-muted">{{ $t("Sitemap for Google Search Console:") }} <a href="/sitemap.xml" target="_blank" class="text-brand">{{ $t("/sitemap.xml") }}</a></p>
            </template>

            <template v-else-if="tab === 'footer'">
                <div><label class="field-label">{{ $t("Footer about text") }}</label><textarea v-model="s.footer.about" class="input" rows="3"></textarea></div>
                <div><label class="field-label">{{ $t("Copyright line") }}</label><input v-model="s.footer.copyright" class="input" /><p class="mt-1 text-xs text-muted">{{ $t("{year} is replaced by the current year.") }}</p></div>
                <div class="grid gap-4 sm:grid-cols-2">
                    <!-- Developer credit not editable (fixed in SiteFooter.vue): <div><label class="field-label">{ { $t("Developer credit text") } }</label><input v-model="s.footer.credit_text" class="input" /></div> -->
                    <!-- Developer credit not editable (fixed in SiteFooter.vue): <div><label class="field-label">{ { $t("Developer credit link") } }</label><input v-model="s.footer.credit_url" class="input" /></div> -->
                </div>
            </template>
        </section>
        <div class="mt-5 flex justify-end"><button class="btn-brand" :disabled="saving" :aria-busy="!!(saving)" @click="save">{{ saving ? $t('Saving…') : $t('Save this tab') }}</button></div>
    </div>
    <div v-else class="grid h-64 place-items-center"><Loader2 class="size-7 animate-spin text-brand" /></div>
</template>
