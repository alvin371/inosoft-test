import { describe, it, expect } from 'vitest'
import { ref } from 'vue'
import { useWorkflow } from '@/composables/useWorkflow'
import type { InspectionStatus } from '@/types/inspection.types'

function makeInspection(status: InspectionStatus) {
  return ref<{ status: InspectionStatus } | null>({ status })
}

describe('useWorkflow', () => {
  it('open status: canSubmit=true, canComplete=false, canReturn=false, canEdit=true', () => {
    const inspection = makeInspection('open')
    const { canSubmit, canComplete, canReturn, canEdit, isCompleted } = useWorkflow(inspection)

    expect(canSubmit.value).toBe(true)
    expect(canComplete.value).toBe(false)
    expect(canReturn.value).toBe(false)
    expect(canEdit.value).toBe(true)
    expect(isCompleted.value).toBe(false)
  })

  it('for_review status: canSubmit=false, canComplete=true, canReturn=true, canEdit=false', () => {
    const inspection = makeInspection('for_review')
    const { canSubmit, canComplete, canReturn, canEdit } = useWorkflow(inspection)

    expect(canSubmit.value).toBe(false)
    expect(canComplete.value).toBe(true)
    expect(canReturn.value).toBe(true)
    expect(canEdit.value).toBe(false)
  })

  it('completed status: all actions false, isCompleted=true', () => {
    const inspection = makeInspection('completed')
    const { canSubmit, canComplete, canReturn, canEdit, isCompleted } = useWorkflow(inspection)

    expect(canSubmit.value).toBe(false)
    expect(canComplete.value).toBe(false)
    expect(canReturn.value).toBe(false)
    expect(canEdit.value).toBe(false)
    expect(isCompleted.value).toBe(true)
  })

  it('null inspection: all actions false', () => {
    const inspection = ref<{ status: InspectionStatus } | null>(null)
    const { canSubmit, canComplete, canReturn, canEdit } = useWorkflow(inspection)

    expect(canSubmit.value).toBe(false)
    expect(canComplete.value).toBe(false)
    expect(canReturn.value).toBe(false)
    expect(canEdit.value).toBe(false)
  })

  it('reactively updates when status changes', () => {
    const inspection = ref<{ status: InspectionStatus } | null>({ status: 'open' })
    const { canSubmit, canComplete } = useWorkflow(inspection)

    expect(canSubmit.value).toBe(true)
    expect(canComplete.value).toBe(false)

    inspection.value = { status: 'for_review' }

    expect(canSubmit.value).toBe(false)
    expect(canComplete.value).toBe(true)
  })
})
