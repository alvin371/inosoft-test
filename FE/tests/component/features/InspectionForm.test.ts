import { describe, it, expect } from 'vitest'
import { render, screen, fireEvent, waitFor } from '@testing-library/vue'
import InspectionForm from '@/features/inspections/components/InspectionForm.vue'
import { createTestStore } from '../../helpers/create-test-store'
import { createTestQueryPlugin } from '../../helpers/create-test-query-plugin'

function renderInspectionForm(loading = false) {
  const { plugin } = createTestQueryPlugin()

  return render(InspectionForm, {
    props: { loading },
    global: { plugins: [createTestStore(), plugin] },
  })
}

describe('InspectionForm', () => {
  it('renders service type and location selects populated from store', () => {
    renderInspectionForm()

    expect(screen.getByLabelText(/service type/i)).toBeInTheDocument()
    expect(screen.getByLabelText(/location/i)).toBeInTheDocument()
  })

  it('shows validation error when saving with no items', async () => {
    renderInspectionForm()

    // Click save draft without adding items
    const saveDraftBtn = screen.getByRole('button', { name: /save as draft/i })
    await fireEvent.click(saveDraftBtn)

    await waitFor(() => {
      expect(screen.getByText(/at least one item is required/i)).toBeInTheDocument()
    })
  })

  it('renders add item button', () => {
    renderInspectionForm()

    expect(screen.getByRole('button', { name: /add item/i })).toBeInTheDocument()
  })

  it('shows loading state on buttons when loading=true', () => {
    renderInspectionForm(true)

    const buttons = screen.getAllByRole('button')
    const submitBtn = buttons.find((b) => b.textContent?.includes('Submit'))
    expect(submitBtn).toBeDisabled()
  })
})
