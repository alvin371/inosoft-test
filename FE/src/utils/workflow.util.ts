import { ALLOWED_TRANSITIONS, INSPECTION_STATUS } from '@/constants/inspection.constants'
import type { InspectionStatus } from '@/types/inspection.types'

export function canTransitionTo(from: InspectionStatus | undefined | null, to: InspectionStatus): boolean {
  if (!from) return false
  return ALLOWED_TRANSITIONS[from]?.includes(to) ?? false
}

export function isEditable(status: InspectionStatus | undefined | null): boolean {
  return status === INSPECTION_STATUS.OPEN
}

export function isLocked(status: InspectionStatus | undefined | null): boolean {
  return status === INSPECTION_STATUS.COMPLETED
}
