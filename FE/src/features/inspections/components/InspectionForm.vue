<script setup lang="ts">
import { computed, ref, watch } from 'vue'
import { useForm } from 'vee-validate'
import BaseAsyncSelect from '@/components/base/BaseAsyncSelect.vue'
import BaseInput from '@/components/base/BaseInput.vue'
import BaseTextarea from '@/components/base/BaseTextarea.vue'
import BaseButton from '@/components/base/BaseButton.vue'
import BaseCard from '@/components/base/BaseCard.vue'
import InspectionItemsForm from './InspectionItemsForm.vue'
import { inspectionCreateSchema } from '../schemas/inspection-create.schema'
import { masterApi } from '@/api/modules/master.api'
import { inspectionApi } from '@/api/modules/inspection.api'
import type { ScopeOfWorkDetail } from '@/types/master.types'
import type {
  CreateInspectionPayload,
  InspectionFormItemValue,
  UpdateInspectionPayload,
} from '@/types/inspection.types'

interface FormInitialValues {
  service_type_id?: string
  scope_of_work_id?: string | null
  location_id?: string
  related_to_id?: string | null
  charge_to_customer?: boolean
  customer_id?: string | null
  dc_code?: string | null
  estimated_completion_date?: string | null
  note_to_yard?: string | null
  items?: InspectionFormItemValue[]
}

interface Props {
  loading?: boolean
  initialValues?: FormInitialValues
  mode?: 'create' | 'edit'
}

const props = withDefaults(defineProps<Props>(), {
  loading: false,
  mode: 'create',
})

const emit = defineEmits<{
  submit: [payload: CreateInspectionPayload | UpdateInspectionPayload, action: 'save_open' | 'submit']
  cancel: []
}>()

const itemsFormRef = ref<InstanceType<typeof InspectionItemsForm>>()
const orderItems = ref<InspectionFormItemValue[]>(props.initialValues?.items ?? [])
const scopeItems = ref<ScopeOfWorkDetail['items']>([])

const { handleSubmit, defineField, errors, setFieldValue, resetForm } = useForm({
  validationSchema: inspectionCreateSchema,
  initialValues: {
    service_type_id: props.initialValues?.service_type_id ?? '',
    location_id: props.initialValues?.location_id ?? '',
    related_to_id: props.initialValues?.related_to_id ?? '',
    action: 'save_open' as const,
    items: props.initialValues?.items ?? [],
    charge_to_customer: props.initialValues?.charge_to_customer ?? false,
    scope_of_work_id: props.initialValues?.scope_of_work_id ?? '',
    customer_id: props.initialValues?.customer_id ?? '',
    dc_code: props.initialValues?.dc_code ?? '',
    note_to_yard: props.initialValues?.note_to_yard ?? '',
    estimated_completion_date: props.initialValues?.estimated_completion_date ?? '',
    comment: '',
  },
})

const [serviceTypeId] = defineField('service_type_id')
const [locationId] = defineField('location_id')
const [scopeOfWorkId] = defineField('scope_of_work_id')
const [customerId] = defineField('customer_id')
const [noteToYard] = defineField('note_to_yard')
const [estimatedCompletionDate] = defineField('estimated_completion_date')
const [chargeToCustomer] = defineField('charge_to_customer')
const [relatedToId] = defineField('related_to_id')

const canSearchOrderInformation = computed(() => Boolean(locationId.value))

function scopeItemLabel(item: ScopeOfWorkDetail['items'][number], index: number) {
  return item.description || `Step ${item.sort_order ?? index + 1}`
}

function syncItems(items: InspectionFormItemValue[]) {
  orderItems.value = items
  setFieldValue('items', items)
}

async function loadScopeItems(scopeId: string | null | undefined) {
  if (!scopeId) {
    scopeItems.value = []
    return
  }

  try {
    const response = await masterApi.scopeOfWorkDetail(scopeId)
    scopeItems.value = response.data.items ?? []
  } catch {
    scopeItems.value = []
  }
}

function addItem() {
  itemsFormRef.value?.addItem()
}

async function searchServiceTypes(search: string) {
  const response = await masterApi.serviceTypes({ search })
  return response.items ?? []
}

async function searchLocations(search: string) {
  const response = await masterApi.locations({ search })
  return response.items ?? []
}

async function searchCustomers(search: string) {
  const response = await masterApi.customers({ search })
  return response.items ?? []
}

async function searchScopeOfWorks(search: string) {
  const response = await masterApi.scopeOfWorks({
    search,
    service_type_id: serviceTypeId.value || undefined,
  })
  return response.items ?? []
}

async function searchRelatedReferences(search: string) {
  const response = await inspectionApi.relatedToOptions({
    search,
    location_id: locationId.value || undefined,
  })
  return response.items ?? []
}

watch(
  () => props.initialValues,
  (newValues) => {
    if (!newValues) {
      return
    }

    syncItems(newValues.items ?? [])
    resetForm({
      values: {
        service_type_id: newValues.service_type_id ?? '',
        location_id: newValues.location_id ?? '',
        related_to_id: newValues.related_to_id ?? '',
        action: 'save_open',
        items: newValues.items ?? [],
        charge_to_customer: newValues.charge_to_customer ?? false,
        scope_of_work_id: newValues.scope_of_work_id ?? '',
        customer_id: newValues.customer_id ?? '',
        dc_code: newValues.dc_code ?? '',
        note_to_yard: newValues.note_to_yard ?? '',
        estimated_completion_date: newValues.estimated_completion_date ?? '',
        comment: '',
      },
    })

    void loadScopeItems(newValues.scope_of_work_id)
  },
  { immediate: true, deep: true },
)

watch(scopeOfWorkId, (value) => {
  void loadScopeItems(value)
})

watch(serviceTypeId, () => {
  scopeOfWorkId.value = ''
  scopeItems.value = []
})

watch(chargeToCustomer, (value) => {
  if (!value) {
    customerId.value = ''
  }
})

function onSubmit(action: 'save_open' | 'submit') {
  setFieldValue('action', action as never)
  setFieldValue('items', orderItems.value)

  handleSubmit((formValues) => {
    const payloadItems = orderItems.value.map((item, itemIndex) => ({
      inventory_item_id: item.inventory_item_id,
      remarks: item.remarks ?? null,
      sort_order: item.sort_order ?? itemIndex,
      lots: item.lots.map((lot) => ({
        lot_id: lot.lot_id ?? '',
        allocation_id: lot.allocation_id ?? null,
        owner_id: lot.owner_id ?? null,
        condition_id: lot.condition_id ?? null,
        available_qty: lot.available_qty ?? null,
        qty_required: Number(lot.qty_required),
        inspection_required: lot.inspection_required ?? true,
        remarks: lot.remarks ?? null,
      })),
    }))

    if (props.mode === 'edit') {
      const payload: UpdateInspectionPayload = {
        service_type_id: formValues.service_type_id,
        location_id: formValues.location_id,
        related_to_id: formValues.related_to_id ?? null,
        scope_of_work_id: formValues.scope_of_work_id ?? null,
        customer_id: formValues.customer_id ?? null,
        dc_code: formValues.dc_code ?? null,
        note_to_yard: formValues.note_to_yard ?? null,
        estimated_completion_date: formValues.estimated_completion_date ?? null,
        charge_to_customer: formValues.charge_to_customer ?? false,
        items: payloadItems,
      }
      emit('submit', payload, action)
      return
    }

    const payload: CreateInspectionPayload = {
      service_type_id: formValues.service_type_id,
      location_id: formValues.location_id,
      related_to_id: formValues.related_to_id ?? null,
      action: formValues.action as 'save_open' | 'submit',
      scope_of_work_id: formValues.scope_of_work_id ?? null,
      customer_id: formValues.customer_id ?? null,
      dc_code: formValues.dc_code ?? null,
      note_to_yard: formValues.note_to_yard ?? null,
      estimated_completion_date: formValues.estimated_completion_date ?? null,
      charge_to_customer: formValues.charge_to_customer ?? false,
      items: payloadItems,
    }
    emit('submit', payload, action)
  })()
}
</script>

<template>
  <form class="space-y-4" @submit.prevent>
    <BaseCard>
      <template #header>
        <div class="flex items-center gap-2">
          <svg class="h-4 w-4 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
          </svg>
          <span class="text-base font-semibold text-gray-900">Service Details</span>
        </div>
      </template>

      <div class="mb-4 grid grid-cols-1 gap-4 xl:grid-cols-3">
        <BaseAsyncSelect
          v-model="serviceTypeId"
          :disabled="loading"
          label="Service Type"
          id="service_type_id"
          placeholder="Select service type"
          :error="errors.service_type_id"
          :load-options="searchServiceTypes"
        />
        <BaseAsyncSelect
          v-model="scopeOfWorkId"
          :disabled="loading || !serviceTypeId"
          label="Scope of Work"
          id="scope_of_work_id"
          placeholder="Select SOW"
          :load-options="searchScopeOfWorks"
        />
        <BaseAsyncSelect
          v-model="locationId"
          :disabled="loading"
          label="Location"
          id="location_id"
          placeholder="Select Warehouse/Yard"
          :error="errors.location_id"
          :load-options="searchLocations"
        />
      </div>

      <div v-if="scopeItems.length > 0" class="mb-4 rounded-lg border border-gray-200 bg-gray-50 p-4">
        <p class="mb-2 text-sm font-medium text-gray-700">Scope Included</p>
        <ul class="space-y-2 text-sm text-gray-600">
          <li v-for="(item, index) in scopeItems" :key="item.id" class="flex gap-2">
            <span class="text-gray-400">•</span>
            <span>{{ scopeItemLabel(item, index) }}</span>
          </li>
        </ul>
      </div>

      <div class="mb-4 grid grid-cols-1 gap-4 xl:grid-cols-3">
        <BaseInput
          v-model="estimatedCompletionDate"
          type="date"
          label="Estimated Completion Date"
          id="estimated_completion_date"
        />
        <BaseAsyncSelect
          v-model="relatedToId"
          :disabled="loading || !locationId"
          label="Related To"
          id="related_to"
          placeholder="Select Reference"
          :load-options="searchRelatedReferences"
        />
        <div class="flex flex-col justify-end pb-1">
          <div class="flex items-center gap-3">
            <button
              type="button"
              role="switch"
              :aria-checked="chargeToCustomer ? 'true' : 'false'"
              :class="chargeToCustomer ? 'bg-gray-700' : 'bg-gray-200'"
              class="relative inline-flex h-6 w-11 flex-shrink-0 rounded-full transition-colors duration-200 ease-in-out focus:outline-none focus:ring-2 focus:ring-gray-700 focus:ring-offset-2"
              @click="chargeToCustomer = !chargeToCustomer"
            >
              <span
                :class="chargeToCustomer ? 'translate-x-6' : 'translate-x-1'"
                class="mt-1 inline-block h-4 w-4 rounded-full bg-white shadow transition-transform duration-200 ease-in-out"
              />
            </button>
            <span class="text-sm text-gray-700">Charge to Customer</span>
          </div>
        </div>
      </div>

      <div v-if="chargeToCustomer" class="grid grid-cols-1 gap-4 xl:grid-cols-3">
        <BaseAsyncSelect
          v-model="customerId"
          :disabled="loading"
          label="Customer Name"
          id="customer_id"
          placeholder="Select Customer"
          :load-options="searchCustomers"
        />
      </div>
    </BaseCard>

    <BaseCard title="Order Information">
      <template #header>
        <button
          type="button"
          class="inline-flex items-center gap-1 text-sm font-medium text-gray-700 transition-colors hover:text-gray-900"
          @click="addItem"
        >
          <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
          </svg>
          Add Item
        </button>
      </template>

      <InspectionItemsForm
        ref="itemsFormRef"
        :model-value="orderItems"
        :location-id="canSearchOrderInformation ? locationId : ''"
        :disabled="loading"
        :error="errors.items"
        @update:model-value="syncItems"
      />
    </BaseCard>

    <BaseCard title="Note to Yard">
      <BaseTextarea
        v-model="noteToYard"
        id="note_to_yard"
        placeholder="Add specific handling instructions or safety precautions..."
        :rows="4"
      />
    </BaseCard>

    <div class="flex items-center justify-end gap-3 border-t border-gray-200 pt-4">
      <BaseButton variant="ghost" type="button" @click="$emit('cancel')">
        Cancel
      </BaseButton>
      <BaseButton
        variant="secondary"
        type="button"
        :loading="loading"
        @click="onSubmit('save_open')"
      >
        Save as Draft
      </BaseButton>
      <button
        type="button"
        :disabled="loading"
        class="inline-flex items-center justify-center rounded-md bg-gray-900 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-gray-700 focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50"
        @click="onSubmit('submit')"
      >
        <svg
          v-if="loading"
          class="-ml-1 mr-2 h-4 w-4 animate-spin text-white"
          xmlns="http://www.w3.org/2000/svg"
          fill="none"
          viewBox="0 0 24 24"
          aria-hidden="true"
        >
          <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
          <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z" />
        </svg>
        Submit Request
      </button>
    </div>
  </form>
</template>
