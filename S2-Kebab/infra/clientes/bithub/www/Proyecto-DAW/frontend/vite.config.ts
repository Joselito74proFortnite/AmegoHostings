import { fileURLToPath, URL } from 'node:url'

import { defineConfig } from 'vite'
import vue from '@vitejs/plugin-vue'
import vueDevTools from 'vite-plugin-vue-devtools'

// https://vite.dev/config/
export default defineConfig({
  plugins: [
    vue(),
    vueDevTools(),
  ],
  resolve: {
    alias: {
      '@': fileURLToPath(new URL('./src', import.meta.url))
    },
  },
  server: {
    host: '0.0.0.0', // Permite conexiones externas al contenedor
    port: 5173,      // Aseguramos que use el puerto que mapeamos
    allowedHosts: [
      'bithub.amegohostings.es' // Autorizamos tu dominio
    ]
  }
})
