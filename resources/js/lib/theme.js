import { ref, computed } from 'vue';

// Theme mode: 'light' | 'dark' | 'system'. Initial class is applied in app.blade.php before paint.
const mode = ref(localStorage.getItem('theme') || document.documentElement.dataset.defaultTheme || 'system');
const media = matchMedia('(prefers-color-scheme: dark)');
const systemDark = ref(media.matches);
media.addEventListener('change', (e) => { systemDark.value = e.matches; apply(); });

const isDark = computed(() => mode.value === 'dark' || (mode.value === 'system' && systemDark.value));

function apply() {
    document.documentElement.classList.toggle('dark', isDark.value);
}

export function useTheme() {
    return {
        mode,
        isDark,
        setMode(m) { mode.value = m; localStorage.setItem('theme', m); apply(); },
        toggle() { this.setMode(isDark.value ? 'light' : 'dark'); },
    };
}

// Applies CMS appearance settings (colours, heading font) as CSS variables — used on load and for live preview in admin.
export function applyAppearance(a = {}) {
    const st = document.documentElement.style;
    const set = (k, v) => (v ? st.setProperty(k, v) : st.removeProperty(k));
    set('--brand-base', a.primary_color);
    set('--accent-base', a.accent_color);
    set('--light-bg', a.light_bg);
    set('--dark-bg', a.dark_bg);
    const fonts = { serif: ["'Instrument Serif', ui-serif, Georgia, serif", '400'], classic: ["'Fraunces Variable', ui-serif, Georgia, serif", '500'] };
    set('--heading-font-base', fonts[a.heading_font]?.[0]);
    set('--heading-weight-base', fonts[a.heading_font]?.[1]);
}
