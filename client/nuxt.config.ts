// https://nuxt.com/docs/api/configuration/nuxt-config
export default defineNuxtConfig({
  compatibilityDate: '2025-07-15',
  devtools: { enabled: true },
  modules: ['@nuxtjs/tailwindcss'],
  tailwindcss: {
    exposeConfig: true,
  },
  runtimeConfig: {
    public: {
      backendApi: 'http://localhost:8000',
      xenditPublicKey: ''
    }
  },
  routeRules: {
    '/api/**': {
      proxy: 'http://localhost:8000/api/**'
    }
  },
  app: {
    head: {
      script: [
        {
          src: 'https://js.xendit.co/v1/xendit.min.js',
          defer: true
        }
      ]
    }
  },

  vite: {
    server: {
      allowedHosts: [
        'https://moodiest-postolivary-freida.ngrok-free.dev'
      ]
    }
  },
})
