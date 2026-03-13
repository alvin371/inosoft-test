<script setup lang="ts">
import { ref, onMounted } from 'vue'
import AppLayout from '@/components/layout/AppLayout.vue'
import BaseButton from '@/components/base/BaseButton.vue'
import AppSkeleton from '@/components/feedback/AppSkeleton.vue'
import AppErrorState from '@/components/feedback/AppErrorState.vue'
import AppEmptyState from '@/components/feedback/AppEmptyState.vue'
import BasePagination from '@/components/base/BasePagination.vue'
import InspectionTable from '../components/InspectionTable.vue'
import InspectionFilters from '../components/InspectionFilters.vue'
import { useInspectionList } from '../composables/useInspectionList'
import { inspectionApi } from '@/api/modules/inspection.api'
import type { InspectionListItem, InspectionDetail, InspectionStatus } from '@/types/inspection.types'

const {
  items,
  pagination,
  filters,
  isLoading,
  isSubmitting,
  error,
  fetchList,
  applyFilter,
  changePage,
  navigateToDetail,
  navigateToEdit,
  navigateToCreate,
  submitInspection,
} = useInspectionList()

// --- Tabs ---

type TabKey = 'open' | 'for_review' | 'completed' | 'pending_journal'

const tabs: { key: TabKey; label: string; status: InspectionStatus | '' }[] = [
  { key: 'open', label: 'Open', status: 'open' },
  { key: 'for_review', label: 'For Review', status: 'for_review' },
  { key: 'completed', label: 'Completed', status: 'completed' },
  { key: 'pending_journal', label: 'Pending Journal', status: '' },
]

const activeTab = ref<TabKey>('open')

async function switchTab(tab: (typeof tabs)[number]) {
  activeTab.value = tab.key
  expandedRows.value = new Set()
  if (tab.key !== 'pending_journal') {
    await applyFilter({ status: tab.status })
  }
}

// --- Accordion state ---

const expandedRows = ref<Set<string>>(new Set())
const loadingRows = ref<Set<string>>(new Set())
const rowDetails = ref<Record<string, InspectionDetail>>({})

async function toggleRow(item: InspectionListItem) {
  const id = item.id
  if (expandedRows.value.has(id)) {
    const next = new Set(expandedRows.value)
    next.delete(id)
    expandedRows.value = next
  } else {
    expandedRows.value = new Set([...expandedRows.value, id])
    if (!rowDetails.value[id]) {
      loadingRows.value = new Set([...loadingRows.value, id])
      try {
        const res = await inspectionApi.detail(id)
        rowDetails.value = { ...rowDetails.value, [id]: res.data }
      } finally {
        const next = new Set(loadingRows.value)
        next.delete(id)
        loadingRows.value = next
      }
    }
  }
}

function handleRowClick(item: InspectionListItem) {
  navigateToDetail(item.id)
}

function handleSeeDetail(item: InspectionListItem) {
  navigateToDetail(item.id)
}

function handleEdit(item: InspectionListItem) {
  navigateToEdit(item.id)
}

function handleSubmitForReview(item: InspectionListItem) {
  void submitInspection(item.id)
}

function handleSearch(value: string) {
  void applyFilter({ search: value })
}

onMounted(() => {
  void applyFilter({ status: 'open' })
})
</script>

<template>
  <AppLayout>
    <template #breadcrumb>
      <nav class="flex items-center gap-1 text-sm">
        <span class="text-gray-500">Quality &amp; HSE</span>
        <span class="text-gray-400">/</span>
        <span class="text-gray-500">Inspection</span>
        <span class="text-gray-400">/</span>
        <span class="font-medium text-gray-900">Inspection Record</span>
      </nav>
    </template>

    <template #actions>
      <BaseButton variant="primary" size="sm" @click="navigateToCreate">
        + Create Request
      </BaseButton>
    </template>

    <div class="space-y-4">
      <h1 class="text-xl font-semibold text-gray-900">Inspection Dashboard</h1>

      <!-- Tabs -->
      <div class="border-b border-gray-200">
        <nav class="-mb-px flex gap-6">
          <button
            v-for="tab in tabs"
            :key="tab.key"
            class="pb-3 text-sm font-medium border-b-2 transition-colors whitespace-nowrap"
            :class="
              activeTab === tab.key
                ? 'border-teal-600 text-teal-600'
                : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'
            "
            @click="switchTab(tab)"
          >
            {{ tab.label }}
            <span
              v-if="activeTab === tab.key && pagination.total > 0"
              class="ml-1.5 inline-flex items-center justify-center px-1.5 py-0.5 text-xs rounded-full bg-teal-100 text-teal-700"
            >
              {{ pagination.total }}
            </span>
          </button>
        </nav>
      </div>

      <!-- Search + Filter bar -->
      <InspectionFilters :filters="filters" @search="handleSearch" />

      <!-- Pending Journal placeholder -->
      <AppEmptyState
        v-if="activeTab === 'pending_journal'"
        title="Pending Journal"
        description="This feature is not yet available."
      />

      <!-- Loading -->
      <AppSkeleton v-else-if="isLoading" :rows="8" />

      <!-- Error -->
      <AppErrorState
        v-else-if="error"
        :message="error.error_message"
        @retry="fetchList()"
      />

      <!-- Empty -->
      <AppEmptyState
        v-else-if="items.length === 0"
        title="No inspections found"
        description="No inspections match the selected filter."
      />

      <!-- Table + Pagination -->
      <div v-else class="border border-gray-200 rounded-lg overflow-hidden">
        <InspectionTable
          :items="items"
          :expanded-rows="expandedRows"
          :loading-rows="loadingRows"
          :row-details="rowDetails"
          :action-loading="isSubmitting"
          @toggle-row="toggleRow"
          @row-click="handleRowClick"
          @see-detail="handleSeeDetail"
          @submit-review="handleSubmitForReview"
          @edit="handleEdit"
        />
        <BasePagination :meta="pagination" @page-change="changePage" />
      </div>
    </div>
  </AppLayout>
</template>
