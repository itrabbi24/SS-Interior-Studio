import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';
import vue from '@vitejs/plugin-vue';
import { fileURLToPath, URL } from 'node:url';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),
        vue({ template: { transformAssetUrls: { base: null, includeAbsolute: false } } }),
        tailwindcss(),
    ],
    resolve: { alias: { '@': fileURLToPath(new URL('./resources/js', import.meta.url)) } },
    build: {
        rolldownOptions: {
            output: {
                // Admin-only heavy libraries get their own chunks; everything else shared goes to "vendor"
                // so public visitors never download the rich-text editor.
                codeSplitting: {
                    includeDependenciesRecursively: false,
                    groups: [
                        { name: 'editor', test: /node_modules[\/](@tiptap|prosemirror-|linkifyjs|orderedmap|rope-sequence|w3c-keyname)/, priority: 30 },
                        { name: 'sortable', test: /node_modules[\/](sortablejs|vuedraggable)/, priority: 30 },
                        { name: 'swal', test: /node_modules[\/]sweetalert2/, priority: 30 },
                        { name: 'vendor', test: /node_modules/, priority: 10 },
                    ],
                },
            },
        },
    },
    server: { watch: { ignored: ['**/storage/framework/views/**'] } },
});
