<script setup lang="ts">
import BaseBadge from '@/components/base/BaseBadge.vue'
import { STATUS_LABELS, STATUS_COLORS } from '@/constants/inspection.constants'
import type { InspectionStatus } from '@/types/inspection.types'

interface Props {
  status: InspectionStatus
}

const props = defineProps<Props>()

const label = STATUS_LABELS[props.status]
const color = STATUS_COLORS[props.status] as 'blue' | 'yellow' | 'green'
</script>

<template>
  <BaseBadge :label="label" :color="color" />
</template>
