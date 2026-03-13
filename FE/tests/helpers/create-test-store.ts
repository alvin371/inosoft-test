import { createStore } from 'vuex'
import type { InspectionDetail, InspectionListItem, InspectionStatus } from '@/types/inspection.types'
import type { MasterItem } from '@/types/master.types'
import { inspectionListFixtures, inspectionDetailFixture } from '../mocks/fixtures/inspections.fixture'
import { serviceTypeFixtures, locationFixtures, inventoryItemFixtures, scopeOfWorkFixtures, customerFixtures } from '../mocks/fixtures/master.fixture'

interface TestStoreOptions {
  inspectionStatus?: InspectionStatus
  inspectionList?: InspectionListItem[]
  inspectionDetail?: InspectionDetail | null
  masterData?: Partial<{
    serviceTypes: MasterItem[]
    locations: MasterItem[]
    inventoryItems: MasterItem[]
  }>
  isLoading?: boolean
}

export function createTestStore(opts: TestStoreOptions = {}) {
  const detail =
    opts.inspectionDetail !== undefined
      ? opts.inspectionDetail
      : opts.inspectionStatus
        ? { ...inspectionDetailFixture, status: opts.inspectionStatus }
        : inspectionDetailFixture

  return createStore({
    strict: false,
    modules: {
      app: {
        namespaced: true,
        state: () => ({ isSidebarOpen: true, theme: 'light' }),
        getters: {
          isSidebarOpen: (s) => s.isSidebarOpen,
          theme: (s) => s.theme,
        },
        mutations: {},
        actions: {},
      },
      master: {
        namespaced: true,
        state: () => ({
          isBootstrapped: true,
          serviceTypes: opts.masterData?.serviceTypes ?? serviceTypeFixtures,
          locations: opts.masterData?.locations ?? locationFixtures,
          customers: customerFixtures,
          conditions: [],
          owners: [],
          allocations: [],
          inventoryItems: opts.masterData?.inventoryItems ?? inventoryItemFixtures,
          scopeOfWorks: scopeOfWorkFixtures,
          inspectionParameters: [],
        }),
        getters: {
          serviceTypes: (s) => s.serviceTypes,
          locations: (s) => s.locations,
          customers: (s) => s.customers,
          conditions: (s) => s.conditions,
          owners: (s) => s.owners,
          allocations: (s) => s.allocations,
          inventoryItems: (s) => s.inventoryItems,
          scopeOfWorks: (s) => s.scopeOfWorks,
          inspectionParameters: (s) => s.inspectionParameters,
          isBootstrapped: (s) => s.isBootstrapped,
        },
        mutations: {},
        actions: {
          bootstrap: () => Promise.resolve(),
        },
      },
      inspection: {
        namespaced: true,
        state: () => ({
          list: opts.inspectionList ?? inspectionListFixtures,
          detail,
          filters: { status: '', search: '', location_id: '', service_type_id: '' },
          pagination: { total: 3, total_page: 1, page: 1, per_page: 10 },
          isLoading: opts.isLoading ?? false,
          isSubmitting: false,
          error: null,
        }),
        getters: {
          list: (s) => s.list,
          detail: (s) => s.detail,
          filters: (s) => s.filters,
          pagination: (s) => s.pagination,
          isLoading: (s) => s.isLoading,
          isSubmitting: (s) => s.isSubmitting,
          error: (s) => s.error,
        },
        mutations: {
          SET_LIST: (s, list) => { s.list = list },
          SET_DETAIL: (s, d) => { s.detail = d },
          SET_FILTERS: (s, f) => { s.filters = { ...s.filters, ...f } },
          SET_PAGINATION: (s, p) => { s.pagination = p },
          SET_LOADING: (s, v) => { s.isLoading = v },
          SET_SUBMITTING: (s, v) => { s.isSubmitting = v },
          SET_ERROR: (s, e) => { s.error = e },
          RESET_FILTERS: (s) => { s.filters = { status: '', search: '', location_id: '', service_type_id: '' } },
        },
        actions: {
          fetchList: () => Promise.resolve(),
          fetchDetail: () => Promise.resolve(),
          create: () => Promise.resolve({ ...inspectionDetailFixture, id: 'new-id' }),
          update: () => Promise.resolve(inspectionDetailFixture),
          submit: () => Promise.resolve({ ...inspectionDetailFixture, status: 'for_review' }),
          approve: () => Promise.resolve(inspectionDetailFixture),
          complete: () => Promise.resolve({ ...inspectionDetailFixture, status: 'completed' }),
          returnToOpen: () => Promise.resolve({ ...inspectionDetailFixture, status: 'open' }),
          bulkDelete: () => Promise.resolve(),
        },
      },
    },
  })
}
