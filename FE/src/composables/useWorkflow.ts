import { computed } from 'vue'
import type { Ref } from 'vue'
import type { InspectionStatus } from '@/types/inspection.types'
import { canTransitionTo, isEditable, isLocked } from '@/utils/workflow.util'

export function useWorkflow(inspection: Ref<{ status: InspectionStatus } | null>) {
  const canSubmit = computed(() => canTransitionTo(inspection.value?.status, 'for_review'))
  const canComplete = computed(() => canTransitionTo(inspection.value?.status, 'completed'))
  const canReturn = computed(() => canTransitionTo(inspection.value?.status, 'open'))
  const canEdit = computed(() => isEditable(inspection.value?.status))
  const isCompleted = computed(() => isLocked(inspection.value?.status))

  return { canSubmit, canComplete, canReturn, canEdit, isCompleted }
}
