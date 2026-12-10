import {defineConfig} from 'vite';
import react from '@vitejs/plugin-react';

// The API (docker compose, http://localhost:8080) is proxied under /api, so the browser sees one origin: the
// HttpOnly session cookie stays first-party and no CORS is needed (or allowed). Inside the "web" compose profile
// VITE_API_PROXY points at the nginx container instead.
const apiTarget = process.env.VITE_API_PROXY ?? 'http://localhost:8080';

// Vite refuses unknown Host headers (DNS rebinding protection). localhost and IPs are always allowed; OrbStack on
// macOS also serves containers as <service>.<project>.orb.local (http://frontend.zentask.orb.local). Only
// local-only names belong here: a public domain would reopen the hole this check closes.
const allowedHosts = ['.orb.local', '.localhost'];

export default defineConfig({
  plugins: [
    react({
      babel: {
        plugins: ['babel-plugin-react-compiler'],
      },
    }),
  ],
  server: {
    port: 5173,
    strictPort: true,
    allowedHosts,
    proxy: {
      '/api': {target: apiTarget, changeOrigin: false},
    },
  },
  preview: {
    port: 4173,
    allowedHosts,
    proxy: {
      '/api': {target: apiTarget, changeOrigin: false},
    },
  },
  build: {
    outDir: 'build',
    rollupOptions: {
      output: {
        // Libraries change far less often than the app: separate chunks stay cached across releases.
        manualChunks(id) {
          if (!id.includes('node_modules')) {
            return undefined;
          }
          if (
            /[\\/]node_modules[\\/](@chakra-ui|@ark-ui|@zag-js|@emotion|@pandacss|@floating-ui)[\\/]/.test(
              id
            )
          ) {
            return 'ui';
          }
          if (/[\\/]node_modules[\\/](@reduxjs|redux|react-redux|reselect|immer)[\\/]/.test(id)) {
            return 'data';
          }
          return 'vendor';
        },
      },
    },
  },
});
