import { process } from "std-env";

export default defineNuxtConfig({
  app: {
    head: {
      htmlAttrs: { lang: 'ru' },
      title: '8512кв',
    }
  },
  compatibilityDate: '2025-07-15',
  runtimeConfig: {
    public: {
      apiBase: process.env.API_BASE_URL,
    }
  },
  routeRules: {
    '/informatics/**': { ssr: false },
    '/**': { ssr: true },
  },
  modules: [
    '@nuxt/eslint',
  ],
  devtools: {
    enabled: true,
    timeline: {
      enabled: true,
    },
  },
  devServer: {
    port: 3000,
  },
  typescript: {
    typeCheck: true,
  },
  css: [
    '@/assets/scss/global.scss',
  ],
  vite: {
    css: {
      preprocessorOptions: {
        scss: {
          additionalData: `
            @use "@/assets/scss/variables.scss" as *;
            @use "@/assets/scss/mixins.scss" as *;
          `
        },
      },
    },
  },
})