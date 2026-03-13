import { http, HttpResponse } from 'msw'
import { inspectionListResponse, inspectionDetailResponse, inspectionDetailFixture } from '../fixtures/inspections.fixture'

const BASE = 'http://localhost:8000/api/v1'

export const inspectionHandlers = [
  http.get(`${BASE}/inspections`, () => HttpResponse.json(inspectionListResponse)),

  http.get(`${BASE}/inspections/:id`, ({ params }) => {
    const id = params['id'] as string
    if (id === 'insp-1') {
      return HttpResponse.json(inspectionDetailResponse)
    }
    return HttpResponse.json({ success: false, error_message: 'Not found', errors: null, status_code: 404 }, { status: 404 })
  }),

  http.post(`${BASE}/inspections`, () =>
    HttpResponse.json(
      {
        success: true,
        status_code: 201,
        message: 'Success create inspection.',
        version: '1.0.0',
        data: { ...inspectionDetailFixture, id: 'insp-new', request_no: 'REQ-NEW' },
      },
      { status: 201 },
    ),
  ),

  http.put(`${BASE}/inspections/:id`, () => HttpResponse.json(inspectionDetailResponse)),

  http.patch(`${BASE}/inspections/:id/submit`, () =>
    HttpResponse.json({
      ...inspectionDetailResponse,
      data: { ...inspectionDetailFixture, status: 'for_review' },
    }),
  ),

  http.patch(`${BASE}/inspections/:id/approve`, () =>
    HttpResponse.json({
      ...inspectionDetailResponse,
      data: { ...inspectionDetailFixture, status: 'for_review' },
    }),
  ),

  http.patch(`${BASE}/inspections/:id/complete`, () =>
    HttpResponse.json({
      ...inspectionDetailResponse,
      data: { ...inspectionDetailFixture, status: 'completed' },
    }),
  ),

  http.patch(`${BASE}/inspections/:id/return`, () =>
    HttpResponse.json({
      ...inspectionDetailResponse,
      data: { ...inspectionDetailFixture, status: 'open' },
    }),
  ),

  http.patch(`${BASE}/inspections/delete`, () =>
    HttpResponse.json({
      success: true,
      status_code: 200,
      message: 'Inspections deleted successfully.',
      version: '1.0.0',
      data: null,
    }),
  ),
]
