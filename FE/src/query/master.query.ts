import { useQuery } from '@tanstack/vue-query'
import { masterApi } from '@/api/modules/master.api'
import type { ApiError } from '@/types/api.types'
import type { MasterItem } from '@/types/master.types'

export interface MasterData {
  serviceTypes: MasterItem[]
  locations: MasterItem[]
  customers: MasterItem[]
  conditions: MasterItem[]
  owners: MasterItem[]
  allocations: MasterItem[]
  inventoryItems: MasterItem[]
  scopeOfWorks: MasterItem[]
  inspectionParameters: MasterItem[]
  lots: MasterItem[]
}

export const MASTER_DATA_QUERY_KEY = ['master-data'] as const

function extractItems(response: { items?: MasterItem[] }): MasterItem[] {
  return response.items ?? []
}

export async function fetchMasterData(): Promise<MasterData> {
  const [
    serviceTypes,
    locations,
    customers,
    conditions,
    owners,
    allocations,
    inventoryItems,
    scopeOfWorks,
    inspectionParameters,
    lots,
  ] = await Promise.all([
    masterApi.serviceTypes(),
    masterApi.locations(),
    masterApi.customers(),
    masterApi.conditions(),
    masterApi.owners(),
    masterApi.allocations(),
    masterApi.inventoryItems(),
    masterApi.scopeOfWorks(),
    masterApi.inspectionParameters(),
    masterApi.lots().catch(() => ({ items: [] as MasterItem[] })),
  ])

  return {
    serviceTypes: extractItems(serviceTypes),
    locations: extractItems(locations),
    customers: extractItems(customers),
    conditions: extractItems(conditions),
    owners: extractItems(owners),
    allocations: extractItems(allocations),
    inventoryItems: extractItems(inventoryItems),
    scopeOfWorks: extractItems(scopeOfWorks),
    inspectionParameters: extractItems(inspectionParameters),
    lots: extractItems(lots),
  }
}

export function useMasterDataQuery() {
  return useQuery<MasterData, ApiError>({
    queryKey: MASTER_DATA_QUERY_KEY,
    queryFn: fetchMasterData,
    staleTime: 0,
  })
}
