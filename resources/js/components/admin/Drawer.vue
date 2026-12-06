<script setup>
import { watch, onUnmounted } from 'vue';
import { X } from 'lucide-vue-next';

// Slide-over panel used for create/edit forms.
const props = defineProps({ open: Boolean, title: String, wide: Boolean });
const emit = defineEmits(['close']);
const onKey = (e) => e.key === 'Escape' && props.open && emit('close');
addEventListener('keydown', onKey);
onUnmounted(() => { removeEventListener('keydown', onKey); document.body.classList.remove('overflow-hidden'); });
watch(() => props.open, (v) => document.body.classList.toggle('overflow-hidden', v));
</script>

<template>
    <Teleport to="body">
        <Transition enter-from-class="opacity-0" leave-to-class="opacity-0" enter-active-class="transition duration-300" leave-active-class="transition duration-200">
            <div v-if="open" class="fixed inset-0 z-[60] bg-black/50 backdrop-blur-sm" @click="emit('close')"></div>
        </Transition>
        <Transition enter-from-class="translate-x-full" leave-to-class="translate-x-full" enter-active-class="transition duration-300 ease-out" leave-active-class="transition duration-200">
            <section v-if="open" :class="['fixed inset-y-0 right-0 z-[61] flex w-full flex-col bg-paper shadow-2xl', wide ? 'max-w-3xl' : 'max-w-xl']" role="dialog" aria-modal="true">
                <header class="flex items-center justify-between border-b border-line px-6 py-4">
                    <h2 class="text-2xl">{{ title }}</h2>
                    <button @click="emit('close')" class="grid size-10 place-items-center rounded-full hover:bg-surface-2" :aria-label="$t('Close')"><X class="size-5" /></button>
                </header>
                <div class="flex-1 overflow-y-auto p-6"><slot /></div>
                <footer v-if="$slots.footer" class="flex justify-end gap-2 border-t border-line px-6 py-4"><slot name="footer" /></footer>
            </section>
        </Transition>
    </Teleport>
</template>
