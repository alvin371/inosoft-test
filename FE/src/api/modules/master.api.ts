import client from '../client'
import { ENDPOINTS } from '@/constants/api.constants'
import type { ApiDetailResponse, ApiListResponse } from '@/types/api.types'
import type { MasterItem, ScopeOfWorkDetail } from '@/types/master.types'
import { omitEmptyQueryParams } from '@/utils/query-params.util'

interface MasterListParams {
  search?: string
  service_type_id?: string
}

export const masterApi = {
  serviceTypes(params?: MasterListParams): Promise<ApiListResponse<MasterItem>> {
    return client.get(ENDPOINTS.MASTER.SERVICE_TYPES, {
      params: omitEmptyQueryParams(params),
    }) as Promise<ApiListResponse<MasterItem>>
  },

  locations(params?: MasterListParams): Promise<ApiListResponse<MasterItem>> {
    return client.get(ENDPOINTS.MASTER.LOCATIONS, {
      params: omitEmptyQueryParams(params),
    }) as Promise<ApiListResponse<MasterItem>>
  },

  customers(params?: MasterListParams): Promise<ApiListResponse<MasterItem>> {
    return client.get(ENDPOINTS.MASTER.CUSTOMERS, {
      params: omitEmptyQueryParams(params),
    }) as Promise<ApiListResponse<MasterItem>>
  },

  conditions(params?: MasterListParams): Promise<ApiListResponse<MasterItem>> {
    return client.get(ENDPOINTS.MASTER.CONDITIONS, {
      params: omitEmptyQueryParams(params),
    }) as Promise<ApiListResponse<MasterItem>>
  },

  owners(params?: MasterListParams): Promise<ApiListResponse<MasterItem>> {
    return client.get(ENDPOINTS.MASTER.OWNERS, {
      params: omitEmptyQueryParams(params),
    }) as Promise<ApiListResponse<MasterItem>>
  },

  allocations(params?: MasterListParams): Promise<ApiListResponse<MasterItem>> {
    return client.get(ENDPOINTS.MASTER.ALLOCATIONS, {
      params: omitEmptyQueryParams(params),
    }) as Promise<ApiListResponse<MasterItem>>
  },

  inventoryItems(params?: MasterListParams): Promise<ApiListResponse<MasterItem>> {
    return client.get(ENDPOINTS.MASTER.INVENTORY_ITEMS, {
      params: omitEmptyQueryParams(params),
    }) as Promise<ApiListResponse<MasterItem>>
  },

  scopeOfWorks(params?: MasterListParams): Promise<ApiListResponse<MasterItem>> {
    return client.get(ENDPOINTS.MASTER.SCOPE_OF_WORKS, {
      params: omitEmptyQueryParams(params),
    }) as Promise<ApiListResponse<MasterItem>>
  },

  scopeOfWorkDetail(id: string): Promise<ApiDetailResponse<ScopeOfWorkDetail>> {
    return client.get(`${ENDPOINTS.MASTER.SCOPE_OF_WORKS}/${id}`) as Promise<ApiDetailResponse<ScopeOfWorkDetail>>
  },

  inspectionParameters(params?: MasterListParams): Promise<ApiListResponse<MasterItem>> {
    return client.get(ENDPOINTS.MASTER.INSPECTION_PARAMETERS, {
      params: omitEmptyQueryParams(params),
    }) as Promise<ApiListResponse<MasterItem>>
  },

  lots(params?: MasterListParams): Promise<ApiListResponse<MasterItem>> {
    return client.get(ENDPOINTS.MASTER.LOTS, {
      params: omitEmptyQueryParams(params),
    }) as Promise<ApiListResponse<MasterItem>>
  },
}
