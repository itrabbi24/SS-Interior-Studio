<script setup>
import { t } from '@/lib/i18n';
import { reactive, ref } from 'vue';
import { useRouter, useRoute } from 'vue-router';
import { Eye, EyeOff, LogIn } from 'lucide-vue-next';
import { toast } from 'vue-sonner';
import { useHead } from '@unhead/vue';
import { useAuth } from '@/stores/auth';
import ThemeToggle from '@/components/site/ThemeToggle.vue';
import LangToggle from '@/components/site/LangToggle.vue';

useHead({ title: () => t('Sign in — SS Interior CMS'), meta: [{ name: 'robots', content: 'noindex' }] });
const auth = useAuth();
const router = useRouter();
const route = useRoute();
const form = reactive({ email: '', password: '', remember: true });
const show = ref(false);
const busy = ref(false);

async function submit() {
    busy.value = true;
    try {
        await auth.login(form);
        toast.success(t('Welcome back, {name}!', { name: auth.user.name }));
        router.replace(route.query.redirect || '/admin');
    } catch { /* toast shown by api interceptor */ } finally { busy.value = false; }
}
</script>

<template>
    <div class="grid min-h-screen lg:grid-cols-2">
        <div class="relative hidden overflow-hidden bg-black lg:block">
            <img src="/brand/og-default.jpg" alt="" class="absolute inset-0 size-full object-cover opacity-60" />
            <div class="absolute inset-0 bg-gradient-to-t from-black via-black/30 to-transparent"></div>
            <div class="absolute bottom-0 p-14 text-white">
                <p class="eyebrow !text-white/70">{{ $t("SS Interior Studio") }}</p>
                <h1 class="mt-4 text-5xl leading-tight">{{ $t("Manage your website,") }}<br />{{ $t("portfolio & team.") }}</h1>
            </div>
        </div>
        <div class="relative flex items-center justify-center p-6">
            <div class="absolute top-6 right-6"><div class="flex items-center gap-2"><LangToggle /><ThemeToggle /></div></div>
            <form @submit.prevent="submit" class="w-full max-w-sm space-y-5">
                <img src="/brand/logo.webp" :alt="$t('SS Interior')" class="h-12 dark:hidden" />
                <img src="/brand/logo-dark.webp" :alt="$t('SS Interior')" class="hidden h-12 dark:block" />
                <div>
                    <h2 class="text-3xl">{{ $t("Sign in") }}</h2>
                    <p class="mt-1 text-sm text-muted">{{ $t("Admin access to the SS Interior CMS.") }}</p>
                </div>
                <div><label class="field-label" for="email">{{ $t("Email") }}</label><input id="email" v-model="form.email" type="email" class="input" required autocomplete="username" autofocus /></div>
                <div>
                    <label class="field-label" for="pw">{{ $t("Password") }}</label>
                    <div class="relative">
                        <input id="pw" v-model="form.password" :type="show ? 'text' : 'password'" class="input pr-11" required autocomplete="current-password" />
                        <button type="button" @click="show = !show" class="absolute inset-y-0 right-0 grid w-11 place-items-center text-muted" :aria-label="show ? $t('Hide password') : $t('Show password')"><EyeOff v-if="show" class="size-4" /><Eye v-else class="size-4" /></button>
                    </div>
                </div>
                <label class="flex items-center gap-2 text-sm"><input v-model="form.remember" type="checkbox" class="size-4 accent-[var(--brand)]" /> {{ $t("Keep me signed in for 30 days") }}</label>
                <button class="btn-brand w-full" :disabled="busy" :aria-busy="!!(busy)"><LogIn class="size-4" /> {{ busy ? $t('Signing in…') : $t('Sign in') }}</button>
                <RouterLink to="/" class="block text-center text-sm text-muted hover:text-ink">{{ $t("← Back to website") }}</RouterLink>
            </form>
            <p class="mt-6 text-center text-xs text-muted">{{ $t("Developed by") }} <a href="https://rotexit.com" target="_blank" rel="noopener" class="font-semibold text-brand hover:underline">{{ $t("RotexIT") }}</a></p>
        </div>
    </div>
</template>
