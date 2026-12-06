import { ref } from 'vue';
import bn from '@/lang/bn';

/*
 * Tiny EN/BN localisation. The English text itself is the key: t('Save') → 'সংরক্ষণ' in Bangla,
 * and any string missing from lang/bn.js simply shows in English. Placeholders: t('{n} photos', { n: 3 }).
 * Language choice: `locale` cookie (server reads it for SEO meta + <html lang>) + localStorage.
 */
export const LOCALES = [
    { code: 'en', label: 'English', short: 'EN' },
    { code: 'bn', label: 'বাংলা', short: 'বাং' },
];
const dict = { bn };
const valid = (l) => LOCALES.some((x) => x.code === l);
const saved = (() => { try { return localStorage.getItem('locale'); } catch { return null; } })();

export const locale = ref(valid(window.__LOCALE__) ? window.__LOCALE__ : valid(saved) ? saved : 'en');

export function t(text, params) {
    if (text == null) return '';
    let out = (locale.value !== 'en' && dict[locale.value]?.[text]) || text;
    if (params) for (const [k, v] of Object.entries(params)) out = out.replaceAll(`{${k}}`, v);
    return out;
}

const BN_DIGITS = '০১২৩৪৫৬৭৮৯';
/** Bangla digits in Bangla mode: n(250) → '২৫০'. Works on numbers and strings like '250+'. */
export const n = (v) => (locale.value === 'bn' && v != null ? String(v).replace(/\d/g, (d) => BN_DIGITS[d]) : v);

/** Locale-aware number/date formatting. */
export const intlLocale = () => (locale.value === 'bn' ? 'bn-BD' : 'en-GB');
export const fmtNumber = (v) => new Intl.NumberFormat(intlLocale()).format(v ?? 0);
export const fmtDate = (d, opts = { day: 'numeric', month: 'short', year: 'numeric' }) => (d ? new Date(d).toLocaleDateString(intlLocale(), opts) : '');
export const fmtDateTime = (d, opts) => (d ? new Date(d).toLocaleString(intlLocale(), opts) : '');

export function setLocale(l) {
    if (!valid(l) || l === locale.value) return;
    locale.value = l;
    try { localStorage.setItem('locale', l); } catch { /* private mode */ }
    document.cookie = `locale=${l};path=/;max-age=31536000;samesite=lax`;
    document.documentElement.lang = l;
}

export default {
    install(app) {
        app.config.globalProperties.$t = t;
        app.config.globalProperties.$n = n;
        document.documentElement.lang = locale.value;
    },
};
