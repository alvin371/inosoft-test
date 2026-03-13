import client from '../client'
import { ENDPOINTS } from '@/constants/api.constants'
import type { ApiListResponse, ApiDetailResponse } from '@/types/api.types'
import { omitEmptyQueryParams } from '@/utils/query-params.util'
import type { MasterItem } from '@/types/master.types'
import type {
  InspectionListItem,
  InspectionListParams,
  InspectionDetail,
  CreateInspectionPayload,
  UpdateInspectionPayload,
  StoreItemResultsPayload,
  InspectionItem,
  OrderInformationOptionsParams,
  OrderInformationOptionsResponse,
} from '@/types/inspection.types'

export const inspectionApi = {
  list(params?: InspectionListParams): Promise<ApiListResponse<InspectionListItem>> {
    return client.get(ENDPOINTS.INSPECTIONS, {
      params: omitEmptyQueryParams(params),
    }) as Promise<ApiListResponse<InspectionListItem>>
  },

  detail(id: string): Promise<ApiDetailResponse<InspectionDetail>> {
    return client.get(`${ENDPOINTS.INSPECTIONS}/${id}`) as Promise<ApiDetailResponse<InspectionDetail>>
  },

  relatedToOptions(params?: { search?: string; location_id?: string }): Promise<ApiListResponse<MasterItem>> {
    return client.get(ENDPOINTS.INSPECTION_OPTIONS.RELATED_TO, {
      params: omitEmptyQueryParams(params),
    }) as Promise<ApiListResponse<MasterItem>>
  },

  async orderInformationOptions(params: OrderInformationOptionsParams): Promise<OrderInformationOptionsResponse> {
    const response = await client.get(ENDPOINTS.INSPECTION_OPTIONS.ORDER_INFORMATION, {
      params: omitEmptyQueryParams(params),
    }) as ApiListResponse<MasterItem>

    return {
      items: response.items ?? [],
      available_qty: response.meta?.available_qty ?? null,
    }
  },

  create(payload: CreateInspectionPayload): Promise<ApiDetailResponse<InspectionDetail>> {
    return client.post(ENDPOINTS.INSPECTIONS, payload) as Promise<ApiDetailResponse<InspectionDetail>>
  },

  update(id: string, payload: UpdateInspectionPayload): Promise<ApiDetailResponse<InspectionDetail>> {
    return client.put(`${ENDPOINTS.INSPECTIONS}/${id}`, payload) as Promise<ApiDetailResponse<InspectionDetail>>
  },

  submit(id: string, comment?: string | null): Promise<ApiDetailResponse<InspectionDetail>> {
    return client.patch(`${ENDPOINTS.INSPECTIONS}/${id}/submit`, { comment }) as Promise<ApiDetailResponse<InspectionDetail>>
  },

  approve(id: string, comment?: string | null): Promise<ApiDetailResponse<InspectionDetail>> {
    return client.patch(`${ENDPOINTS.INSPECTIONS}/${id}/approve`, { comment }) as Promise<ApiDetailResponse<InspectionDetail>>
  },

  complete(id: string, comment?: string | null): Promise<ApiDetailResponse<InspectionDetail>> {
    return client.patch(`${ENDPOINTS.INSPECTIONS}/${id}/complete`, { comment }) as Promise<ApiDetailResponse<InspectionDetail>>
  },

  returnToOpen(id: string, comment?: string | null): Promise<ApiDetailResponse<InspectionDetail>> {
    return client.patch(`${ENDPOINTS.INSPECTIONS}/${id}/return`, { comment }) as Promise<ApiDetailResponse<InspectionDetail>>
  },

  bulkDelete(ids: string[]): Promise<ApiDetailResponse<null>> {
    return client.patch(`${ENDPOINTS.INSPECTIONS}/delete`, { ids }) as Promise<ApiDetailResponse<null>>
  },

  storeItemResults(
    inspectionId: string,
    itemId: string,
    payload: StoreItemResultsPayload,
  ): Promise<ApiDetailResponse<InspectionItem>> {
    return client.post(
      `${ENDPOINTS.INSPECTIONS}/${inspectionId}/items/${itemId}/results`,
      payload,
    ) as Promise<ApiDetailResponse<InspectionItem>>
  },
}
