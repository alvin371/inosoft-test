<script setup lang="ts">
import { computed } from 'vue'
import BaseButton from '@/components/base/BaseButton.vue'
import { useWorkflow } from '@/composables/useWorkflow'
import type { InspectionDetail } from '@/types/inspection.types'

interface Props {
  inspection: InspectionDetail | null
  loading?: boolean
}

const props = withDefaults(defineProps<Props>(), {
  loading: false,
})

defineEmits<{
  submit: []
  approve: []
  complete: []
  return: []
}>()

const inspectionRef = computed(() => props.inspection)
const { canSubmit, canComplete, canReturn, canEdit: _canEdit } = useWorkflow(inspectionRef)

const hasAnyAction = computed(() => canSubmit.value || canComplete.value || canReturn.value)
</script>

<template>
  <div v-if="hasAnyAction" class="flex gap-2 flex-wrap">
    <BaseButton
      v-if="canSubmit"
      variant="primary"
      :loading="loading"
      @click="$emit('submit')"
    >
      Submit for Review
    </BaseButton>

    <BaseButton
      v-if="canComplete"
      variant="primary"
      :loading="loading"
      @click="$emit('complete')"
    >
      Complete
    </BaseButton>

    <BaseButton
      v-if="canReturn"
      variant="secondary"
      :loading="loading"
      @click="$emit('return')"
    >
      Return for Revision
    </BaseButton>
  </div>
</template>
