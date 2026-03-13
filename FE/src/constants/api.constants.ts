export const ENDPOINTS = {
  INSPECTIONS: '/v1/inspections',
  INSPECTION_OPTIONS: {
    RELATED_TO: '/v1/inspections/related-to-options',
    ORDER_INFORMATION: '/v1/inspections/order-information/options',
  },
  MASTER: {
    SERVICE_TYPES: '/v1/master/service-types',
    LOCATIONS: '/v1/master/locations',
    CUSTOMERS: '/v1/master/customers',
    CONDITIONS: '/v1/master/conditions',
    OWNERS: '/v1/master/owners',
    ALLOCATIONS: '/v1/master/allocations',
    INVENTORY_ITEMS: '/v1/master/inventory-items',
    SCOPE_OF_WORKS: '/v1/master/scope-of-works',
    INSPECTION_PARAMETERS: '/v1/master/inspection-parameters',
    LOTS: '/v1/master/lots',
  },
} as const
