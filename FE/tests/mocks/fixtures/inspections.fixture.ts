import type { InspectionListItem, InspectionDetail } from '@/types/inspection.types'

export const inspectionListFixtures: InspectionListItem[] = [
  {
    id: 'insp-1',
    request_no: 'REQ-001',
    status: 'open',
    location: { id: 'loc-1', name: 'Warehouse A' },
    service_type: { id: 'st-1', name: 'Standard Inspection' },
    scope_of_work: null,
    date_submitted: '2025-01-15T10:00:00Z',
    estimated_completion_date: '2025-01-20T10:00:00Z',
    related_to: null,
    items_count: 3,
    progress_percentage: 33,
  },
  {
    id: 'insp-2',
    request_no: 'REQ-002',
    status: 'for_review',
    location: { id: 'loc-2', name: 'Warehouse B' },
    service_type: { id: 'st-2', name: 'Urgent Inspection' },
    scope_of_work: { id: 'sow-1', name: 'Full Inspection' },
    date_submitted: '2025-01-14T10:00:00Z',
    estimated_completion_date: '2025-01-18T10:00:00Z',
    related_to: null,
    items_count: 5,
    progress_percentage: 80,
  },
  {
    id: 'insp-3',
    request_no: 'REQ-003',
    status: 'completed',
    location: { id: 'loc-1', name: 'Warehouse A' },
    service_type: { id: 'st-1', name: 'Standard Inspection' },
    scope_of_work: null,
    date_submitted: '2025-01-10T10:00:00Z',
    estimated_completion_date: '2025-01-12T10:00:00Z',
    related_to: null,
    items_count: 2,
    progress_percentage: 100,
  },
]

export const inspectionDetailFixture: InspectionDetail = {
  id: 'insp-1',
  request_no: 'REQ-001',
  status: 'open',
  dc_code: 'DC001',
  charge_to_customer: false,
  note_to_yard: 'Please handle carefully',
  date_submitted: '2025-01-15T10:00:00Z',
  estimated_completion_date: '2025-01-20T10:00:00Z',
  submitted_at: null,
  reviewed_at: null,
  completed_at: null,
  location: { id: 'loc-1', name: 'Warehouse A' },
  service_type: { id: 'st-1', name: 'Standard Inspection' },
  scope_of_work: null,
  customer: null,
  related_to: null,
  items: [
    {
      id: 'item-1',
      inventory_item_id: 'inv-1',
      inventory_item: { id: 'inv-1', name: 'Item One', code: 'INV001' },
      qty_required: 2,
      remarks: null,
    },
  ],
  charges: [],
  reviews: [],
  status_histories: [
    {
      id: 'hist-1',
      from_status: null,
      to_status: 'open',
      created_at: '2025-01-15T10:00:00Z',
    },
  ],
}

export const inspectionListResponse = {
  success: true,
  status_code: 200,
  message: 'Success get inspection list.',
  version: '1.0.0',
  items: inspectionListFixtures,
  meta: { total: 3, total_page: 1, page: 1, per_page: 10 },
}

export const inspectionDetailResponse = {
  success: true,
  status_code: 200,
  message: 'Success get inspection detail.',
  version: '1.0.0',
  data: inspectionDetailFixture,
}
