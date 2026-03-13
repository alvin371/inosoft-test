import type { MasterItem } from './master.types'

export type InspectionStatus = 'open' | 'for_review' | 'completed'
export type CreateAction = 'save_open' | 'submit'

export interface InspectionRelation {
  id: string
  name: string
  code?: string
}

export interface InspectionRelatedTo {
  id: string
  reference_no: string
  type?: string
}

export interface InspectionListItem {
  id: string
  request_no: string
  status: InspectionStatus
  location: InspectionRelation | null
  service_type: InspectionRelation | null
  scope_of_work: InspectionRelation | null
  date_submitted: string | null
  estimated_completion_date: string | null
  related_to: InspectionRelatedTo | null
  items_count: number | string
  progress_percentage: number
}

export interface InspectionDetail {
  id: string
  request_no: string
  status: InspectionStatus
  dc_code: string | null
  charge_to_customer: boolean
  note_to_yard: string | null
  date_submitted: string | null
  estimated_completion_date: string | null
  submitted_at: string | null
  reviewed_at: string | null
  completed_at: string | null
  location: InspectionRelation | null
  service_type: InspectionRelation | null
  scope_of_work: {
    id: string
    code: string
    name: string
    items: Array<{ id: string; description: string; sort_order?: number | null }>
  } | null
  customer: { id: string; name: string; code: string } | null
  related_to: InspectionRelatedTo | null
  items: InspectionItem[]
  charges: InspectionCharge[]
  reviews: InspectionReview[]
  status_histories: InspectionStatusHistory[]
}

export interface InspectionItem {
  inventory_item_id: string
  inventory_item?: { id: string; name: string; code: string }
  item_description_snapshot?: string | null
  sort_order?: number | null
  lots: InspectionLotSelection[]
}

export interface InspectionLotSelection {
  id?: string
  lot?: { id: string; name: string }
  allocation?: { id: string; name: string; code?: string }
  owner?: { id: string; name: string; code?: string }
  condition?: { id: string; name: string; code?: string }
  available_qty: number
  qty_required: number
  qty_inspected?: number
  qty_passed?: number
  qty_failed?: number
  progress_percentage?: number
  inspection_required: boolean
  remarks?: string | null
  sort_order?: number | null
  results?: InspectionItemResult[]
}

export interface InspectionItemResult {
  id: string
  parameter_id: string
  parameter?: { id: string; name: string }
  value: string | null
  status: 'pass' | 'fail' | 'na' | 'pending'
}

export interface InspectionCharge {
  id?: string
  service_code?: string | null
  service_description?: string | null
  qty: number
  unit_price: number
  currency?: string | null
}

export interface InspectionReview {
  id: string
  action: 'submitted' | 'approved' | 'rejected' | 'returned'
  comment?: string | null
  acted_by?: string | null
  created_at: string
}

export interface InspectionStatusHistory {
  id: string
  from_status: InspectionStatus | null
  to_status: InspectionStatus
  created_at: string
}

export interface CreateInspectionItemPayload {
  inventory_item_id: string
  remarks?: string | null
  sort_order?: number | null
  lots: CreateInspectionItemLotPayload[]
}

export interface CreateInspectionItemLotPayload {
  lot_id: string
  allocation_id?: string | null
  owner_id?: string | null
  condition_id?: string | null
  available_qty?: number | null
  qty_required: number
  inspection_required?: boolean
  remarks?: string | null
}

export interface InspectionFormLotValue {
  lot_id: string | null
  allocation_id?: string | null
  owner_id?: string | null
  condition_id?: string | null
  available_qty?: number | null
  qty_required: number | null
  inspection_required: boolean
  remarks?: string | null
}

export interface InspectionFormItemValue {
  inventory_item_id: string
  remarks?: string | null
  sort_order?: number | null
  lots: InspectionFormLotValue[]
}

export interface CreateInspectionChargePayload {
  service_code?: string | null
  service_description?: string | null
  qty: number
  unit_price: number
  currency?: string | null
}

export interface CreateInspectionPayload {
  service_type_id: string
  scope_of_work_id?: string | null
  location_id: string
  related_to_id?: string | null
  charge_to_customer?: boolean
  customer_id?: string | null
  dc_code?: string | null
  estimated_completion_date?: string | null
  note_to_yard?: string | null
  action: CreateAction
  comment?: string | null
  items: CreateInspectionItemPayload[]
  charges?: CreateInspectionChargePayload[] | null
}

export interface UpdateInspectionPayload {
  service_type_id?: string
  scope_of_work_id?: string | null
  location_id?: string
  related_to_id?: string | null
  charge_to_customer?: boolean
  customer_id?: string | null
  dc_code?: string | null
  estimated_completion_date?: string | null
  note_to_yard?: string | null
  items?: CreateInspectionItemPayload[]
  charges?: CreateInspectionChargePayload[] | null
}

export interface InspectionListParams {
  page?: number
  per_page?: number
  status?: InspectionStatus | ''
  search?: string
  location_id?: string
  service_type_id?: string
  date_from?: string
  date_to?: string
}

export interface InspectionFilters {
  status: InspectionStatus | ''
  search: string
  location_id: string
  service_type_id: string
}

export interface StoreItemResultsPayload {
  results: Array<{
    parameter_id: string
    value: string | null
    status: 'pass' | 'fail' | 'na' | 'pending'
  }>
}

export interface OrderInformationOptionsParams {
  field: 'lot' | 'allocation' | 'owner' | 'condition'
  search?: string
  location_id: string
  inventory_item_id: string
  lot_id?: string | null
  allocation_id?: string | null
  owner_id?: string | null
  condition_id?: string | null
}

export interface OrderInformationOptionsResponse {
  items: MasterItem[]
  available_qty: number | null
}
