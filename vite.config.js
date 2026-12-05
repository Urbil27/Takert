import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/js/app.js', 'resources/sass/app.scss'],
            refresh: true,
        }),
    ],
    css: {
        preprocessorOptions: {
            scss: {
                // Bootstrap 5 still relies on deprecated Sass features.
                quietDeps: true,
                silenceDeprecations: ['import', 'if-function', 'color-functions', 'global-builtin'],
            },
        },
    },
});
