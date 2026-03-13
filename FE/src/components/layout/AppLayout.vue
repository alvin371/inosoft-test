<script setup lang="ts">
import AppHeader from './AppHeader.vue'
</script>

<template>
  <div class="flex flex-col h-screen overflow-hidden bg-gray-100">
    <AppHeader>
      <template v-if="$slots.breadcrumb" #breadcrumb>
        <slot name="breadcrumb" />
      </template>
      <template v-if="$slots.actions" #actions>
        <slot name="actions" />
      </template>
    </AppHeader>
      <main class="flex-1 overflow-auto p-6">
        <slot />
      </main>
  </div>
</template>
