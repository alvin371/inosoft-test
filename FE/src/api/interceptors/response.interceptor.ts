import type { AxiosInstance } from 'axios'
import { normalizeError } from '@/utils/api-response.util'

export function attachResponseInterceptor(client: AxiosInstance): void {
  client.interceptors.response.use(
    (response) => response.data,
    (error: unknown) => {
      const normalized = normalizeError(error)
      return Promise.reject(normalized)
    },
  )
}
