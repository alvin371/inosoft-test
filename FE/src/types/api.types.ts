export interface PaginationMeta {
  total: number
  total_page: number
  page: number
  per_page: number
  available_qty?: number | null
}

export interface ApiListResponse<T> {
  items: T[]
  meta: PaginationMeta
  status_code: number
  success: boolean
  message: string
  version: string
}

export interface ApiDetailResponse<T> {
  data: T
  status_code: number
  success: boolean
  message: string
  version: string
}

export interface ApiError {
  success: false
  error_message: string
  errors: Record<string, string[]> | null
  status_code: number
  version?: string
}
