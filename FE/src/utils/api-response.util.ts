import type { ApiError } from '@/types/api.types'
import axios from 'axios'

export function normalizeError(error: unknown): ApiError {
  if (axios.isAxiosError(error) && error.response?.data) {
    const data = error.response.data as Partial<ApiError>
    return {
      success: false,
      error_message: data.error_message ?? error.message ?? 'An error occurred',
      errors: data.errors ?? null,
      status_code: data.status_code ?? error.response.status,
    }
  }

  if (error instanceof Error) {
    return {
      success: false,
      error_message: error.message,
      errors: null,
      status_code: 0,
    }
  }

  return {
    success: false,
    error_message: 'An unexpected error occurred',
    errors: null,
    status_code: 0,
  }
}
