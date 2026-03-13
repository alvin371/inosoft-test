<script setup lang="ts">
import { computed, onMounted, ref, watch } from 'vue'
import { onClickOutside } from '@vueuse/core'
import type { MasterItem } from '@/types/master.types'

interface SelectOption {
  id?: string
  value?: string
  label: string
  code?: string
  reference_no?: string
}

interface Props {
  modelValue: string | null | undefined
  options?: (MasterItem | SelectOption)[]
  placeholder?: string
  label?: string
  error?: string
  disabled?: boolean
  id?: string
  searchablePlaceholder?: string
  loadOptions?: (search: string) => Promise<(MasterItem | SelectOption)[]>
}

const props = withDefaults(defineProps<Props>(), {
  options: () => [],
  placeholder: 'Select an option',
  label: '',
  error: '',
  disabled: false,
  id: '',
  searchablePlaceholder: 'Search...',
  loadOptions: undefined,
})

const emit = defineEmits<{ 'update:modelValue': [value: string | null] }>()

const rootRef = ref<HTMLElement | null>(null)
const isOpen = ref(false)
const isLoading = ref(false)
const search = ref('')
const asyncOptions = ref<(MasterItem | SelectOption)[]>([])
let searchTimer: ReturnType<typeof setTimeout> | null = null

function getOptionValue(option: MasterItem | SelectOption): string {
  return (option as MasterItem).value ?? (option as SelectOption).id ?? ''
}

const mergedOptions = computed(() => {
  const deduped = new Map<string, MasterItem | SelectOption>()

  for (const option of [...props.options, ...asyncOptions.value]) {
    deduped.set(getOptionValue(option), option)
  }

  return Array.from(deduped.values())
})

const selectedOption = computed(() => mergedOptions.value.find((option) => getOptionValue(option) === (props.modelValue ?? '')) ?? null)

async function refreshOptions(searchTerm = '') {
  if (!props.loadOptions) {
    asyncOptions.value = props.options.filter((option) => {
      const haystack = `${option.label} ${(option as MasterItem).code ?? ''} ${(option as MasterItem).reference_no ?? ''}`.toLowerCase()
      return haystack.includes(searchTerm.toLowerCase())
    })
    return
  }

  isLoading.value = true

  try {
    asyncOptions.value = await props.loadOptions(searchTerm)
  } finally {
    isLoading.value = false
  }
}

function openDropdown() {
  if (props.disabled) {
    return
  }

  isOpen.value = true
  void refreshOptions(search.value)
}

function closeDropdown() {
  isOpen.value = false
  search.value = ''
}

function selectOption(option: MasterItem | SelectOption) {
  emit('update:modelValue', getOptionValue(option) || null)
  closeDropdown()
}

watch(search, (value) => {
  if (!isOpen.value) {
    return
  }

  if (searchTimer) {
    clearTimeout(searchTimer)
  }

  searchTimer = setTimeout(() => {
    void refreshOptions(value)
  }, 250)
})

watch(
  () => props.options,
  (options) => {
    if (!props.loadOptions) {
      asyncOptions.value = options
    }
  },
  { immediate: true, deep: true },
)

onClickOutside(rootRef, () => {
  closeDropdown()
})

onMounted(() => {
  if (props.modelValue) {
    void refreshOptions('')
  }
})
</script>

<template>
  <div ref="rootRef" class="flex flex-col gap-1">
    <label v-if="label" :for="id" class="text-sm font-medium text-gray-700">{{ label }}</label>

    <div class="relative">
      <button
        :id="id"
        type="button"
        :disabled="disabled"
        :class="[
          'flex min-h-10 w-full items-center justify-between rounded-md border px-3 py-2 text-left text-sm shadow-sm transition-colors',
          'focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500',
          'disabled:bg-gray-100 disabled:cursor-not-allowed',
          error ? 'border-red-300 text-red-900' : 'border-gray-300 text-gray-900',
        ]"
        @click="isOpen ? closeDropdown() : openDropdown()"
      >
        <span :class="selectedOption ? 'text-gray-900' : 'text-gray-400'">
          {{ selectedOption?.label ?? placeholder }}
        </span>
        <svg class="h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
        </svg>
      </button>

      <div
        v-if="isOpen"
        class="absolute z-20 mt-1 w-full rounded-md border border-gray-200 bg-white shadow-lg"
      >
        <div class="border-b border-gray-100 p-2">
          <input
            v-model="search"
            type="text"
            class="block w-full rounded-md border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500"
            :placeholder="searchablePlaceholder"
          />
        </div>

        <div class="max-h-60 overflow-y-auto py-1">
          <div v-if="isLoading" class="px-3 py-2 text-sm text-gray-500">
            Loading...
          </div>
          <button
            v-for="option in mergedOptions"
            :key="getOptionValue(option)"
            type="button"
            class="flex w-full items-center justify-between px-3 py-2 text-left text-sm text-gray-700 hover:bg-gray-50"
            @click="selectOption(option)"
          >
            <span>{{ option.label }}</span>
            <span v-if="'code' in option && option.code" class="text-xs text-gray-400">{{ option.code }}</span>
          </button>
          <div v-if="!isLoading && mergedOptions.length === 0" class="px-3 py-2 text-sm text-gray-500">
            No options found.
          </div>
        </div>
      </div>
    </div>

    <p v-if="error" class="text-xs text-red-600">{{ error }}</p>
  </div>
</template>
