<script setup lang="ts">
interface Props {
  size?: 'sm' | 'md' | 'lg'
  fullPage?: boolean
}

withDefaults(defineProps<Props>(), {
  size: 'md',
  fullPage: false,
})

const sizeMap = { sm: 'h-4 w-4', md: 'h-8 w-8', lg: 'h-12 w-12' }
</script>

<template>
  <div :class="[fullPage ? 'fixed inset-0 flex items-center justify-center bg-white/80 z-50' : 'flex items-center justify-center py-8']">
    <div
      :class="['animate-spin border-2 border-blue-600 border-t-transparent rounded-full', sizeMap[size]]"
      role="status"
      aria-label="Loading"
    />
  </div>
</template>
