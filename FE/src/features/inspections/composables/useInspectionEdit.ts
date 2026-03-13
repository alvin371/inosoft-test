import { computed } from 'vue'
import { useRouter } from 'vue-router'
import { useTypedStore } from '@/store/typed'
import { useToast } from '@/composables/useToast'
import type { UpdateInspectionPayload } from '@/types/inspection.types'

export function useInspectionEdit(id: string) {
  const store = useTypedStore()
  const router = useRouter()
  const toast = useToast()

  const detail = computed(() => store.state.inspection.detail)
  const isLoading = computed(() => store.state.inspection.isLoading)
  const isSubmitting = computed(() => store.state.inspection.isSubmitting)

  async function fetchDetail() {
    await store.dispatch('inspection/fetchDetail', id)
  }

  async function update(payload: UpdateInspectionPayload) {
    try {
      await store.dispatch('inspection/update', { id, payload })
      toast.success('Inspection updated successfully')
      await router.push({ name: 'inspection.detail', params: { id } })
    } catch {
      toast.error(store.state.inspection.error?.error_message ?? 'Failed to update inspection')
    }
  }

  return { detail, isLoading, isSubmitting, fetchDetail, update }
}
