import { computed } from 'vue'
import { useRouter } from 'vue-router'
import { useToast } from '@/composables/useToast'
import { useTypedStore } from '@/store/typed'
import type { InspectionFilters, InspectionListParams } from '@/types/inspection.types'

export function useInspectionList() {
  const store = useTypedStore()
  const router = useRouter()
  const toast = useToast()

  const items = computed(() => store.getters['inspection/list'])
  const pagination = computed(() => store.getters['inspection/pagination'])
  const filters = computed(() => store.getters['inspection/filters'])
  const isLoading = computed(() => store.state.inspection.isLoading)
  const isSubmitting = computed(() => store.state.inspection.isSubmitting)
  const error = computed(() => store.state.inspection.error)

  async function fetchList(params?: InspectionListParams) {
    await store.dispatch('inspection/fetchList', params)
  }

  async function applyFilter(partial: Partial<InspectionFilters>) {
    store.commit('inspection/SET_FILTERS', partial)
    await fetchList({ page: 1 })
  }

  async function changePage(page: number) {
    store.commit('inspection/SET_PAGINATION', { ...store.state.inspection.pagination, page })
    await fetchList({ page })
  }

  async function bulkDelete(ids: string[]) {
    await store.dispatch('inspection/bulkDelete', ids)
  }

  function navigateToDetail(id: string) {
    void router.push({ name: 'inspection.detail', params: { id } })
  }

  function navigateToEdit(id: string) {
    void router.push({ name: 'inspection.edit', params: { id } })
  }

  function navigateToCreate() {
    void router.push({ name: 'inspection.create' })
  }

  async function submitInspection(id: string, comment?: string | null) {
    try {
      await store.dispatch('inspection/submit', { id, comment })
      toast.success('Inspection submitted for review')
      await fetchList()
    } catch {
      toast.error(store.state.inspection.error?.error_message ?? 'Failed to submit inspection')
    }
  }

  function resetFilters() {
    store.commit('inspection/RESET_FILTERS')
  }

  return {
    items,
    pagination,
    filters,
    isLoading,
    isSubmitting,
    error,
    fetchList,
    applyFilter,
    changePage,
    bulkDelete,
    navigateToDetail,
    navigateToEdit,
    navigateToCreate,
    submitInspection,
    resetFilters,
  }
}
