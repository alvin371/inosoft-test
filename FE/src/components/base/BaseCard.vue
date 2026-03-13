<script setup lang="ts">
interface Props {
  title?: string
  loading?: boolean
}

withDefaults(defineProps<Props>(), {
  title: '',
  loading: false,
})
</script>

<template>
  <div class="bg-white rounded-lg border border-gray-200 shadow-sm">
    <div v-if="title || $slots.header" class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
      <h3 v-if="title" class="text-base font-semibold text-gray-900">{{ title }}</h3>
      <slot name="header" />
    </div>
    <div v-if="loading" class="px-6 py-8 flex justify-center">
      <div class="animate-spin h-6 w-6 border-2 border-blue-600 border-t-transparent rounded-full" />
    </div>
    <div v-else class="px-6 py-4">
      <slot />
    </div>
    <div v-if="$slots.footer" class="px-6 py-4 border-t border-gray-200 bg-gray-50 rounded-b-lg">
      <slot name="footer" />
    </div>
  </div>
</template>
