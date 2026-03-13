import type { InspectionStatus } from '@/types/inspection.types'

export const INSPECTION_STATUS = Object.freeze({
  OPEN: 'open' as InspectionStatus,
  FOR_REVIEW: 'for_review' as InspectionStatus,
  COMPLETED: 'completed' as InspectionStatus,
})

export const STATUS_LABELS: Record<InspectionStatus, string> = {
  open: 'Open',
  for_review: 'For Review',
  completed: 'Completed',
}

export const STATUS_COLORS: Record<InspectionStatus, string> = {
  open: 'blue',
  for_review: 'yellow',
  completed: 'green',
}

export const ALLOWED_TRANSITIONS: Record<InspectionStatus, InspectionStatus[]> = {
  open: ['for_review'],
  for_review: ['completed', 'open'],
  completed: [],
}

export const STATUS_FILTER_OPTIONS = [
  { label: 'All', value: '' },
  { label: 'Open', value: 'open' },
  { label: 'For Review', value: 'for_review' },
  { label: 'Completed', value: 'completed' },
] as const
