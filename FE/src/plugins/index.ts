import type { App } from 'vue'
import { VueQueryPlugin } from '@tanstack/vue-query'
import store from '@/store'
import router from '@/router'
import Toast from 'vue-toastification'
import { queryClient } from '@/query/client'
import 'vue-toastification/dist/index.css'

const toastOptions = {
  timeout: 4000,
  closeOnClick: true,
  pauseOnHover: true,
}

export function registerPlugins(app: App): void {
  app.use(VueQueryPlugin, { queryClient })
  app.use(store)
  app.use(router)
  app.use(Toast, toastOptions)
}
