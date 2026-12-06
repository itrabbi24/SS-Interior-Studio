<script setup>
import { t } from '@/lib/i18n';
import { reactive } from 'vue';
import { toast } from 'vue-sonner';
import api from '@/lib/api';
import { useAuth } from '@/stores/auth';
import PageHeader from '@/components/admin/PageHeader.vue';

const auth = useAuth();
const form = reactive({ name: auth.user?.name, email: auth.user?.email, current_password: '', password: '', password_confirmation: '' });
async function save() {
    const payload = { ...form };
    if (!payload.password) { delete payload.password; delete payload.current_password; delete payload.password_confirmation; }
    auth.user = (await api.put('/admin/profile', payload)).data;
    Object.assign(form, { current_password: '', password: '', password_confirmation: '' });
    toast.success(t('Account updated'));
}
</script>

<template>
    <div class="max-w-2xl">
        <PageHeader :title="$t('My account')" :subtitle="$t('Change your name, login email or password.')" />
        <form @submit.prevent="save" class="card space-y-5 p-6">
            <div class="grid gap-4 sm:grid-cols-2">
                <div><label class="field-label">{{ $t("Name") }}</label><input v-model="form.name" class="input" required /></div>
                <div><label class="field-label">{{ $t("Email") }}</label><input v-model="form.email" type="email" class="input" required autocomplete="username" /></div>
            </div>
            <hr class="border-line" />
            <p class="text-sm font-semibold">{{ $t("Change password") }} <span class="font-normal text-muted">{{ $t("(leave blank to keep current)") }}</span></p>
            <div><label class="field-label">{{ $t("Current password") }}</label><input v-model="form.current_password" type="password" class="input" autocomplete="current-password" /></div>
            <div class="grid gap-4 sm:grid-cols-2">
                <div><label class="field-label">{{ $t("New password") }}</label><input v-model="form.password" type="password" class="input" autocomplete="new-password" minlength="8" /></div>
                <div><label class="field-label">{{ $t("Confirm new password") }}</label><input v-model="form.password_confirmation" type="password" class="input" autocomplete="new-password" /></div>
            </div>
            <button class="btn-brand">{{ $t("Save changes") }}</button>
        </form>
    </div>
</template>
