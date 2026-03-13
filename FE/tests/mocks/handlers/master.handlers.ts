import { http, HttpResponse } from 'msw'
import { masterResponses } from '../fixtures/master.fixture'

const BASE = 'http://localhost:8000/api/v1'

export const masterHandlers = [
  http.get(`${BASE}/master/service-types`, () => HttpResponse.json(masterResponses.serviceTypes)),
  http.get(`${BASE}/master/locations`, () => HttpResponse.json(masterResponses.locations)),
  http.get(`${BASE}/master/customers`, () => HttpResponse.json(masterResponses.customers)),
  http.get(`${BASE}/master/conditions`, () => HttpResponse.json(masterResponses.conditions)),
  http.get(`${BASE}/master/owners`, () => HttpResponse.json(masterResponses.owners)),
  http.get(`${BASE}/master/allocations`, () => HttpResponse.json(masterResponses.allocations)),
  http.get(`${BASE}/master/inventory-items`, () => HttpResponse.json(masterResponses.inventoryItems)),
  http.get(`${BASE}/master/scope-of-works`, () => HttpResponse.json(masterResponses.scopeOfWorks)),
  http.get(`${BASE}/master/inspection-parameters`, () => HttpResponse.json(masterResponses.inspectionParameters)),
]
