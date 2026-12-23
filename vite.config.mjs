import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import { svelte } from '@sveltejs/vite-plugin-svelte';

export default defineConfig({
    plugins: [
        {
            name: 'coffeeos-dev-entry-redirect',
            configureServer(server) {
                const applicationUrl = process.env.COFFEEOS_APP_URL || 'http://localhost:8000';

                server.middlewares.use((request, response, next) => {
                    if (request.url === '/' || request.url?.startsWith('/?')) {
                        response.statusCode = 302;
                        response.setHeader('Location', `${applicationUrl}/`);
                        response.end();
                        return;
                    }

                    next();
                });
            },
        },
        laravel({
            input: [
                'resources/sass/app.scss',
                'resources/js/app.js',
                'resources/js/app.css',
                'resources/js/coffeeos.js',
            ],
            refresh: true,
        }),
        svelte(),
    ],
});
