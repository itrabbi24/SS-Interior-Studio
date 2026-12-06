<script setup>
import { watch, onBeforeUnmount } from 'vue';
import { useEditor, EditorContent } from '@tiptap/vue-3';
import StarterKit from '@tiptap/starter-kit';
import Image from '@tiptap/extension-image';
import Link from '@tiptap/extension-link';
import { Bold, Italic, Heading2, Heading3, List, ListOrdered, Quote, Link2, ImagePlus, Undo2, Redo2, Minus } from 'lucide-vue-next';
import api from '@/lib/api';

const model = defineModel({ type: String, default: '' });
defineProps({ label: String });

const editor = useEditor({
    content: model.value || '',
    extensions: [StarterKit.configure({ link: false }), Image, Link.configure({ openOnClick: false })],
    editorProps: { attributes: { class: 'tiptap prose-cms' } },
    onUpdate: ({ editor: e }) => { model.value = e.isEmpty ? '' : e.getHTML(); },
});
watch(model, (v) => { if (editor.value && v !== editor.value.getHTML() && !(v === '' && editor.value.isEmpty)) editor.value.commands.setContent(v || '', false); });
onBeforeUnmount(() => editor.value?.destroy());

function setLink() {
    const prev = editor.value.getAttributes('link').href;
    const url = prompt('Link URL', prev || 'https://');
    if (url === null) return;
    if (!url) return editor.value.chain().focus().unsetLink().run();
    editor.value.chain().focus().extendMarkRange('link').setLink({ href: url }).run();
}
function addImage() {
    const input = document.createElement('input');
    input.type = 'file'; input.accept = 'image/*';
    input.onchange = async () => {
        const fd = new FormData(); fd.append('file', input.files[0]); fd.append('folder', 'content');
        const { data } = await api.post('/admin/upload', fd);
        editor.value.chain().focus().setImage({ src: data.url }).run();
    };
    input.click();
}
const btn = (active) => ['grid size-8 place-items-center rounded-lg transition', active ? 'bg-brand text-brand-ink' : 'hover:bg-surface-2'];
</script>

<template>
    <div>
        <label v-if="label" class="field-label">{{ label }}</label>
        <div class="overflow-hidden rounded-xl border border-line bg-surface focus-within:border-brand">
            <div v-if="editor" class="flex flex-wrap gap-1 border-b border-line p-1.5 [&_svg]:size-4">
                <button type="button" :class="btn(editor.isActive('bold'))" @click="editor.chain().focus().toggleBold().run()" :title="$t('Bold')"><Bold /></button>
                <button type="button" :class="btn(editor.isActive('italic'))" @click="editor.chain().focus().toggleItalic().run()" :title="$t('Italic')"><Italic /></button>
                <button type="button" :class="btn(editor.isActive('heading', { level: 2 }))" @click="editor.chain().focus().toggleHeading({ level: 2 }).run()" :title="$t('Heading')"><Heading2 /></button>
                <button type="button" :class="btn(editor.isActive('heading', { level: 3 }))" @click="editor.chain().focus().toggleHeading({ level: 3 }).run()" :title="$t('Sub-heading')"><Heading3 /></button>
                <button type="button" :class="btn(editor.isActive('bulletList'))" @click="editor.chain().focus().toggleBulletList().run()" :title="$t('Bullet list')"><List /></button>
                <button type="button" :class="btn(editor.isActive('orderedList'))" @click="editor.chain().focus().toggleOrderedList().run()" :title="$t('Numbered list')"><ListOrdered /></button>
                <button type="button" :class="btn(editor.isActive('blockquote'))" @click="editor.chain().focus().toggleBlockquote().run()" :title="$t('Quote')"><Quote /></button>
                <button type="button" :class="btn(false)" @click="editor.chain().focus().setHorizontalRule().run()" :title="$t('Divider')"><Minus /></button>
                <button type="button" :class="btn(editor.isActive('link'))" @click="setLink" :title="$t('Link')"><Link2 /></button>
                <button type="button" :class="btn(false)" @click="addImage" :title="$t('Insert image')"><ImagePlus /></button>
                <span class="flex-1"></span>
                <button type="button" :class="btn(false)" @click="editor.chain().focus().undo().run()" :title="$t('Undo')"><Undo2 /></button>
                <button type="button" :class="btn(false)" @click="editor.chain().focus().redo().run()" :title="$t('Redo')"><Redo2 /></button>
            </div>
            <EditorContent :editor="editor" />
        </div>
    </div>
</template>
