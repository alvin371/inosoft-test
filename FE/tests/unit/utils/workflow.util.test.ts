import { describe, it, expect } from 'vitest'
import { canTransitionTo, isEditable, isLocked } from '@/utils/workflow.util'

describe('canTransitionTo', () => {
  it('allows open → for_review', () => {
    expect(canTransitionTo('open', 'for_review')).toBe(true)
  })

  it('denies open → completed', () => {
    expect(canTransitionTo('open', 'completed')).toBe(false)
  })

  it('denies open → open', () => {
    expect(canTransitionTo('open', 'open')).toBe(false)
  })

  it('allows for_review → completed', () => {
    expect(canTransitionTo('for_review', 'completed')).toBe(true)
  })

  it('allows for_review → open (return)', () => {
    expect(canTransitionTo('for_review', 'open')).toBe(true)
  })

  it('denies for_review → for_review', () => {
    expect(canTransitionTo('for_review', 'for_review')).toBe(false)
  })

  it('denies completed → open', () => {
    expect(canTransitionTo('completed', 'open')).toBe(false)
  })

  it('denies completed → for_review', () => {
    expect(canTransitionTo('completed', 'for_review')).toBe(false)
  })

  it('denies completed → completed', () => {
    expect(canTransitionTo('completed', 'completed')).toBe(false)
  })

  it('returns false for null status', () => {
    expect(canTransitionTo(null, 'for_review')).toBe(false)
  })

  it('returns false for undefined status', () => {
    expect(canTransitionTo(undefined, 'for_review')).toBe(false)
  })
})

describe('isEditable', () => {
  it('returns true for open status', () => {
    expect(isEditable('open')).toBe(true)
  })

  it('returns false for for_review status', () => {
    expect(isEditable('for_review')).toBe(false)
  })

  it('returns false for completed status', () => {
    expect(isEditable('completed')).toBe(false)
  })

  it('returns false for null', () => {
    expect(isEditable(null)).toBe(false)
  })
})

describe('isLocked', () => {
  it('returns true for completed status', () => {
    expect(isLocked('completed')).toBe(true)
  })

  it('returns false for open status', () => {
    expect(isLocked('open')).toBe(false)
  })

  it('returns false for for_review status', () => {
    expect(isLocked('for_review')).toBe(false)
  })
})
