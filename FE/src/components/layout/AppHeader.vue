<script setup lang="ts">
import { useRoute } from 'vue-router'

const route = useRoute()
</script>

<template>
  <header class="bg-white border-b border-gray-200 px-6 py-4 flex items-center gap-4">
    <div class="flex-1">
      <slot name="breadcrumb">
        <h2 class="text-lg font-semibold text-gray-900">{{ route.meta?.title ?? 'Inspections' }}</h2>
      </slot>
    </div>
    <slot name="actions" />
  </header>
</template>
