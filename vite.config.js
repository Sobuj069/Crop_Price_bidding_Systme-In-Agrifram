import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css', // or 'resources/sass/app.scss'
                'resources/js/app.js',
            ],
            refresh: true,
        }),
    ],


    server: {
        port: 5176, // Change this to any available port
        strictPort: true, // Prevents auto-switching to another port
        host: 'localhost', // Ensures it binds to localhost
    },
});
