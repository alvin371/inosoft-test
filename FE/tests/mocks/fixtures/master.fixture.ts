import type { MasterItem } from '@/types/master.types'

export const serviceTypeFixtures: MasterItem[] = [
  { id: 'st-1', code: 'ST01', label: 'Standard Inspection', value: 'st-1' },
  { id: 'st-2', code: 'ST02', label: 'Urgent Inspection', value: 'st-2' },
]

export const locationFixtures: MasterItem[] = [
  { id: 'loc-1', code: 'LOC01', label: 'Warehouse A', value: 'loc-1' },
  { id: 'loc-2', code: 'LOC02', label: 'Warehouse B', value: 'loc-2' },
]

export const customerFixtures: MasterItem[] = [
  { id: 'cust-1', code: 'CUST01', label: 'Customer Alpha', value: 'cust-1' },
]

export const conditionFixtures: MasterItem[] = [
  { id: 'cond-1', label: 'Good', value: 'cond-1' },
  { id: 'cond-2', label: 'Fair', value: 'cond-2' },
]

export const ownerFixtures: MasterItem[] = [
  { id: 'own-1', label: 'Owner One', value: 'own-1' },
]

export const allocationFixtures: MasterItem[] = [
  { id: 'alloc-1', label: 'Allocation A', value: 'alloc-1' },
]

export const inventoryItemFixtures: MasterItem[] = [
  { id: 'inv-1', code: 'INV001', label: 'Item One', value: 'inv-1' },
  { id: 'inv-2', code: 'INV002', label: 'Item Two', value: 'inv-2' },
]

export const scopeOfWorkFixtures: MasterItem[] = [
  { id: 'sow-1', code: 'SOW01', label: 'Full Inspection', value: 'sow-1' },
]

export const inspectionParameterFixtures: MasterItem[] = [
  { id: 'param-1', label: 'Visual Check', value: 'param-1' },
  { id: 'param-2', label: 'Weight Check', value: 'param-2' },
]

function masterListResponse(items: MasterItem[]) {
  return {
    success: true,
    status_code: 200,
    message: 'Success',
    version: '1.0.0',
    items,
    meta: { total: items.length, total_page: 1, page: 1, per_page: 100 },
  }
}

export const masterResponses = {
  serviceTypes: masterListResponse(serviceTypeFixtures),
  locations: masterListResponse(locationFixtures),
  customers: masterListResponse(customerFixtures),
  conditions: masterListResponse(conditionFixtures),
  owners: masterListResponse(ownerFixtures),
  allocations: masterListResponse(allocationFixtures),
  inventoryItems: masterListResponse(inventoryItemFixtures),
  scopeOfWorks: masterListResponse(scopeOfWorkFixtures),
  inspectionParameters: masterListResponse(inspectionParameterFixtures),
}
