import * as yup from 'yup'
import type { InferType } from 'yup'

export const inspectionCreateSchema = yup.object({
  service_type_id: yup.string().required('Service type is required'),
  scope_of_work_id: yup.string().nullable().optional(),
  location_id: yup.string().required('Location is required'),
  related_to_id: yup.string().nullable().optional(),
  charge_to_customer: yup.boolean().optional(),
  customer_id: yup.string().nullable().optional(),
  dc_code: yup.string().nullable().max(100).optional(),
  estimated_completion_date: yup.string().nullable().optional(),
  note_to_yard: yup.string().nullable().optional(),
  action: yup.mixed<'save_open' | 'submit'>().oneOf(['save_open', 'submit']).required(),
  comment: yup.string().nullable().optional(),
  items: yup
    .array(
      yup.object({
        inventory_item_id: yup.string().required('Item is required'),
        remarks: yup.string().nullable().optional(),
        sort_order: yup.number().nullable().optional(),
        lots: yup
          .array(
            yup.object({
              lot_id: yup.string().required('Lot is required'),
              allocation_id: yup.string().nullable().optional(),
              owner_id: yup.string().nullable().optional(),
              condition_id: yup.string().nullable().optional(),
              available_qty: yup.number().nullable().optional(),
              qty_required: yup
                .number()
                .typeError('Quantity must be a number')
                .positive('Quantity must be greater than zero')
                .required('Quantity is required'),
              inspection_required: yup.boolean().optional().default(true),
              remarks: yup.string().nullable().optional(),
            }),
          )
          .min(1, 'At least one lot is required')
          .required(),
      }),
    )
    .min(1, 'At least one item is required')
    .required(),
})

export type InspectionCreateFormValues = InferType<typeof inspectionCreateSchema>
