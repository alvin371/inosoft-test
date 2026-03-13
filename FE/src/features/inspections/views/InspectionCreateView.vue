<script setup lang="ts">
import AppLayout from '@/components/layout/AppLayout.vue'
import InspectionForm from '../components/InspectionForm.vue'
import { useInspectionCreate } from '../composables/useInspectionCreate'
import type { CreateInspectionPayload, UpdateInspectionPayload } from '@/types/inspection.types'
import { useRouter } from 'vue-router'

const { isSubmitting, create } = useInspectionCreate()
const router = useRouter()

async function handleSubmit(payload: CreateInspectionPayload | UpdateInspectionPayload) {
  await create(payload as CreateInspectionPayload)
}

function handleCancel() {
  router.push({ name: 'inspection.list' })
}
</script>

<template>
  <AppLayout>
    <template #breadcrumb>
      <div class="flex items-center gap-2 text-sm">
        <RouterLink to="/inspections" class="text-gray-500 hover:text-gray-700">Inspections</RouterLink>
        <span class="text-gray-400">/</span>
        <span class="text-gray-900 font-medium">New Inspection</span>
      </div>
    </template>

    <div class="space-y-6">
      <!-- Page title -->
      <div class="flex items-start justify-between">
        <div>
          <h1 class="text-2xl font-bold text-gray-900">Create Yard Services</h1>
          <p class="mt-1 text-sm text-gray-500">Set up a new inspection or maintenance request for inventory items.</p>
        </div>
        <button
          type="button"
          class="inline-flex items-center gap-1.5 px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50 transition-colors focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
        >
          <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
          </svg>
          Create new SOW
        </button>
      </div>

      <InspectionForm
        :loading="isSubmitting"
        mode="create"
        @submit="handleSubmit"
        @cancel="handleCancel"
      />
    </div>
  </AppLayout>
</template>
