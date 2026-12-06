<script setup>
import { ref, watch, onUnmounted, computed } from 'vue';
import { X, ChevronLeft, ChevronRight } from 'lucide-vue-next';

// Full-screen gallery viewer: keyboard arrows/Escape, swipe on touch, thumbnail strip, preloads neighbours.
const props = defineProps({ images: Array, modelValue: { type: Number, default: -1 } });
const emit = defineEmits(['update:modelValue']);
const open = computed(() => props.modelValue >= 0);
const i = computed(() => props.modelValue);
const go = (d) => emit('update:modelValue', (i.value + d + props.images.length) % props.images.length);
const close = () => emit('update:modelValue', -1);

const onKey = (e) => {
    if (!open.value) return;
    if (e.key === 'Escape') close();
    if (e.key === 'ArrowRight') go(1);
    if (e.key === 'ArrowLeft') go(-1);
};
addEventListener('keydown', onKey);
onUnmounted(() => { removeEventListener('keydown', onKey); document.body.classList.remove('overflow-hidden'); });
watch(open, (v) => document.body.classList.toggle('overflow-hidden', v));
watch(i, (n) => {
    if (n < 0) return;
    [n + 1, n - 1].forEach((k) => { const im = props.images[(k + props.images.length) % props.images.length]; if (im) new Image().src = im.url; });
});

let x0 = null;
const ts = (e) => (x0 = e.touches[0].clientX);
const te = (e) => { if (x0 === null) return; const dx = e.changedTouches[0].clientX - x0; if (Math.abs(dx) > 50) go(dx < 0 ? 1 : -1); x0 = null; };
const thumbs = ref(null);
watch(i, () => thumbs.value?.children[i.value]?.scrollIntoView({ inline: 'center', block: 'nearest', behavior: 'smooth' }));
</script>

<template>
    <Teleport to="body">
        <Transition enter-from-class="opacity-0" leave-to-class="opacity-0" enter-active-class="transition duration-300" leave-active-class="transition duration-200">
            <div v-if="open" class="fixed inset-0 z-[90] flex flex-col bg-black/95 text-white" role="dialog" aria-modal="true" @touchstart.passive="ts" @touchend="te">
                <div class="flex items-center justify-between p-4 text-sm text-white/70">
                    <span>{{ i + 1 }} / {{ $n(images.length) }}</span>
                    <button @click="close" class="grid size-11 place-items-center rounded-full bg-white/10 hover:bg-white/20" :aria-label="$t('Close')"><X class="size-5" /></button>
                </div>
                <div class="relative flex min-h-0 flex-1 items-center justify-center px-2 sm:px-16" @click.self="close">
                    <Transition mode="out-in" enter-from-class="opacity-0 scale-[.98]" leave-to-class="opacity-0" enter-active-class="transition duration-300" leave-active-class="transition duration-150">
                        <img :key="images[i]?.url" :src="images[i]?.url" :alt="images[i]?.caption || ''" class="max-h-full max-w-full rounded-lg object-contain select-none" />
                    </Transition>
                    <button @click="go(-1)" class="absolute left-3 hidden size-12 place-items-center rounded-full bg-white/10 hover:bg-white/20 sm:grid" :aria-label="$t('Previous')"><ChevronLeft /></button>
                    <button @click="go(1)" class="absolute right-3 hidden size-12 place-items-center rounded-full bg-white/10 hover:bg-white/20 sm:grid" :aria-label="$t('Next')"><ChevronRight /></button>
                </div>
                <p v-if="images[i]?.caption" class="px-4 pt-3 text-center text-sm text-white/80">{{ images[i].caption }}</p>
                <div ref="thumbs" class="flex gap-2 overflow-x-auto p-4 [scrollbar-width:none]">
                    <button v-for="(im, k) in images" :key="im.id || k" @click="emit('update:modelValue', k)"
                            :class="['h-14 w-20 shrink-0 overflow-hidden rounded-md transition', k === i ? 'ring-2 ring-white' : 'opacity-40 hover:opacity-80']">
                        <img :src="im.url" alt="" class="size-full object-cover" loading="lazy" />
                    </button>
                </div>
            </div>
        </Transition>
    </Teleport>
</template>
