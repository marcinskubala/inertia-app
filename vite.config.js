import { defineConfig } from 'vite'
import vue from '@vitejs/plugin-vue'
import inertia from "@inertiajs/vite"
import path from 'path'

// https://vite.dev/config/
export default defineConfig({
    plugins: [
        inertia({
            ssr: {
                entry: 'frontend/app.js',
                sourcemap: false,
            }
        }),
        vue()
    ],
    build: {
        // generate .vite/manifest.json in outDir
        manifest: true,
        rolldownOptions: {
            input: [
                'frontend/app.js',
            ]
        },
        outDir: "assets/build/spa",
        copyPublicDir: false,
    },
    resolve: {
        alias: {
            '@': path.resolve(import.meta.dirname, './frontend'),
        },
    },
    server: {
        host: true,
        port: 5173,
        allowedHosts: ['vite']
    }
})
