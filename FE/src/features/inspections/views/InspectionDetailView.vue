<script setup lang="ts">
import { onMounted } from 'vue'
import { useRoute } from 'vue-router'
import AppLayout from '@/components/layout/AppLayout.vue'
import AppLoader from '@/components/feedback/AppLoader.vue'
import AppErrorState from '@/components/feedback/AppErrorState.vue'
import BaseCard from '@/components/base/BaseCard.vue'
import InspectionDetail from '../components/InspectionDetail.vue'
import InspectionItemsTable from '../components/InspectionItemsTable.vue'
import InspectionWorkflowActions from '../components/InspectionWorkflowActions.vue'
import { useInspectionDetail } from '../composables/useInspectionDetail'

const route = useRoute()
const id = route.params['id'] as string

const {
  detail,
  isLoading,
  isSubmitting,
  error,
  fetchDetail,
  submit,
  approve,
  complete,
  returnToOpen,
} = useInspectionDetail()

onMounted(() => {
  void fetchDetail(id)
})
</script>

<template>
  <AppLayout>
    <template #breadcrumb>
      <div class="flex items-center gap-2 text-sm">
        <RouterLink to="/inspections" class="text-gray-500 hover:text-gray-700">Inspections</RouterLink>
        <span class="text-gray-400">/</span>
        <span class="text-gray-900 font-medium">{{ detail?.request_no ?? 'Detail' }}</span>
      </div>
    </template>

    <template #actions>
      <InspectionWorkflowActions
        v-if="detail"
        :inspection="detail"
        :loading="isSubmitting"
        @submit="submit(id)"
        @approve="approve(id)"
        @complete="complete(id)"
        @return="returnToOpen(id)"
      />
    </template>

    <AppLoader v-if="isLoading" />

    <AppErrorState
      v-else-if="error"
      :message="error.error_message"
      @retry="fetchDetail(id)"
    />

    <div v-else-if="detail" class="space-y-4">
      <InspectionDetail :inspection="detail" />

      <BaseCard title="Inspection Items">
        <InspectionItemsTable :items="detail.items ?? []" />
      </BaseCard>
    </div>
  </AppLayout>
</template>
