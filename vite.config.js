import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: ['public/css/**', 'public/js/**'],
            refresh: ['resources/views/**', 'public/**', 'app/Http/**', 'app/Models/**'],
        }),
        tailwindcss(),
    ],
});
