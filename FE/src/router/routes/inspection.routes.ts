import type { RouteRecordRaw } from 'vue-router'

export const inspectionRoutes: RouteRecordRaw[] = [
  {
    path: '/inspections',
    name: 'inspection.list',
    component: () => import('@/features/inspections/views/InspectionListView.vue'),
    meta: { title: 'Inspections' },
  },
  {
    path: '/inspections/create',
    name: 'inspection.create',
    component: () => import('@/features/inspections/views/InspectionCreateView.vue'),
    meta: { title: 'New Inspection' },
  },
  {
    path: '/inspections/:id/edit',
    name: 'inspection.edit',
    component: () => import('@/features/inspections/views/InspectionEditView.vue'),
    meta: { title: 'Edit Inspection' },
  },
  {
    path: '/inspections/:id',
    name: 'inspection.detail',
    component: () => import('@/features/inspections/views/InspectionDetailView.vue'),
    meta: { title: 'Inspection Detail' },
  },
]
