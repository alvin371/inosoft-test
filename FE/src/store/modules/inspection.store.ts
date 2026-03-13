import type { Module, ActionContext } from 'vuex'
import type { RootState } from '../index'
import type { ApiError, PaginationMeta } from '@/types/api.types'
import type {
  InspectionListItem,
  InspectionDetail,
  InspectionFilters,
  InspectionListParams,
  CreateInspectionPayload,
  UpdateInspectionPayload,
} from '@/types/inspection.types'
import { inspectionApi } from '@/api/modules/inspection.api'

export interface InspectionState {
  list: InspectionListItem[]
  detail: InspectionDetail | null
  filters: InspectionFilters
  pagination: PaginationMeta
  isLoading: boolean
  isSubmitting: boolean
  error: ApiError | null
}

type InspectionContext = ActionContext<InspectionState, RootState>

const defaultPagination: PaginationMeta = {
  total: 0,
  total_page: 1,
  page: 1,
  per_page: 10,
}

const defaultFilters: InspectionFilters = {
  status: '',
  search: '',
  location_id: '',
  service_type_id: '',
}

const inspectionStore: Module<InspectionState, RootState> = {
  namespaced: true,

  state: (): InspectionState => ({
    list: [],
    detail: null,
    filters: { ...defaultFilters },
    pagination: { ...defaultPagination },
    isLoading: false,
    isSubmitting: false,
    error: null,
  }),

  mutations: {
    SET_LIST(state, list: InspectionListItem[]) {
      state.list = list
    },
    SET_DETAIL(state, detail: InspectionDetail | null) {
      state.detail = detail
    },
    SET_FILTERS(state, filters: Partial<InspectionFilters>) {
      state.filters = { ...state.filters, ...filters }
    },
    SET_PAGINATION(state, meta: PaginationMeta) {
      state.pagination = meta
    },
    SET_LOADING(state, loading: boolean) {
      state.isLoading = loading
    },
    SET_SUBMITTING(state, submitting: boolean) {
      state.isSubmitting = submitting
    },
    SET_ERROR(state, error: ApiError | null) {
      state.error = error
    },
    RESET_FILTERS(state) {
      state.filters = { ...defaultFilters }
    },
  },

  actions: {
    async fetchList({ commit, state }: InspectionContext, params?: InspectionListParams) {
      commit('SET_LOADING', true)
      commit('SET_ERROR', null)
      try {
        const mergedParams: InspectionListParams = {
          page: state.pagination.page,
          per_page: state.pagination.per_page,
          ...state.filters,
          ...params,
        }
        const response = await inspectionApi.list(mergedParams)
        commit('SET_LIST', response.items)
        commit('SET_PAGINATION', response.meta)
      } catch (error) {
        commit('SET_ERROR', error)
      } finally {
        commit('SET_LOADING', false)
      }
    },

    async fetchDetail({ commit }: InspectionContext, id: string) {
      commit('SET_LOADING', true)
      commit('SET_ERROR', null)
      commit('SET_DETAIL', null)
      try {
        const response = await inspectionApi.detail(id)
        commit('SET_DETAIL', response.data)
      } catch (error) {
        commit('SET_ERROR', error)
      } finally {
        commit('SET_LOADING', false)
      }
    },

    async create({ commit }: InspectionContext, payload: CreateInspectionPayload): Promise<InspectionDetail> {
      commit('SET_SUBMITTING', true)
      commit('SET_ERROR', null)
      try {
        const response = await inspectionApi.create(payload)
        return response.data
      } catch (error) {
        commit('SET_ERROR', error)
        throw error
      } finally {
        commit('SET_SUBMITTING', false)
      }
    },

    async update(
      { commit }: InspectionContext,
      { id, payload }: { id: string; payload: UpdateInspectionPayload },
    ): Promise<InspectionDetail> {
      commit('SET_SUBMITTING', true)
      commit('SET_ERROR', null)
      try {
        const response = await inspectionApi.update(id, payload)
        commit('SET_DETAIL', response.data)
        return response.data
      } catch (error) {
        commit('SET_ERROR', error)
        throw error
      } finally {
        commit('SET_SUBMITTING', false)
      }
    },

    async submit({ commit }: InspectionContext, { id, comment }: { id: string; comment?: string | null }) {
      commit('SET_SUBMITTING', true)
      commit('SET_ERROR', null)
      try {
        const response = await inspectionApi.submit(id, comment)
        commit('SET_DETAIL', response.data)
        return response.data
      } catch (error) {
        commit('SET_ERROR', error)
        throw error
      } finally {
        commit('SET_SUBMITTING', false)
      }
    },

    async approve({ commit }: InspectionContext, { id, comment }: { id: string; comment?: string | null }) {
      commit('SET_SUBMITTING', true)
      commit('SET_ERROR', null)
      try {
        const response = await inspectionApi.approve(id, comment)
        commit('SET_DETAIL', response.data)
        return response.data
      } catch (error) {
        commit('SET_ERROR', error)
        throw error
      } finally {
        commit('SET_SUBMITTING', false)
      }
    },

    async complete({ commit }: InspectionContext, { id, comment }: { id: string; comment?: string | null }) {
      commit('SET_SUBMITTING', true)
      commit('SET_ERROR', null)
      try {
        const response = await inspectionApi.complete(id, comment)
        commit('SET_DETAIL', response.data)
        return response.data
      } catch (error) {
        commit('SET_ERROR', error)
        throw error
      } finally {
        commit('SET_SUBMITTING', false)
      }
    },

    async returnToOpen({ commit }: InspectionContext, { id, comment }: { id: string; comment?: string | null }) {
      commit('SET_SUBMITTING', true)
      commit('SET_ERROR', null)
      try {
        const response = await inspectionApi.returnToOpen(id, comment)
        commit('SET_DETAIL', response.data)
        return response.data
      } catch (error) {
        commit('SET_ERROR', error)
        throw error
      } finally {
        commit('SET_SUBMITTING', false)
      }
    },

    async bulkDelete({ commit, dispatch }: InspectionContext, ids: string[]) {
      commit('SET_SUBMITTING', true)
      commit('SET_ERROR', null)
      try {
        await inspectionApi.bulkDelete(ids)
        await dispatch('fetchList')
      } catch (error) {
        commit('SET_ERROR', error)
        throw error
      } finally {
        commit('SET_SUBMITTING', false)
      }
    },
  },

  getters: {
    list: (state) => state.list,
    detail: (state) => state.detail,
    filters: (state) => state.filters,
    pagination: (state) => state.pagination,
    isLoading: (state) => state.isLoading,
    isSubmitting: (state) => state.isSubmitting,
    error: (state) => state.error,
  },
}

export default inspectionStore
