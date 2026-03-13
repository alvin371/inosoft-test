<script setup lang="ts">
import { computed, onMounted } from 'vue'
import { useRoute } from 'vue-router'
import AppLayout from '@/components/layout/AppLayout.vue'
import InspectionForm from '../components/InspectionForm.vue'
import { useInspectionEdit } from '../composables/useInspectionEdit'
import type { UpdateInspectionPayload } from '@/types/inspection.types'

const route = useRoute()
const id = route.params.id as string

const { detail, isLoading, isSubmitting, fetchDetail, update } = useInspectionEdit(id)

onMounted(() => fetchDetail())

const initialValues = computed(() => {
  if (!detail.value) return undefined
  return {
    service_type_id: detail.value.service_type?.id ?? '',
    scope_of_work_id: detail.value.scope_of_work?.id ?? null,
    location_id: detail.value.location?.id ?? '',
    related_to_id: detail.value.related_to?.id ?? null,
    charge_to_customer: detail.value.charge_to_customer ?? false,
    customer_id: detail.value.customer?.id ?? null,
    dc_code: detail.value.dc_code ?? null,
    estimated_completion_date: detail.value.estimated_completion_date ?? null,
    note_to_yard: detail.value.note_to_yard ?? null,
    items: detail.value.items.map((item) => ({
      inventory_item_id: item.inventory_item_id,
      remarks: null,
      sort_order: item.sort_order ?? null,
      lots: item.lots.map((lot) => ({
        lot_id: lot.lot?.id ?? null,
        allocation_id: lot.allocation?.id ?? null,
        owner_id: lot.owner?.id ?? null,
        condition_id: lot.condition?.id ?? null,
        available_qty: lot.available_qty ?? null,
        qty_required: lot.qty_required,
        inspection_required: lot.inspection_required ?? true,
        remarks: lot.remarks ?? null,
      })),
    })),
  }
})

async function handleSubmit(payload: UpdateInspectionPayload) {
  await update(payload)
}

function handleCancel() {
  history.back()
}
</script>

<template>
  <AppLayout>
    <template #breadcrumb>
      <div class="flex items-center gap-2 text-sm">
        <RouterLink to="/inspections" class="text-gray-500 hover:text-gray-700">Inspections</RouterLink>
        <span class="text-gray-400">/</span>
        <RouterLink
          :to="`/inspections/${id}`"
          class="text-gray-500 hover:text-gray-700"
        >
          {{ detail?.request_no ?? id }}
        </RouterLink>
        <span class="text-gray-400">/</span>
        <span class="text-gray-900 font-medium">Edit</span>
      </div>
    </template>

    <div v-if="isLoading && !detail" class="flex justify-center py-12">
      <div class="animate-spin h-6 w-6 border-2 border-blue-600 border-t-transparent rounded-full" />
    </div>

    <div v-else class="space-y-6">
      <!-- Page title -->
      <div>
        <h1 class="text-2xl font-bold text-gray-900">Edit Yard Services</h1>
        <p class="mt-1 text-sm text-gray-500">
          Update inspection request {{ detail?.request_no }}.
        </p>
      </div>

      <InspectionForm
        :loading="isSubmitting"
        :initial-values="initialValues"
        mode="edit"
        @submit="(payload) => handleSubmit(payload as UpdateInspectionPayload)"
        @cancel="handleCancel"
      />
    </div>
  </AppLayout>
</template>
