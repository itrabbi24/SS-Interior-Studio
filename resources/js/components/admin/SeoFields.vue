<script setup>
// Meta title/description with live length counters and a Google-style preview.
const props = defineProps({ form: Object, fallbackTitle: String, fallbackDesc: String, path: String });
</script>

<template>
    <details class="rounded-xl border border-line bg-surface">
        <summary class="cursor-pointer px-4 py-3 text-sm font-semibold">{{ $t("SEO (search engines & social sharing)") }}</summary>
        <div class="space-y-4 border-t border-line p-4">
            <div>
                <label class="field-label">{{ $t("Meta title") }} <span class="float-right normal-case">{{ (form.meta_title || '').length }}/60</span></label>
                <input v-model="form.meta_title" class="input" maxlength="70" :placeholder="fallbackTitle" />
            </div>
            <div>
                <label class="field-label">{{ $t("Meta description") }} <span class="float-right normal-case">{{ (form.meta_description || '').length }}/160</span></label>
                <textarea v-model="form.meta_description" class="input" rows="3" maxlength="170" :placeholder="fallbackDesc"></textarea>
            </div>
            <div class="rounded-lg bg-surface-2 p-3 text-sm">
                <p class="truncate text-xs text-muted">{{ path }}</p>
                <p class="truncate text-[#1a0dab] dark:text-[#8ab4f8]">{{ form.meta_title || fallbackTitle || $t('Page title') }}</p>
                <p class="line-clamp-2 text-xs text-muted">{{ form.meta_description || fallbackDesc || $t('Description shown in Google results.') }}</p>
            </div>
        </div>
    </details>
</template>
