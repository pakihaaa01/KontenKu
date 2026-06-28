import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig(({ command, mode, ssrBuild }) => {
    return {
        plugins: [
            laravel({
                input: [
                    'resources/css/app.css',
                    'resources/js/app.js',
                ],
                refresh: true,
            }),
            tailwindcss(),
        ],
        server: {
            host: true, // Allow external connections
            port: 5173,
            strictPort: false,
            // Allow connections from ngrok
            hmr: {
                host: 'localhost',
                port: 5173,
            },
        },
        build: {
            outDir: 'public/build',
            sourcemap: mode !== 'production',
        },
        define: {
            // Define global constants for environment detection
            __NGROK__: false,
        },
    };
});
