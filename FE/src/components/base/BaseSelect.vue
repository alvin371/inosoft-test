<script setup lang="ts">
import type { MasterItem } from '@/types/master.types'

interface SelectOption {
  id?: string
  value?: string
  label: string
}

interface Props {
  modelValue: string | null | undefined
  options: (MasterItem | SelectOption)[]
  placeholder?: string
  label?: string
  error?: string
  disabled?: boolean
  id?: string
}

withDefaults(defineProps<Props>(), {
  placeholder: 'Select an option',
  label: '',
  error: '',
  disabled: false,
  id: '',
})

defineEmits<{ 'update:modelValue': [value: string] }>()

function getOptionValue(option: MasterItem | SelectOption): string {
  return (option as MasterItem).value ?? (option as SelectOption).id ?? ''
}
</script>

<template>
  <div class="flex flex-col gap-1">
    <label v-if="label" :for="id" class="text-sm font-medium text-gray-700">{{ label }}</label>
    <select
      :id="id"
      :value="modelValue ?? ''"
      :disabled="disabled"
      :class="[
        'block w-full rounded-md border px-3 py-2 text-sm shadow-sm transition-colors',
        'focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500',
        'disabled:bg-gray-100 disabled:cursor-not-allowed',
        error ? 'border-red-300 text-red-900' : 'border-gray-300 text-gray-900',
      ]"
      @change="$emit('update:modelValue', ($event.target as HTMLSelectElement).value)"
    >
      <option value="" disabled>{{ placeholder }}</option>
      <option v-for="option in options" :key="getOptionValue(option)" :value="getOptionValue(option)">
        {{ option.label }}
      </option>
    </select>
    <p v-if="error" class="text-xs text-red-600">{{ error }}</p>
  </div>
</template>
