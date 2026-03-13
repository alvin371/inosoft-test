<script setup lang="ts">
interface Props {
  modelValue: string | null | undefined
  placeholder?: string
  label?: string
  error?: string
  disabled?: boolean
  rows?: number
  id?: string
}

withDefaults(defineProps<Props>(), {
  placeholder: '',
  label: '',
  error: '',
  disabled: false,
  rows: 4,
  id: '',
})

defineEmits<{ 'update:modelValue': [value: string] }>()
</script>

<template>
  <div class="flex flex-col gap-1">
    <label v-if="label" :for="id" class="text-sm font-medium text-gray-700">{{ label }}</label>
    <textarea
      :id="id"
      :value="modelValue ?? ''"
      :placeholder="placeholder"
      :disabled="disabled"
      :rows="rows"
      :class="[
        'block w-full rounded-md border px-3 py-2 text-sm shadow-sm transition-colors resize-none',
        'focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500',
        'disabled:bg-gray-100 disabled:cursor-not-allowed',
        error ? 'border-red-300 text-red-900' : 'border-gray-300 text-gray-900',
      ]"
      @input="$emit('update:modelValue', ($event.target as HTMLTextAreaElement).value)"
    />
    <p v-if="error" class="text-xs text-red-600">{{ error }}</p>
  </div>
</template>
