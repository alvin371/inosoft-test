<script setup lang="ts">
import { onMounted, ref, watch } from 'vue'
import BaseAsyncSelect from '@/components/base/BaseAsyncSelect.vue'
import { masterApi } from '@/api/modules/master.api'
import { inspectionApi } from '@/api/modules/inspection.api'
import type { MasterItem } from '@/types/master.types'
import type { InspectionFormItemValue, InspectionFormLotValue, OrderInformationOptionsParams } from '@/types/inspection.types'

interface Props {
  modelValue: InspectionFormItemValue[]
  locationId?: string | null
  disabled?: boolean
  error?: string
}

const props = withDefaults(defineProps<Props>(), {
  locationId: '',
  disabled: false,
  error: '',
})

const emit = defineEmits<{ 'update:modelValue': [value: InspectionFormItemValue[]] }>()

type OptionMap = Record<string, MasterItem[]>

const items = ref<InspectionFormItemValue[]>([])
const lotOptions = ref<OptionMap>({})
const allocationOptions = ref<OptionMap>({})
const ownerOptions = ref<OptionMap>({})
const conditionOptions = ref<OptionMap>({})

function cloneItems(value: InspectionFormItemValue[]): InspectionFormItemValue[] {
  return value.map((item, itemIndex) => ({
    inventory_item_id: item.inventory_item_id ?? '',
    remarks: item.remarks ?? null,
    sort_order: item.sort_order ?? itemIndex,
    lots: (item.lots ?? []).map((lot) => ({
      lot_id: lot.lot_id ?? null,
      allocation_id: lot.allocation_id ?? null,
      owner_id: lot.owner_id ?? null,
      condition_id: lot.condition_id ?? null,
      available_qty: lot.available_qty ?? null,
      qty_required: lot.qty_required ?? null,
      inspection_required: lot.inspection_required ?? true,
      remarks: lot.remarks ?? null,
    })),
  }))
}

function emitItems() {
  emit('update:modelValue', cloneItems(items.value))
}

function lotKey(itemIndex: number, lotIndex: number) {
  return `${itemIndex}-${lotIndex}`
}

function emptyLot(): InspectionFormLotValue {
  return {
    lot_id: null,
    allocation_id: null,
    owner_id: null,
    condition_id: null,
    available_qty: null,
    qty_required: null,
    inspection_required: true,
    remarks: null,
  }
}

function addItem() {
  items.value.push({
    inventory_item_id: '',
    remarks: null,
    sort_order: items.value.length,
    lots: [emptyLot()],
  })
  emitItems()
}

function removeItem(itemIndex: number) {
  items.value.splice(itemIndex, 1)
  emitItems()
}

function addLot(itemIndex: number) {
  items.value[itemIndex]?.lots.push(emptyLot())
  emitItems()
}

function removeLot(itemIndex: number, lotIndex: number) {
  items.value[itemIndex]?.lots.splice(lotIndex, 1)

  if (items.value[itemIndex]?.lots.length === 0) {
    items.value[itemIndex]?.lots.push(emptyLot())
  }

  emitItems()
}

async function searchInventoryItems(search: string): Promise<MasterItem[]> {
  const response = await masterApi.inventoryItems({ search })
  return response.items ?? []
}

function buildParams(
  itemIndex: number,
  lotIndex: number,
  field: OrderInformationOptionsParams['field'],
  search?: string,
): OrderInformationOptionsParams | null {
  const item = items.value[itemIndex]
  const lot = item?.lots?.[lotIndex]

  if (!item?.inventory_item_id || !props.locationId || !lot) {
    return null
  }

  return {
    field,
    search,
    location_id: props.locationId,
    inventory_item_id: item.inventory_item_id,
    lot_id: lot.lot_id ?? null,
    allocation_id: lot.allocation_id ?? null,
    owner_id: lot.owner_id ?? null,
    condition_id: lot.condition_id ?? null,
  }
}

async function searchOrderOptions(
  itemIndex: number,
  lotIndex: number,
  field: OrderInformationOptionsParams['field'],
  search = '',
): Promise<MasterItem[]> {
  const params = buildParams(itemIndex, lotIndex, field, search)

  if (!params) {
    return []
  }

  const response = await inspectionApi.orderInformationOptions(params)
  const key = lotKey(itemIndex, lotIndex)

  if (field === 'lot') {
    lotOptions.value[key] = response.items
  }

  if (field === 'allocation') {
    allocationOptions.value[key] = response.items
  }

  if (field === 'owner') {
    ownerOptions.value[key] = response.items
  }

  if (field === 'condition') {
    conditionOptions.value[key] = response.items
  }

  if (response.available_qty !== null && response.available_qty !== undefined) {
    items.value[itemIndex].lots[lotIndex].available_qty = response.available_qty
  }

  return response.items
}

async function refreshLotContext(itemIndex: number, lotIndex: number) {
  const item = items.value[itemIndex]
  const lot = item?.lots?.[lotIndex]

  if (!item?.inventory_item_id || !props.locationId || !lot) {
    const key = lotKey(itemIndex, lotIndex)
    lotOptions.value[key] = []
    allocationOptions.value[key] = []
    ownerOptions.value[key] = []
    conditionOptions.value[key] = []
    if (lot) {
      lot.available_qty = null
    }
    emitItems()
    return
  }

  const [lotsRes, allocationsRes, ownersRes, conditionsRes] = await Promise.all([
    inspectionApi.orderInformationOptions({ ...buildParams(itemIndex, lotIndex, 'lot')!, field: 'lot' }),
    inspectionApi.orderInformationOptions({ ...buildParams(itemIndex, lotIndex, 'allocation')!, field: 'allocation' }),
    inspectionApi.orderInformationOptions({ ...buildParams(itemIndex, lotIndex, 'owner')!, field: 'owner' }),
    inspectionApi.orderInformationOptions({ ...buildParams(itemIndex, lotIndex, 'condition')!, field: 'condition' }),
  ])

  const key = lotKey(itemIndex, lotIndex)
  lotOptions.value[key] = lotsRes.items
  allocationOptions.value[key] = allocationsRes.items
  ownerOptions.value[key] = ownersRes.items
  conditionOptions.value[key] = conditionsRes.items

  const resolvedQty = [lotsRes, allocationsRes, ownersRes, conditionsRes]
    .map((response) => response.available_qty)
    .find((value) => value !== null && value !== undefined) ?? null

  items.value[itemIndex].lots[lotIndex].available_qty = resolvedQty
  emitItems()
}

function updateInventoryItem(itemIndex: number, value: string | null) {
  const item = items.value[itemIndex]

  if (!item) {
    return
  }

  item.inventory_item_id = value ?? ''
  item.lots = [emptyLot()]
  emitItems()
  void refreshLotContext(itemIndex, 0)
}

function updateLotField(
  itemIndex: number,
  lotIndex: number,
  field: keyof Pick<InspectionFormLotValue, 'lot_id' | 'allocation_id' | 'owner_id' | 'condition_id'>,
  value: string | null,
) {
  const lot = items.value[itemIndex]?.lots?.[lotIndex]

  if (!lot) {
    return
  }

  lot[field] = value
  emitItems()
  void refreshLotContext(itemIndex, lotIndex)
}

watch(
  () => props.modelValue,
  (value) => {
    items.value = cloneItems(value ?? [])
  },
  { immediate: true, deep: true },
)

watch(
  () => props.locationId,
  () => {
    items.value.forEach((item, itemIndex) => {
      item.lots.forEach((_, lotIndex) => {
        void refreshLotContext(itemIndex, lotIndex)
      })
    })
  },
)

onMounted(() => {
  items.value.forEach((item, itemIndex) => {
    item.lots.forEach((_, lotIndex) => {
      void refreshLotContext(itemIndex, lotIndex)
    })
  })
})

defineExpose({ addItem })
</script>

<template>
  <div class="space-y-4">
    <div
      v-if="items.length === 0"
      class="rounded-lg border border-dashed border-gray-300 px-6 py-8 text-center text-sm text-gray-500"
    >
      No items added. Click "Add Item" to begin.
    </div>

    <div
      v-for="(item, itemIndex) in items"
      :key="`inspection-item-${itemIndex}`"
      class="rounded-lg border border-gray-200 bg-gray-50/50 p-4"
    >
      <div class="mb-4 flex items-start justify-between gap-3">
        <div class="grid flex-1 grid-cols-1 gap-4 md:grid-cols-[minmax(0,2fr)_auto]">
          <BaseAsyncSelect
            :model-value="item.inventory_item_id"
            :disabled="disabled"
            label="Item Description"
            placeholder="Select item"
            :load-options="searchInventoryItems"
            @update:model-value="updateInventoryItem(itemIndex, $event)"
          />
          <div class="flex items-end">
            <button
              type="button"
              class="inline-flex items-center gap-1 rounded-md border border-gray-300 bg-white px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50"
              @click="addLot(itemIndex)"
            >
              <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
              </svg>
              Add Lot
            </button>
          </div>
        </div>

        <button
          type="button"
          class="mt-7 text-sm text-red-600 hover:text-red-700"
          @click="removeItem(itemIndex)"
        >
          Remove Item
        </button>
      </div>

      <div class="space-y-4">
        <div
          v-for="(lot, lotIndex) in item.lots"
          :key="lotKey(itemIndex, lotIndex)"
          class="rounded-md border border-gray-200 bg-white p-4"
        >
          <div class="mb-3 flex items-center justify-between">
            <p class="text-sm font-semibold text-gray-800">Lot {{ lotIndex + 1 }}</p>
            <button
              type="button"
              class="text-sm text-gray-500 hover:text-red-600"
              @click="removeLot(itemIndex, lotIndex)"
            >
              Remove Lot
            </button>
          </div>

          <div class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-6">
            <BaseAsyncSelect
              :model-value="lot.lot_id ?? null"
              :options="lotOptions[lotKey(itemIndex, lotIndex)] ?? []"
              :disabled="disabled || !item.inventory_item_id || !locationId"
              label="Lot Selection"
              placeholder="Select lot"
              :load-options="(search) => searchOrderOptions(itemIndex, lotIndex, 'lot', search)"
              @update:model-value="updateLotField(itemIndex, lotIndex, 'lot_id', $event)"
            />

            <BaseAsyncSelect
              :model-value="lot.allocation_id ?? null"
              :options="allocationOptions[lotKey(itemIndex, lotIndex)] ?? []"
              :disabled="disabled || !item.inventory_item_id || !locationId"
              label="Allocation"
              placeholder="Select allocation"
              :load-options="(search) => searchOrderOptions(itemIndex, lotIndex, 'allocation', search)"
              @update:model-value="updateLotField(itemIndex, lotIndex, 'allocation_id', $event)"
            />

            <BaseAsyncSelect
              :model-value="lot.owner_id ?? null"
              :options="ownerOptions[lotKey(itemIndex, lotIndex)] ?? []"
              :disabled="disabled || !item.inventory_item_id || !locationId"
              label="Owner"
              placeholder="Select owner"
              :load-options="(search) => searchOrderOptions(itemIndex, lotIndex, 'owner', search)"
              @update:model-value="updateLotField(itemIndex, lotIndex, 'owner_id', $event)"
            />

            <BaseAsyncSelect
              :model-value="lot.condition_id ?? null"
              :options="conditionOptions[lotKey(itemIndex, lotIndex)] ?? []"
              :disabled="disabled || !item.inventory_item_id || !locationId"
              label="Condition"
              placeholder="Select condition"
              :load-options="(search) => searchOrderOptions(itemIndex, lotIndex, 'condition', search)"
              @update:model-value="updateLotField(itemIndex, lotIndex, 'condition_id', $event)"
            />

            <div class="flex flex-col gap-1">
              <label class="text-sm font-medium text-gray-700">Avail Qty</label>
              <div class="flex min-h-10 items-center rounded-md border border-gray-200 bg-gray-50 px-3 text-sm text-gray-700">
                {{ lot.available_qty ?? '—' }}
              </div>
            </div>

            <div class="flex flex-col gap-1">
              <label class="text-sm font-medium text-gray-700">Qty</label>
              <input
                :value="lot.qty_required ?? ''"
                type="number"
                min="1"
                class="block min-h-10 w-full rounded-md border border-gray-300 px-3 py-2 text-sm shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500"
                @input="lot.qty_required = Number(($event.target as HTMLInputElement).value) || null; emitItems()"
              />
            </div>
          </div>

          <div class="mt-4 flex items-center gap-3">
            <input
              :checked="lot.inspection_required"
              type="checkbox"
              class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500"
              @change="lot.inspection_required = ($event.target as HTMLInputElement).checked; emitItems()"
            />
            <span class="text-sm text-gray-700">Inspect Required?</span>
          </div>
        </div>
      </div>
    </div>

    <p v-if="error" class="text-xs text-red-600">{{ error }}</p>
  </div>
</template>
