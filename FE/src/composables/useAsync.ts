import { ref } from 'vue'
import type { Ref } from 'vue'
import type { ApiError } from '@/types/api.types'

export interface UseAsyncReturn<T> {
  isLoading: Ref<boolean>
  error: Ref<ApiError | null>
  execute: (fn: () => Promise<T>) => Promise<T | undefined>
}

export function useAsync<T>(): UseAsyncReturn<T> {
  const isLoading = ref(false)
  const error = ref<ApiError | null>(null)

  async function execute(fn: () => Promise<T>): Promise<T | undefined> {
    isLoading.value = true
    error.value = null
    try {
      return await fn()
    } catch (err) {
      error.value = err as ApiError
      return undefined
    } finally {
      isLoading.value = false
    }
  }

  return { isLoading, error, execute }
}
