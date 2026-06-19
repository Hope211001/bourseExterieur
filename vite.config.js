import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/sass/app.scss',
                'resources/js/app.js',
                'resources/js/jquery-3.6.0.min.js',
                'resources/js/jquery.inputmask.bundle.min.js',
            ],
            refresh: true,
        }),
    ],
});

