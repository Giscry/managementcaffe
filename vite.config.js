import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
// 0013 novita
export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),
    ],
});
