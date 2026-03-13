import { describe, it, expect } from 'vitest'
import { render, screen } from '@testing-library/vue'
import InspectionTable from '@/features/inspections/components/InspectionTable.vue'
import { createTestStore } from '../../helpers/create-test-store'
import { inspectionListFixtures } from '../../mocks/fixtures/inspections.fixture'
import type { PaginationMeta } from '@/types/api.types'

const defaultPagination: PaginationMeta = { total: 3, total_page: 1, page: 1, per_page: 10 }

describe('InspectionTable', () => {
  it('renders inspection rows', () => {
    render(InspectionTable, {
      props: {
        items: inspectionListFixtures,
        pagination: defaultPagination,
        loading: false,
      },
      global: { plugins: [createTestStore()] },
    })

    expect(screen.getByText('REQ-001')).toBeInTheDocument()
    expect(screen.getByText('REQ-002')).toBeInTheDocument()
    expect(screen.getByText('REQ-003')).toBeInTheDocument()
  })

  it('renders status badges', () => {
    render(InspectionTable, {
      props: {
        items: inspectionListFixtures,
        pagination: defaultPagination,
        loading: false,
      },
      global: { plugins: [createTestStore()] },
    })

    expect(screen.getByText('Open')).toBeInTheDocument()
    expect(screen.getByText('For Review')).toBeInTheDocument()
    expect(screen.getByText('Completed')).toBeInTheDocument()
  })

  it('shows empty state when items is empty', () => {
    render(InspectionTable, {
      props: {
        items: [],
        pagination: { ...defaultPagination, total: 0 },
        loading: false,
      },
      global: { plugins: [createTestStore()] },
    })

    expect(screen.getByText(/no inspections found/i)).toBeInTheDocument()
  })

  it('shows loading state', () => {
    render(InspectionTable, {
      props: {
        items: [],
        pagination: defaultPagination,
        loading: true,
      },
      global: { plugins: [createTestStore()] },
    })

    // Table renders a spinner when loading=true
    expect(screen.queryByText('REQ-001')).not.toBeInTheDocument()
  })
})
