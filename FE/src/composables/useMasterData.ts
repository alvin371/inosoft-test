import { computed } from 'vue'
import type { MasterItem } from '@/types/master.types'
import { useMasterDataQuery } from '@/query/master.query'

export function useMasterData() {
  const query = useMasterDataQuery()
  const data = computed(() => query.data.value)

  return {
    serviceTypes: computed((): MasterItem[] => data.value?.serviceTypes ?? []),
    locations: computed((): MasterItem[] => data.value?.locations ?? []),
    customers: computed((): MasterItem[] => data.value?.customers ?? []),
    conditions: computed((): MasterItem[] => data.value?.conditions ?? []),
    owners: computed((): MasterItem[] => data.value?.owners ?? []),
    allocations: computed((): MasterItem[] => data.value?.allocations ?? []),
    inventoryItems: computed((): MasterItem[] => data.value?.inventoryItems ?? []),
    scopeOfWorks: computed((): MasterItem[] => data.value?.scopeOfWorks ?? []),
    inspectionParameters: computed((): MasterItem[] => data.value?.inspectionParameters ?? []),
    lots: computed((): MasterItem[] => data.value?.lots ?? []),
    isLoading: computed((): boolean => query.isPending.value || query.isFetching.value),
    error: query.error,
    refetch: query.refetch,
  }
}
