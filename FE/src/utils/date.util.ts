import { format, parseISO, isValid } from 'date-fns'

export function formatDate(dateStr: string | null | undefined, pattern = 'dd MMM yyyy'): string {
  if (!dateStr) return '—'
  try {
    const date = parseISO(dateStr)
    return isValid(date) ? format(date, pattern) : '—'
  } catch {
    return '—'
  }
}

export function formatDateTime(dateStr: string | null | undefined): string {
  return formatDate(dateStr, 'dd MMM yyyy HH:mm')
}
