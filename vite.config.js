import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import { bunny } from 'laravel-vite-plugin/fonts';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',
                'resources/js/guests.js',
                'resources/js/invitations.js',
                'resources/js/officers.js',
                'resources/js/event.js',
                'resources/css/invitation.css',
                'resources/js/invitation.js',
                'resources/js/scanner.js',
            ],
            refresh: true,
            fonts: [
                bunny('Cormorant Garamond', {
                    weights: [400, 500, 600, 700],
                    styles: ['normal', 'italic'],
                    subsets: ['latin'],
                    variable: '--font-serif',
                    optimizedFallbacks: false,
                }),
                bunny('Jost', {
                    weights: [300, 400, 500, 600],
                    subsets: ['latin'],
                    variable: '--font-sans',
                    optimizedFallbacks: false,
                }),
            ],
        }),
        tailwindcss(),
    ],
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
