<script setup lang="ts">
interface Props {
  message?: string
  showRetry?: boolean
}

withDefaults(defineProps<Props>(), {
  message: 'Something went wrong. Please try again.',
  showRetry: true,
})

defineEmits<{ retry: [] }>()
</script>

<template>
  <div class="flex flex-col items-center justify-center py-12 text-center">
    <div class="mb-4 flex items-center justify-center h-12 w-12 rounded-full bg-red-100">
      <svg class="h-6 w-6 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z" />
      </svg>
    </div>
    <p class="text-gray-900 font-medium">{{ message }}</p>
    <button
      v-if="showRetry"
      class="mt-4 text-sm text-blue-600 hover:text-blue-700 underline"
      @click="$emit('retry')"
    >
      Try again
    </button>
  </div>
</template>
