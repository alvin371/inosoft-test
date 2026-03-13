<script setup lang="ts">
interface Props {
  modelValue: string | null | undefined
  placeholder?: string
  label?: string
  error?: string
  disabled?: boolean
  type?: string
  id?: string
}

withDefaults(defineProps<Props>(), {
  placeholder: '',
  label: '',
  error: '',
  disabled: false,
  type: 'text',
  id: '',
})

defineEmits<{ 'update:modelValue': [value: string] }>()
</script>

<template>
  <div class="flex flex-col gap-1">
    <label v-if="label" :for="id" class="text-sm font-medium text-gray-700">{{ label }}</label>
    <input
      :id="id"
      :value="modelValue ?? ''"
      :type="type"
      :placeholder="placeholder"
      :disabled="disabled"
      :class="[
        'block w-full rounded-md border px-3 py-2 text-sm shadow-sm transition-colors',
        'focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500',
        'disabled:bg-gray-100 disabled:cursor-not-allowed',
        error ? 'border-red-300 text-red-900' : 'border-gray-300 text-gray-900',
      ]"
      @input="$emit('update:modelValue', ($event.target as HTMLInputElement).value)"
    />
    <p v-if="error" class="text-xs text-red-600">{{ error }}</p>
  </div>
</template>
