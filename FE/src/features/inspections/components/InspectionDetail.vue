<script setup lang="ts">
import BaseCard from '@/components/base/BaseCard.vue'
import InspectionStatusBadge from './InspectionStatusBadge.vue'
import { formatDate, formatDateTime } from '@/utils/date.util'
import type { InspectionDetail } from '@/types/inspection.types'

interface Props {
  inspection: InspectionDetail
}

defineProps<Props>()

function scopeItemLabel(item: NonNullable<InspectionDetail['scope_of_work']>['items'][number], index: number) {
  return item.description || `Step ${item.sort_order ?? index + 1}`
}
</script>

<template>
  <BaseCard :title="`Inspection ${inspection.request_no}`">
    <template #header>
      <InspectionStatusBadge :status="inspection.status" />
    </template>

    <dl class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-4">
      <div>
        <dt class="text-xs font-medium text-gray-500 uppercase">Location</dt>
        <dd class="mt-1 text-sm text-gray-900">{{ inspection.location?.name ?? '—' }}</dd>
      </div>
      <div>
        <dt class="text-xs font-medium text-gray-500 uppercase">Service Type</dt>
        <dd class="mt-1 text-sm text-gray-900">{{ inspection.service_type?.name ?? '—' }}</dd>
      </div>
      <div>
        <dt class="text-xs font-medium text-gray-500 uppercase">Scope of Work</dt>
        <dd class="mt-1 text-sm text-gray-900">{{ inspection.scope_of_work?.name ?? '—' }}</dd>
      </div>
      <div>
        <dt class="text-xs font-medium text-gray-500 uppercase">Customer</dt>
        <dd class="mt-1 text-sm text-gray-900">{{ inspection.customer?.name ?? '—' }}</dd>
      </div>
      <div>
        <dt class="text-xs font-medium text-gray-500 uppercase">Charge to Customer</dt>
        <dd class="mt-1 text-sm text-gray-900">{{ inspection.charge_to_customer ? 'Yes' : 'No' }}</dd>
      </div>
      <div>
        <dt class="text-xs font-medium text-gray-500 uppercase">Related To</dt>
        <dd class="mt-1 text-sm text-gray-900">{{ inspection.related_to?.reference_no ?? '—' }}</dd>
      </div>
      <div>
        <dt class="text-xs font-medium text-gray-500 uppercase">DC Code</dt>
        <dd class="mt-1 text-sm text-gray-900">{{ inspection.dc_code ?? '—' }}</dd>
      </div>
      <div>
        <dt class="text-xs font-medium text-gray-500 uppercase">Est. Completion Date</dt>
        <dd class="mt-1 text-sm text-gray-900">{{ formatDate(inspection.estimated_completion_date) }}</dd>
      </div>
      <div>
        <dt class="text-xs font-medium text-gray-500 uppercase">Submitted At</dt>
        <dd class="mt-1 text-sm text-gray-900">{{ formatDateTime(inspection.submitted_at) }}</dd>
      </div>
      <div>
        <dt class="text-xs font-medium text-gray-500 uppercase">Completed At</dt>
        <dd class="mt-1 text-sm text-gray-900">{{ formatDateTime(inspection.completed_at) }}</dd>
      </div>
      <div class="col-span-2">
        <dt class="text-xs font-medium text-gray-500 uppercase">Note to Yard</dt>
        <dd class="mt-1 text-sm text-gray-900">{{ inspection.note_to_yard ?? '—' }}</dd>
      </div>
      <div v-if="inspection.scope_of_work?.items?.length" class="col-span-2">
        <dt class="text-xs font-medium text-gray-500 uppercase">Scope Included</dt>
        <dd class="mt-2 space-y-1 text-sm text-gray-900">
          <div v-for="(item, index) in inspection.scope_of_work.items" :key="item.id">
            {{ scopeItemLabel(item, index) }}
          </div>
        </dd>
      </div>
    </dl>
  </BaseCard>
</template>
