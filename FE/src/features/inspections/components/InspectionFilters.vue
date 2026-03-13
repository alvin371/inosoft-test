<script setup lang="ts">
import { ref, watch } from 'vue'
import type { InspectionFilters } from '@/types/inspection.types'

interface Props {
  filters: InspectionFilters
}

const props = defineProps<Props>()

const emit = defineEmits<{
  search: [value: string]
  filter: []
  export: []
}>()

const searchValue = ref(props.filters.search)

let debounceTimer: ReturnType<typeof setTimeout>

let skipNext = false

watch(searchValue, (val) => {
  if (skipNext) {
    skipNext = false
    return
  }
  clearTimeout(debounceTimer)
  debounceTimer = setTimeout(() => {
    emit('search', val)
  }, 300)
})

watch(
  () => props.filters.search,
  (val) => {
    if (searchValue.value === val) return
    skipNext = true
    searchValue.value = val
  },
)
</script>

<template>
  <div class="flex items-center gap-3">
    <!-- Search input -->
    <div class="relative flex-1">
      <span class="absolute inset-y-0 left-3 flex items-center pointer-events-none text-gray-400">
        <svg
          xmlns="http://www.w3.org/2000/svg"
          class="h-4 w-4"
          fill="none"
          viewBox="0 0 24 24"
          stroke="currentColor"
          stroke-width="2"
        >
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            d="M21 21l-4.35-4.35M17 11A6 6 0 1 1 5 11a6 6 0 0 1 12 0z"
          />
        </svg>
      </span>
      <input
        v-model="searchValue"
        type="text"
        placeholder="Search by request number, location or type…"
        class="w-full pl-9 pr-3 py-2 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-transparent"
      />
    </div>

    <!-- Filter button -->
    <button
      class="flex items-center gap-2 px-3 py-2 text-sm font-medium text-gray-700 border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors"
      @click="$emit('filter')"
    >
      <svg
        xmlns="http://www.w3.org/2000/svg"
        class="h-4 w-4"
        fill="none"
        viewBox="0 0 24 24"
        stroke="currentColor"
        stroke-width="2"
      >
        <path stroke-linecap="round" stroke-linejoin="round" d="M3 4h18M7 8h10M11 12h2" />
      </svg>
      Filter
    </button>

    <!-- Export button -->
    <button
      class="flex items-center gap-2 px-3 py-2 text-sm font-medium text-gray-700 border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors"
      @click="$emit('export')"
    >
      <svg
        xmlns="http://www.w3.org/2000/svg"
        class="h-4 w-4"
        fill="none"
        viewBox="0 0 24 24"
        stroke="currentColor"
        stroke-width="2"
      >
        <path
          stroke-linecap="round"
          stroke-linejoin="round"
          d="M4 16v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-2M7 10l5 5 5-5M12 15V3"
        />
      </svg>
      Export
    </button>
  </div>
</template>
