import { createApp } from 'vue'
import { createPinia } from 'pinia'
import PrimeVue from 'primevue/config'
import Aura from '@primeuix/themes/aura'
import { definePreset } from '@primeuix/themes'
import App from './App.vue'
import router from './router'
import './services'
import './assets/styles/main.css'

const ClientSpherePreset = definePreset(Aura, {
  semantic: {
    primary: {
      50: '#F0F5F2', 100: '#A7DCD2', 200: '#86C9BD', 300: '#55B2A5',
      400: '#23988D', 500: '#0F766E', 600: '#0D665F', 700: '#10534C',
      800: '#123B35', 900: '#102F2A', 950: '#0B211D'
    }
  }
})

createApp(App)
  .use(createPinia())
  .use(router)
  .use(PrimeVue, { theme: { preset: ClientSpherePreset, options: { darkModeSelector: false, cssLayer: { name: 'primevue', order: 'tailwind-base, primevue, tailwind-utilities' } } } })
  .mount('#app')
