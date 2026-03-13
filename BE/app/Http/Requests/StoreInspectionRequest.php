<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreInspectionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'service_type_id' => ['required', 'uuid', 'exists:service_types,id'],
            'scope_of_work_id' => ['nullable', 'uuid', 'exists:scope_of_works,id'],
            'location_id' => ['required', 'uuid', 'exists:locations,id'],
            'related_to_id' => ['nullable', 'uuid', 'exists:lots,id'],
            'charge_to_customer' => ['boolean'],
            'customer_id' => ['required_if:charge_to_customer,true', 'nullable', 'uuid', 'exists:customers,id'],
            'dc_code' => ['nullable', 'string', 'max:100'],
            'estimated_completion_date' => ['nullable', 'date'],
            'note_to_yard' => ['nullable', 'string'],
            'action' => ['required', 'in:save_open,submit'],
            'comment' => ['nullable', 'string'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.inventory_item_id' => ['required', 'uuid', 'exists:inventory_items,id'],
            'items.*.remarks' => ['nullable', 'string'],
            'items.*.sort_order' => ['nullable', 'integer'],
            'items.*.lots' => ['required', 'array', 'min:1'],
            'items.*.lots.*.lot_id' => ['required', 'uuid', 'exists:lots,id'],
            'items.*.lots.*.allocation_id' => ['nullable', 'uuid', 'exists:allocations,id'],
            'items.*.lots.*.owner_id' => ['nullable', 'uuid', 'exists:owners,id'],
            'items.*.lots.*.condition_id' => ['nullable', 'uuid', 'exists:conditions,id'],
            'items.*.lots.*.available_qty' => ['nullable', 'numeric', 'gte:0'],
            'items.*.lots.*.qty_required' => ['required', 'numeric', 'gt:0'],
            'items.*.lots.*.inspection_required' => ['nullable', 'boolean'],
            'items.*.lots.*.remarks' => ['nullable', 'string'],
            'charges' => ['nullable', 'array'],
            'charges.*.service_code' => ['nullable', 'string', 'max:100'],
            'charges.*.service_description' => ['nullable', 'string'],
            'charges.*.qty' => ['required_with:charges', 'numeric', 'gt:0'],
            'charges.*.unit_price' => ['required_with:charges', 'numeric', 'gt:0'],
            'charges.*.currency' => ['nullable', 'string', 'max:10'],
        ];
    }
}
