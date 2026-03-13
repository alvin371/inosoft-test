<script setup lang="ts">
import { computed } from 'vue'
import type { PaginationMeta } from '@/types/api.types'

interface Props {
  meta: PaginationMeta
}

const props = defineProps<Props>()

defineEmits<{ 'page-change': [page: number] }>()

const fromItem = computed(() => {
  if (props.meta.total === 0) return 0
  return (props.meta.page - 1) * props.meta.per_page + 1
})

const toItem = computed(() => {
  return Math.min(props.meta.page * props.meta.per_page, props.meta.total)
})

const pageRange = computed<(number | '...')[]>(() => {
  const total = props.meta.total_page
  const current = props.meta.page
  if (total <= 7) {
    return Array.from({ length: total }, (_, i) => i + 1)
  }
  const pages: (number | '...')[] = [1]
  if (current > 3) pages.push('...')
  const start = Math.max(2, current - 1)
  const end = Math.min(total - 1, current + 1)
  for (let p = start; p <= end; p++) pages.push(p)
  if (current < total - 2) pages.push('...')
  pages.push(total)
  return pages
})
</script>

<template>
  <div class="flex items-center justify-between px-4 py-3 border-t border-gray-200">
    <p class="text-sm text-gray-500">
      Showing {{ fromItem }}-{{ toItem }} of {{ meta.total }} requests
    </p>
    <div class="flex items-center gap-1">
      <button
        :disabled="meta.page <= 1"
        class="px-2 py-1.5 text-sm border border-gray-300 rounded-md hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed"
        @click="$emit('page-change', meta.page - 1)"
      >
        &#171;
      </button>
      <template v-for="(p, i) in pageRange" :key="i">
        <span v-if="p === '...'" class="px-2 py-1.5 text-sm text-gray-400">…</span>
        <button
          v-else
          class="min-w-[32px] px-2 py-1.5 text-sm border rounded-md transition-colors"
          :class="
            p === meta.page
              ? 'bg-teal-600 text-white border-teal-600'
              : 'border-gray-300 hover:bg-gray-50 text-gray-700'
          "
          @click="$emit('page-change', p)"
        >
          {{ p }}
        </button>
      </template>
      <button
        :disabled="meta.page >= meta.total_page"
        class="px-2 py-1.5 text-sm border border-gray-300 rounded-md hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed"
        @click="$emit('page-change', meta.page + 1)"
      >
        &#187;
      </button>
    </div>
  </div>
</template>
