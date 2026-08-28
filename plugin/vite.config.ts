import { defineConfig } from 'vite';
import react from '@vitejs/plugin-react';
import { resolve } from 'node:path';

export default defineConfig({
  plugins: [react()],
  // Lib/IIFE builds do not always shim Node globals; React checks process.env.NODE_ENV.
  define: {
    'process.env.NODE_ENV': JSON.stringify('production'),
  },
  build: {
    outDir: 'assets',
    emptyOutDir: true,
    sourcemap: false,
    lib: {
      entry: resolve(__dirname, 'src/frontend/index.tsx'),
      name: 'PhoenixFrameVisualiser',
      formats: ['iife'],
      fileName: () => 'visualiser.js',
    },
    rollupOptions: {
      output: {
        assetFileNames: (assetInfo) => {
          const name = assetInfo.name ?? '';
          if (name.endsWith('.css')) {
            return 'visualiser.css';
          }
          return '[name][extname]';
        },
      },
    },
  },
});
