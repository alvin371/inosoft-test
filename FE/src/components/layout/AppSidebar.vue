<script setup lang="ts">
import { useRoute } from 'vue-router'

const route = useRoute()

const navItems = [
  { name: 'Inspections', to: { name: 'inspection.list' }, icon: 'clipboard' },
]
</script>

<template>
  <aside class="w-64 bg-gray-900 text-white flex flex-col h-full">
    <div class="px-6 py-4 border-b border-gray-700">
      <h1 class="text-lg font-bold text-white">IIMS</h1>
      <p class="text-xs text-gray-400 mt-0.5">Inspection Management</p>
    </div>

    <nav class="flex-1 px-3 py-4 space-y-1">
      <RouterLink
        v-for="item in navItems"
        :key="item.name"
        :to="item.to"
        :class="[
          'flex items-center gap-3 px-3 py-2 rounded-md text-sm font-medium transition-colors',
          route.name?.toString().startsWith('inspection')
            ? 'bg-blue-600 text-white'
            : 'text-gray-300 hover:bg-gray-700 hover:text-white',
        ]"
      >
        <svg class="h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
        </svg>
        {{ item.name }}
      </RouterLink>
    </nav>
  </aside>
</template>
