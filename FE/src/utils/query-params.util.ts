export function omitEmptyQueryParams<T extends object>(params?: T): Partial<T> | undefined {
  if (!params) {
    return undefined
  }

  const filteredEntries = Object.entries(params as Record<string, unknown>).filter(([, value]) => {
    if (value === '' || value === undefined || value === null) {
      return false
    }

    if (Array.isArray(value)) {
      return value.length > 0
    }

    return true
  })

  if (filteredEntries.length === 0) {
    return undefined
  }

  return Object.fromEntries(filteredEntries) as Partial<T>
}
