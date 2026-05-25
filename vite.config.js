import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import vue from '@vitejs/plugin-vue';
import { VitePWA } from 'vite-plugin-pwa';

export default defineConfig({
    plugins: [
        laravel({
            input: 'resources/js/app.ts',
            refresh: true,
        }),
        vue({
            template: {
                transformAssetUrls: {
                    base: null,
                    includeAbsolute: false,
                },
            },
        }),
        // ──────────────────────────────────────────────────────────
        // PWA OUKALAI — Service Worker auto-généré (Workbox)
        // ──────────────────────────────────────────────────────────
        VitePWA({
            registerType: 'autoUpdate',
            injectRegister: 'auto',
            includeAssets: ['favicon.ico', 'robots.txt', 'icons/*.png'],
            manifest: {
                name: 'OUKALAI — Gestion d\'associations',
                short_name: 'OUKALAI',
                description: 'Gérez votre association MUDEV, club ou mutuelle en Côte d\'Ivoire',
                theme_color: '#F97316',
                background_color: '#0F172A',
                display: 'standalone',
                orientation: 'portrait',
                scope: '/',
                start_url: '/member/dashboard',
                lang: 'fr-FR',
                icons: [
                    { src: '/icons/icon-192.png', sizes: '192x192', type: 'image/png' },
                    { src: '/icons/icon-512.png', sizes: '512x512', type: 'image/png' },
                    { src: '/icons/icon-512.png', sizes: '512x512', type: 'image/png', purpose: 'maskable' },
                ],
            },
            workbox: {
                globPatterns: ['**/*.{js,css,html,ico,png,svg,woff2}'],
                runtimeCaching: [
                    {
                        // API / pages Inertia : NetworkFirst (essayer le réseau, fallback cache)
                        urlPattern: ({ request, url }) => request.mode === 'navigate' || url.pathname.startsWith('/member/'),
                        handler: 'NetworkFirst',
                        options: {
                            cacheName: 'oukalai-pages',
                            networkTimeoutSeconds: 4,
                            expiration: { maxEntries: 50, maxAgeSeconds: 60 * 60 * 24 },
                        },
                    },
                    {
                        // Images : CacheFirst
                        urlPattern: ({ request }) => request.destination === 'image',
                        handler: 'CacheFirst',
                        options: {
                            cacheName: 'oukalai-images',
                            expiration: { maxEntries: 100, maxAgeSeconds: 60 * 60 * 24 * 30 },
                        },
                    },
                ],
            },
            devOptions: {
                enabled: false, // PWA désactivée en dev pour éviter les soucis de cache
            },
        }),
    ],
});
