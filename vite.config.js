import { defineConfig } from 'vite';
import path from 'path';
import basicSsl from '@vitejs/plugin-basic-ssl';

export default defineConfig({
  root: './',
  plugins: [basicSsl()],
  
  build: {
    outDir: 'dist',
    emptyOutDir: true,
    manifest: 'manifest.json', // Place manifest at root of dist
    
    // CSS optimization
    cssCodeSplit: false, // Keep all CSS in single file
    minify: 'terser',
    
    rollupOptions: {
      input: {
        carousel: path.resolve(__dirname, 'src/js/carousel.js'),
      },
      output: {
        entryFileNames: '[name]-[hash].js',
        chunkFileNames: '[name]-[hash].js',
        assetFileNames: '[name]-[hash][extname]',
      },
    },
    
    // Limit chunk size checks
    chunkSizeWarningLimit: 500,
  },
  
  server: {
    port: 5173,
    host: '0.0.0.0', // Listen on all interfaces
    strictPort: false, // Allow fallback to next available port
    middlewareMode: false,
    
    // CORS headers for WordPress origin
    headers: {
      'Access-Control-Allow-Origin': '*',
      'Access-Control-Allow-Methods': 'GET, HEAD, PUT, PATCH, POST, DELETE',
      'Access-Control-Allow-Headers': 'Content-Type, Authorization',
    },
    
    https: true,
    hmr: {
      // Use secure WebSocket for HMR (HTTPS dev server)
      protocol: 'wss',
      host: 'codegear-task.local',
      port: 5173,
      timeout: 5000,
    },
  },
});
