import { useRouter } from 'vue-router'
import { useTypedStore } from '@/store/typed'
import { computed } from 'vue'
import type { CreateInspectionPayload } from '@/types/inspection.types'
import { useToast } from '@/composables/useToast'

export function useInspectionCreate() {
  const store = useTypedStore()
  const router = useRouter()
  const toast = useToast()

  const isSubmitting = computed(() => store.state.inspection.isSubmitting)
  const error = computed(() => store.state.inspection.error)

  async function create(payload: CreateInspectionPayload) {
    try {
      const inspection = await store.dispatch('inspection/create', payload)
      toast.success('Inspection created successfully')
      await router.push({ name: 'inspection.detail', params: { id: inspection.id as string } })
    } catch {
      toast.error(store.state.inspection.error?.error_message ?? 'Failed to create inspection')
    }
  }

  return { isSubmitting, error, create }
}
