import { describe, it, expect } from 'vitest'
import { render, screen } from '@testing-library/vue'
import InspectionWorkflowActions from '@/features/inspections/components/InspectionWorkflowActions.vue'
import { createTestStore } from '../../helpers/create-test-store'
import type { InspectionDetail } from '@/types/inspection.types'
import { inspectionDetailFixture } from '../../mocks/fixtures/inspections.fixture'

function makeInspection(status: 'open' | 'for_review' | 'completed'): InspectionDetail {
  return { ...inspectionDetailFixture, status }
}

describe('InspectionWorkflowActions', () => {
  it('shows Submit button when status is open', () => {
    render(InspectionWorkflowActions, {
      props: { inspection: makeInspection('open') },
      global: { plugins: [createTestStore()] },
    })

    expect(screen.getByRole('button', { name: /submit for review/i })).toBeInTheDocument()
    expect(screen.queryByRole('button', { name: /complete/i })).not.toBeInTheDocument()
    expect(screen.queryByRole('button', { name: /return/i })).not.toBeInTheDocument()
  })

  it('shows Complete and Return buttons when status is for_review', () => {
    render(InspectionWorkflowActions, {
      props: { inspection: makeInspection('for_review') },
      global: { plugins: [createTestStore()] },
    })

    expect(screen.getByRole('button', { name: /complete/i })).toBeInTheDocument()
    expect(screen.getByRole('button', { name: /return/i })).toBeInTheDocument()
    expect(screen.queryByRole('button', { name: /submit for review/i })).not.toBeInTheDocument()
  })

  it('shows no action buttons when status is completed', () => {
    render(InspectionWorkflowActions, {
      props: { inspection: makeInspection('completed') },
      global: { plugins: [createTestStore()] },
    })

    expect(screen.queryByRole('button')).not.toBeInTheDocument()
  })

  it('shows no buttons when inspection is null', () => {
    render(InspectionWorkflowActions, {
      props: { inspection: null },
      global: { plugins: [createTestStore()] },
    })

    expect(screen.queryByRole('button')).not.toBeInTheDocument()
  })
})
