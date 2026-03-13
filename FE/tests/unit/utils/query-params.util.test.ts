import { omitEmptyQueryParams } from '@/utils/query-params.util'

describe('omitEmptyQueryParams', () => {
  it('removes empty string values and keeps populated filters', () => {
    expect(
      omitEmptyQueryParams({
        page: 1,
        per_page: 10,
        status: '',
        search: '',
        location_id: '',
        service_type_id: '',
      }),
    ).toEqual({
      page: 1,
      per_page: 10,
    })
  })

  it('returns undefined when params are missing', () => {
    expect(omitEmptyQueryParams()).toBeUndefined()
  })

  it('returns undefined when all params are empty strings', () => {
    expect(
      omitEmptyQueryParams({
        status: '',
        search: '',
      }),
    ).toBeUndefined()
  })
})
