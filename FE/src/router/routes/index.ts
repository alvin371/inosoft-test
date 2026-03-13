import type { RouteRecordRaw } from 'vue-router'
import { inspectionRoutes } from './inspection.routes'

export const routes: RouteRecordRaw[] = [
  {
    path: '/',
    redirect: '/inspections',
  },
  ...inspectionRoutes,
]
