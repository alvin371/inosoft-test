<script setup lang="ts">
import { onBeforeUnmount, onMounted, ref } from 'vue'
import InspectionStatusBadge from './InspectionStatusBadge.vue'
import { formatDate } from '@/utils/date.util'
import type { InspectionListItem, InspectionDetail, InspectionItemResult } from '@/types/inspection.types'
import { canTransitionTo, isEditable } from '@/utils/workflow.util'

interface Props {
  items: InspectionListItem[]
  expandedRows: Set<string>
  loadingRows: Set<string>
  rowDetails: Record<string, InspectionDetail>
  actionLoading?: boolean
}

defineProps<Props>()

const emit = defineEmits<{
  'toggle-row': [item: InspectionListItem]
  'row-click': [item: InspectionListItem]
  'see-detail': [item: InspectionListItem]
  'submit-review': [item: InspectionListItem]
  edit: [item: InspectionListItem]
}>()

const openMenuId = ref<string | null>(null)
const menuRefs = ref<Record<string, HTMLElement | null>>({})

function setMenuRef(id: string, element: Element | null) {
  menuRefs.value[id] = element instanceof HTMLElement ? element : null
}

function toggleMenu(id: string) {
  openMenuId.value = openMenuId.value === id ? null : id
}

function closeMenu() {
  openMenuId.value = null
}

function handleDocumentClick(event: MouseEvent) {
  if (!openMenuId.value) return

  const menuElement = menuRefs.value[openMenuId.value]
  const target = event.target
  if (menuElement && target instanceof Node && !menuElement.contains(target)) {
    closeMenu()
  }
}

function handleEscape(event: KeyboardEvent) {
  if (event.key === 'Escape') {
    closeMenu()
  }
}

function canSubmit(item: InspectionListItem) {
  return canTransitionTo(item.status, 'for_review')
}

function canEdit(item: InspectionListItem) {
  return isEditable(item.status)
}

function handleAction(action: 'see-detail' | 'submit-review' | 'edit', item: InspectionListItem) {
  if (action === 'submit-review' && !canSubmit(item)) return
  if (action === 'edit' && !canEdit(item)) return

  emit(action, item)
  closeMenu()
}

function calcProgress(results?: InspectionItemResult[]): number {
  if (!results || results.length === 0) return 0
  const nonPending = results.filter((r) => r.status !== 'pending').length
  return Math.round((nonPending / results.length) * 100)
}

onMounted(() => {
  document.addEventListener('click', handleDocumentClick)
  document.addEventListener('keydown', handleEscape)
})

onBeforeUnmount(() => {
  document.removeEventListener('click', handleDocumentClick)
  document.removeEventListener('keydown', handleEscape)
})
</script>

<template>
  <div class="overflow-x-auto">
    <table class="w-full text-sm text-left">
      <thead class="text-xs font-semibold text-gray-500 uppercase bg-gray-50 border-b border-gray-200">
        <tr>
          <th class="w-10"></th>
          <th class="px-4 py-3 whitespace-nowrap">Request No.</th>
          <th class="px-4 py-3 whitespace-nowrap">Location</th>
          <th class="px-4 py-3 whitespace-nowrap">Scope of Work</th>
          <th class="px-4 py-3 whitespace-nowrap">Type</th>
          <th class="px-4 py-3 whitespace-nowrap">Submitted</th>
          <th class="px-4 py-3 whitespace-nowrap">ECD</th>
          <th class="px-4 py-3 whitespace-nowrap">Related To</th>
          <th class="px-4 py-3 whitespace-nowrap">3rd Party</th>
          <th class="px-4 py-3 whitespace-nowrap">Status</th>
          <th class="w-10"></th>
        </tr>
      </thead>
      <tbody>
        <template v-for="item in items" :key="item.id">
          <!-- Parent row -->
          <tr
            class="border-b border-gray-100 hover:bg-gray-50 cursor-pointer transition-colors"
            @click="$emit('row-click', item)"
          >
            <td class="pl-3 py-3">
              <button
                class="p-1 rounded hover:bg-gray-200"
                @click.stop="$emit('toggle-row', item)"
              >
                <svg
                  xmlns="http://www.w3.org/2000/svg"
                  class="h-4 w-4 text-gray-500 transition-transform duration-200"
                  :class="{ 'rotate-180': expandedRows.has(item.id) }"
                  fill="none"
                  viewBox="0 0 24 24"
                  stroke="currentColor"
                  stroke-width="2"
                >
                  <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                </svg>
              </button>
            </td>
            <td class="px-4 py-3 font-semibold text-gray-900 whitespace-nowrap">
              {{ item.request_no }}
            </td>
            <td class="px-4 py-3 text-gray-600 whitespace-nowrap">
              {{ item.location?.name ?? '—' }}
            </td>
            <td class="px-4 py-3 text-gray-600">
              {{ item.scope_of_work?.name ?? '—' }}
            </td>
            <td class="px-4 py-3">
              <span
                v-if="item.service_type"
                class="inline-block px-2 py-0.5 text-xs font-semibold uppercase bg-gray-800 text-white rounded"
              >
                {{ item.service_type.name }}
              </span>
              <span v-else class="text-gray-400">—</span>
            </td>
            <td class="px-4 py-3 text-gray-600 whitespace-nowrap">
              {{ formatDate(item.date_submitted) }}
            </td>
            <td class="px-4 py-3 text-gray-600 whitespace-nowrap">
              {{ formatDate(item.estimated_completion_date) }}
            </td>
            <td class="px-4 py-3 text-gray-600 whitespace-nowrap">
              {{ item.related_to?.reference_no ?? '—' }}
            </td>
            <td class="px-4 py-3 text-gray-400">—</td>
            <td class="px-4 py-3">
              <InspectionStatusBadge :status="item.status" />
            </td>
            <td class="pr-3 py-3">
              <div
                class="relative flex justify-end"
                :ref="(el) => setMenuRef(item.id, el)"
              >
                <button
                  type="button"
                  class="p-1 rounded hover:bg-gray-200 text-gray-500 text-base leading-none"
                  aria-label="Open row actions"
                  :aria-expanded="openMenuId === item.id"
                  @click.stop="toggleMenu(item.id)"
                >
                  ⋮
                </button>

                <div
                  v-if="openMenuId === item.id"
                  class="absolute right-0 top-full z-10 mt-1 w-44 overflow-hidden rounded-lg border border-gray-200 bg-white shadow-lg"
                  @click.stop
                >
                  <button
                    type="button"
                    class="flex w-full items-center px-3 py-2 text-left text-sm text-gray-700 transition-colors hover:bg-gray-50"
                    @click.stop="handleAction('see-detail', item)"
                  >
                    See Detail
                  </button>
                  <button
                    type="button"
                    class="flex w-full items-center px-3 py-2 text-left text-sm transition-colors"
                    :class="
                      canSubmit(item) && !actionLoading
                        ? 'text-gray-700 hover:bg-gray-50'
                        : 'cursor-not-allowed text-gray-400'
                    "
                    :disabled="!canSubmit(item) || actionLoading"
                    @click.stop="handleAction('submit-review', item)"
                  >
                    Submit for Review
                  </button>
                  <button
                    type="button"
                    class="flex w-full items-center px-3 py-2 text-left text-sm transition-colors"
                    :class="
                      canEdit(item)
                        ? 'text-gray-700 hover:bg-gray-50'
                        : 'cursor-not-allowed text-gray-400'
                    "
                    :disabled="!canEdit(item)"
                    @click.stop="handleAction('edit', item)"
                  >
                    Edit
                  </button>
                </div>
              </div>
            </td>
          </tr>

          <!-- Accordion child row -->
          <tr v-if="expandedRows.has(item.id)" class="bg-gray-50">
            <td :colspan="11" class="px-8 py-4">
              <!-- Loading spinner -->
              <div v-if="loadingRows.has(item.id)" class="flex justify-center py-4">
                <svg
                  class="animate-spin h-5 w-5 text-teal-600"
                  xmlns="http://www.w3.org/2000/svg"
                  fill="none"
                  viewBox="0 0 24 24"
                >
                  <circle
                    class="opacity-25"
                    cx="12"
                    cy="12"
                    r="10"
                    stroke="currentColor"
                    stroke-width="4"
                  />
                  <path
                    class="opacity-75"
                    fill="currentColor"
                    d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"
                  />
                </svg>
              </div>

              <!-- Sub-table -->
              <table v-else-if="rowDetails[item.id]" class="w-full text-sm">
                <thead>
                  <tr class="text-xs font-semibold text-gray-500 uppercase">
                    <th class="pb-2 pr-6 text-left">Item Description</th>
                    <th class="pb-2 pr-6 text-left">Ownership</th>
                    <th class="pb-2 pr-6 text-left">Lot No.</th>
                    <th class="pb-2 pr-6 text-left">Qty</th>
                    <th class="pb-2 text-left">Progress</th>
                  </tr>
                </thead>
                <tbody>
                  <template v-for="subItem in rowDetails[item.id].items" :key="subItem.inventory_item_id">
                    <tr
                      v-for="lot in subItem.lots"
                      :key="lot.id ?? `${subItem.inventory_item_id}-${lot.lot?.id}`"
                      class="border-t border-gray-200"
                    >
                    <td class="py-2 pr-6 text-gray-700">
                      {{ subItem.inventory_item?.name ?? '—' }}
                    </td>
                    <td class="py-2 pr-6 text-gray-600">
                      {{ lot.owner?.name ?? rowDetails[item.id].customer?.name ?? '—' }}
                    </td>
                    <td class="py-2 pr-6 text-gray-600">
                      {{ lot.lot?.name ?? '—' }}
                    </td>
                    <td class="py-2 pr-6 text-gray-600">
                      {{ lot.qty_required }}
                    </td>
                    <td class="py-2 text-gray-600">
                      {{ calcProgress(lot.results) }}%
                    </td>
                    </tr>
                  </template>
                  <tr v-if="!rowDetails[item.id].items?.length">
                    <td colspan="5" class="py-3 text-center text-gray-400 text-sm">No items</td>
                  </tr>
                </tbody>
              </table>

              <div v-else class="text-center text-gray-400 text-sm py-3">No details available</div>
            </td>
          </tr>
        </template>
      </tbody>
    </table>
  </div>
</template>
