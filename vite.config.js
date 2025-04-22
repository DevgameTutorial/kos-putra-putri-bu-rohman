import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: ['public/css/**', 'public/js/**'],
            refresh: ['resources/views/**', 'public/css/**', 'public/js/**', 'app/Http/**', 'app/Models/**'],
        }),
        tailwindcss(),
    ],
    // server: {
    //     watch: {
    //         ignored: ['node_modules', 'public/storage', 'public/storage/**','public/images/room-management/**/**'],
    //     },
    // },
});
