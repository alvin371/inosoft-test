export interface MasterItem {
  id: string
  code?: string
  label: string
  value: string
  reference_no?: string
}

export interface ScopeOfWorkDetail {
  id: string
  code?: string | null
  name: string
  description?: string | null
  service_type_id?: string | null
  items: Array<{
    id: string
    description: string
    sort_order?: number | null
  }>
}

export type ServiceType = MasterItem
export type Location = MasterItem
export type Customer = MasterItem
export type Condition = MasterItem
export type Owner = MasterItem
export type Allocation = MasterItem
export type InventoryItem = MasterItem
export type ScopeOfWork = MasterItem
export type InspectionParameter = MasterItem
