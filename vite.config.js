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
        port: 5176,
        strictPort: true,
        host: 'localhost',
    },

    // Add CSS-specific configuration
    css: {
        postcss: {
            // This will ensure proper handling of @import rules
            config: true
        },
        preprocessorOptions: {
            // If using SCSS
            scss: {
                additionalData: `
                    @import "bootstrap/scss/functions";
                    @import "bootstrap/scss/variables";
                    @import "bootstrap/scss/mixins";
                `
            }
        }
    },

    // Ensure proper handling of CSS imports
    optimizeDeps: {
        include: ['bootstrap']
    }
});