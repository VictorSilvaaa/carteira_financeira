import { createApp } from 'vue'
import App from './App.vue'
import router from './router'
import { createVuetify } from 'vuetify'
import 'vuetify/styles'
import '@mdi/font/css/materialdesignicons.css'
import { createPinia } from 'pinia'
import './style.css'

const vuetify = createVuetify({
  theme: {
    defaultTheme: 'walletTheme',
    themes: {
      walletTheme: {
        dark: false,
        colors: {
          primary: '#1B8F5A',
          secondary: '#0C6B47',
          accent: '#56C271',
          background: '#F4F8F6',
          surface: '#FFFFFF',
          info: '#2F9E62',
          warning: '#F6B73C',
          error: '#D64045'
        }
      }
    }
  }
})

const app = createApp(App)

app.use(createPinia())
app.use(router)
app.use(vuetify)
app.mount('#app')
