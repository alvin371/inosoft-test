import { computed } from 'vue'
import { useTypedStore } from '@/store/typed'
import { useWorkflow } from '@/composables/useWorkflow'
import { useToast } from '@/composables/useToast'

export function useInspectionDetail() {
  const store = useTypedStore()
  const toast = useToast()

  const detail = computed(() => store.state.inspection.detail)
  const isLoading = computed(() => store.state.inspection.isLoading)
  const isSubmitting = computed(() => store.state.inspection.isSubmitting)
  const error = computed(() => store.state.inspection.error)

  const { canSubmit, canComplete, canReturn, canEdit, isCompleted } = useWorkflow(detail)

  async function fetchDetail(id: string) {
    await store.dispatch('inspection/fetchDetail', id)
  }

  async function submit(id: string, comment?: string | null) {
    try {
      await store.dispatch('inspection/submit', { id, comment })
      toast.success('Inspection submitted for review')
    } catch {
      toast.error(store.state.inspection.error?.error_message ?? 'Failed to submit inspection')
    }
  }

  async function approve(id: string, comment?: string | null) {
    try {
      await store.dispatch('inspection/approve', { id, comment })
      toast.success('Inspection approved')
    } catch {
      toast.error(store.state.inspection.error?.error_message ?? 'Failed to approve inspection')
    }
  }

  async function complete(id: string, comment?: string | null) {
    try {
      await store.dispatch('inspection/complete', { id, comment })
      toast.success('Inspection completed')
    } catch {
      toast.error(store.state.inspection.error?.error_message ?? 'Failed to complete inspection')
    }
  }

  async function returnToOpen(id: string, comment?: string | null) {
    try {
      await store.dispatch('inspection/returnToOpen', { id, comment })
      toast.success('Inspection returned for revision')
    } catch {
      toast.error(store.state.inspection.error?.error_message ?? 'Failed to return inspection')
    }
  }

  return {
    detail,
    isLoading,
    isSubmitting,
    error,
    canSubmit,
    canComplete,
    canReturn,
    canEdit,
    isCompleted,
    fetchDetail,
    submit,
    approve,
    complete,
    returnToOpen,
  }
}
