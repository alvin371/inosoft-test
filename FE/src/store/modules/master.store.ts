import type { Module, ActionContext } from 'vuex'
import type { RootState } from '../index'
import type { MasterItem } from '@/types/master.types'
import { masterApi } from '@/api/modules/master.api'

export interface MasterState {
  isBootstrapped: boolean
  serviceTypes: MasterItem[]
  locations: MasterItem[]
  customers: MasterItem[]
  conditions: MasterItem[]
  owners: MasterItem[]
  allocations: MasterItem[]
  inventoryItems: MasterItem[]
  scopeOfWorks: MasterItem[]
  inspectionParameters: MasterItem[]
}

type MasterContext = ActionContext<MasterState, RootState>

function extractItems(response: { items?: MasterItem[] }): MasterItem[] {
  return response.items ?? []
}

const masterStore: Module<MasterState, RootState> = {
  namespaced: true,

  state: (): MasterState => ({
    isBootstrapped: false,
    serviceTypes: [],
    locations: [],
    customers: [],
    conditions: [],
    owners: [],
    allocations: [],
    inventoryItems: [],
    scopeOfWorks: [],
    inspectionParameters: [],
  }),

  mutations: {
    SET_ALL(
      state,
      payload: {
        serviceTypes: MasterItem[]
        locations: MasterItem[]
        customers: MasterItem[]
        conditions: MasterItem[]
        owners: MasterItem[]
        allocations: MasterItem[]
        inventoryItems: MasterItem[]
        scopeOfWorks: MasterItem[]
        inspectionParameters: MasterItem[]
      },
    ) {
      state.serviceTypes = payload.serviceTypes
      state.locations = payload.locations
      state.customers = payload.customers
      state.conditions = payload.conditions
      state.owners = payload.owners
      state.allocations = payload.allocations
      state.inventoryItems = payload.inventoryItems
      state.scopeOfWorks = payload.scopeOfWorks
      state.inspectionParameters = payload.inspectionParameters
    },
    SET_BOOTSTRAPPED(state, value: boolean) {
      state.isBootstrapped = value
    },
  },

  actions: {
    async bootstrap({ commit, state }: MasterContext) {
      if (state.isBootstrapped) return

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
      ])

      commit('SET_ALL', {
        serviceTypes: extractItems(serviceTypes),
        locations: extractItems(locations),
        customers: extractItems(customers),
        conditions: extractItems(conditions),
        owners: extractItems(owners),
        allocations: extractItems(allocations),
        inventoryItems: extractItems(inventoryItems),
        scopeOfWorks: extractItems(scopeOfWorks),
        inspectionParameters: extractItems(inspectionParameters),
      })
      commit('SET_BOOTSTRAPPED', true)
    },
  },

  getters: {
    serviceTypes: (state: MasterState) => state.serviceTypes,
    locations: (state: MasterState) => state.locations,
    customers: (state: MasterState) => state.customers,
    conditions: (state: MasterState) => state.conditions,
    owners: (state: MasterState) => state.owners,
    allocations: (state: MasterState) => state.allocations,
    inventoryItems: (state: MasterState) => state.inventoryItems,
    scopeOfWorks: (state: MasterState) => state.scopeOfWorks,
    inspectionParameters: (state: MasterState) => state.inspectionParameters,
    isBootstrapped: (state: MasterState) => state.isBootstrapped,
  },
}

export default masterStore
