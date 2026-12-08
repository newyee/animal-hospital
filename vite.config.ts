import { defineConfig } from 'vite'
import laravel from 'laravel-vite-plugin'
import vue from '@vitejs/plugin-vue'
import path from 'path'

export default defineConfig({
    plugins: [
        vue(),
        laravel({
            input: ['resources/ts/app.ts'],
            refresh: true,
        }),
    ],
    server: {
        host: true,
        port: 3001,
        // host: true binds 0.0.0.0 so the container is reachable, but
        // laravel-vite-plugin would then write that address into public/hot
        // as the browser-facing asset URL. Pin the host the browser sees.
        hmr: { host: 'localhost' },
    },
    resolve: {
        alias: {
            '@': path.resolve(__dirname, './resources/ts'),
        },
    },
})
