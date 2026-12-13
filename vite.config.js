// Merge these entries into the input array in your existing vite.config.js.
// Do not replace your existing app.css/app.js entries.
import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',
                'resources/css/rza-casebook.css',
                'resources/js/rza-casebook.js',
            ],
            refresh: true,
        }),
        tailwindcss(),
    ],
});
