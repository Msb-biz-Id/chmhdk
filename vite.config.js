import { defineConfig } from 'vite';
import { resolve } from 'node:path';

export default defineConfig({
  base: '/assets/',
  publicDir: false,
  build: {
    outDir: 'public/assets',
    emptyOutDir: true,
    manifest: false,
    cssCodeSplit: false,
    rollupOptions: {
      input: {
        app: resolve('resources/js/app.js'),
      },
      output: {
        entryFileNames: 'js/app.js',
        chunkFileNames: 'js/[name]-[hash].js',
        assetFileNames: (assetInfo) => {
          const name = assetInfo.name || '';
          if (name.endsWith('.css')) return 'css/app.css';
          if (/\.(woff2?|ttf|eot|otf)$/i.test(name)) return 'fonts/[name][extname]';
          if (/\.(png|jpe?g|gif|svg|webp|ico)$/i.test(name)) return 'img/[name][extname]';
          return 'media/[name][extname]';
        },
      },
    },
  },
});
