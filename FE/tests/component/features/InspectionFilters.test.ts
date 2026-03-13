import { describe, it, expect, vi } from 'vitest'
import { render, screen, fireEvent } from '@testing-library/vue'
import InspectionFilters from '@/features/inspections/components/InspectionFilters.vue'
import { createTestStore } from '../../helpers/create-test-store'

const defaultFilters = { status: '' as const, search: '', location_id: '', service_type_id: '' }

describe('InspectionFilters', () => {
  it('renders search input', () => {
    render(InspectionFilters, {
      props: { filters: defaultFilters },
      global: { plugins: [createTestStore()] },
    })

    expect(screen.getByPlaceholderText(/search/i)).toBeInTheDocument()
  })

  it('renders status select', () => {
    render(InspectionFilters, {
      props: { filters: defaultFilters },
      global: { plugins: [createTestStore()] },
    })

    expect(screen.getByLabelText('Status')).toBeInTheDocument()
  })

  it('emits update:filters on search input', async () => {
    const { emitted } = render(InspectionFilters, {
      props: { filters: defaultFilters },
      global: { plugins: [createTestStore()] },
    })

    const searchInput = screen.getByPlaceholderText(/search/i)
    await fireEvent.input(searchInput, { target: { value: 'test query' } })

    expect(emitted()['update:filters']).toBeTruthy()
    expect(emitted()['update:filters']?.[0]).toEqual([{ search: 'test query' }])
  })

  it('emits reset when reset button clicked', async () => {
    const { emitted } = render(InspectionFilters, {
      props: { filters: defaultFilters },
      global: { plugins: [createTestStore()] },
    })

    await fireEvent.click(screen.getByRole('button', { name: /reset/i }))
    expect(emitted()['reset']).toBeTruthy()
  })
})
