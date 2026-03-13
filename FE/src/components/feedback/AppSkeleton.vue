<script setup lang="ts">
interface Props {
  rows?: number
}

withDefaults(defineProps<Props>(), {
  rows: 5,
})
</script>

<template>
  <div class="space-y-3 animate-pulse">
    <div v-for="i in rows" :key="i" class="flex gap-4">
      <div class="h-4 bg-gray-200 rounded flex-1" />
      <div class="h-4 bg-gray-200 rounded w-24" />
      <div class="h-4 bg-gray-200 rounded w-20" />
    </div>
  </div>
</template>
