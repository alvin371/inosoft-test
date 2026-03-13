<script setup lang="ts">
import type { InspectionItem } from '@/types/inspection.types'

interface Props {
  items: InspectionItem[]
}

defineProps<Props>()
</script>

<template>
  <div class="space-y-4">
    <div
      v-if="items.length === 0"
      class="rounded-lg border border-dashed border-gray-300 px-6 py-8 text-center text-sm text-gray-500"
    >
      No items for this inspection
    </div>

    <div
      v-for="(item, itemIndex) in items"
      :key="`${item.inventory_item_id}-${itemIndex}`"
      class="rounded-lg border border-gray-200"
    >
      <div class="border-b border-gray-200 bg-gray-50 px-4 py-3">
        <p class="text-sm font-semibold text-gray-900">
          {{ item.inventory_item?.name ?? item.item_description_snapshot ?? item.inventory_item_id }}
        </p>
        <p v-if="item.inventory_item?.code" class="text-xs text-gray-500">
          {{ item.inventory_item.code }}
        </p>
      </div>

      <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
          <thead>
            <tr class="border-b border-gray-200 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
              <th class="px-4 py-3">Lot</th>
              <th class="px-4 py-3">Allocation</th>
              <th class="px-4 py-3">Owner</th>
              <th class="px-4 py-3">Condition</th>
              <th class="px-4 py-3">Avail Qty</th>
              <th class="px-4 py-3">Qty</th>
              <th class="px-4 py-3">Inspect Required?</th>
            </tr>
          </thead>
          <tbody>
            <tr
              v-for="lot in item.lots"
              :key="lot.id ?? `${lot.lot?.id}-${lot.allocation?.id}-${lot.owner?.id}-${lot.condition?.id}`"
              class="border-b border-gray-100 last:border-0"
            >
              <td class="px-4 py-3">{{ lot.lot?.name ?? '—' }}</td>
              <td class="px-4 py-3">{{ lot.allocation?.name ?? '—' }}</td>
              <td class="px-4 py-3">{{ lot.owner?.name ?? '—' }}</td>
              <td class="px-4 py-3">{{ lot.condition?.name ?? '—' }}</td>
              <td class="px-4 py-3">{{ lot.available_qty ?? '—' }}</td>
              <td class="px-4 py-3">{{ lot.qty_required }}</td>
              <td class="px-4 py-3">{{ lot.inspection_required ? 'Yes' : 'No' }}</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</template>
