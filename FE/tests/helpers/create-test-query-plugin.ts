import { QueryClient, VueQueryPlugin } from '@tanstack/vue-query'
import { MASTER_DATA_QUERY_KEY, type MasterData } from '@/query/master.query'
import {
  allocationFixtures,
  conditionFixtures,
  customerFixtures,
  inspectionParameterFixtures,
  inventoryItemFixtures,
  locationFixtures,
  ownerFixtures,
  scopeOfWorkFixtures,
  serviceTypeFixtures,
} from '../mocks/fixtures/master.fixture'

export function createTestQueryPlugin() {
  const queryClient = new QueryClient({
    defaultOptions: {
      queries: {
        retry: false,
        staleTime: Number.POSITIVE_INFINITY,
        refetchOnMount: false,
        refetchOnReconnect: false,
        refetchOnWindowFocus: false,
      },
    },
  })

  const masterData: MasterData = {
    serviceTypes: serviceTypeFixtures,
    locations: locationFixtures,
    customers: customerFixtures,
    conditions: conditionFixtures,
    owners: ownerFixtures,
    allocations: allocationFixtures,
    inventoryItems: inventoryItemFixtures,
    scopeOfWorks: scopeOfWorkFixtures,
    inspectionParameters: inspectionParameterFixtures,
  }

  queryClient.setQueryData(MASTER_DATA_QUERY_KEY, masterData)

  return {
    plugin: [VueQueryPlugin, { queryClient }] as const,
    queryClient,
  }
}
