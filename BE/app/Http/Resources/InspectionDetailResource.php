<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class InspectionDetailResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $groupedItems = $this->whenLoaded('items', function () {
            return $this->items
                ->sortBy(fn ($item) => [$item->sort_order, $item->created_at])
                ->groupBy('inventory_item_id')
                ->map(function ($items) {
                    $first = $items->first();

                    return [
                        'inventory_item_id' => $first->inventory_item_id,
                        'inventory_item' => $first->inventoryItem ? [
                            'id' => $first->inventoryItem->id,
                            'name' => $first->inventoryItem->name,
                            'code' => $first->inventoryItem->code,
                        ] : null,
                        'item_description_snapshot' => $first->item_description_snapshot,
                        'sort_order' => $first->sort_order,
                        'lots' => $items->map(fn ($item) => [
                            'id' => $item->id,
                            'qty_required' => $item->qty_required,
                            'qty_inspected' => $item->qty_inspected,
                            'qty_passed' => $item->qty_passed,
                            'qty_failed' => $item->qty_failed,
                            'available_qty' => $item->available_qty,
                            'progress_percentage' => $item->progress_percentage,
                            'inspection_required' => $item->inspection_required,
                            'remarks' => $item->remarks,
                            'sort_order' => $item->sort_order,
                            'lot' => $item->lot ? [
                                'id' => $item->lot->id,
                                'name' => $item->lot->lot_no,
                            ] : null,
                            'allocation' => $item->allocation ? [
                                'id' => $item->allocation->id,
                                'name' => $item->allocation->name,
                                'code' => $item->allocation->code,
                            ] : null,
                            'owner' => $item->owner ? [
                                'id' => $item->owner->id,
                                'name' => $item->owner->name,
                                'code' => $item->owner->code,
                            ] : null,
                            'condition' => $item->condition ? [
                                'id' => $item->condition->id,
                                'name' => $item->condition->name,
                                'code' => $item->condition->code,
                            ] : null,
                            'results' => $item->results->map(fn ($result) => [
                                'id' => $result->id,
                                'parameter' => $result->inspectionParameter ? [
                                    'id' => $result->inspectionParameter->id,
                                    'name' => $result->inspectionParameter->name,
                                ] : null,
                                'result_value' => $result->result_value,
                                'result_status' => $result->result_status->value,
                                'notes' => $result->notes,
                                'inspected_at' => $result->inspected_at?->toISOString(),
                            ]),
                        ])->values(),
                    ];
                })
                ->values();
        });

        return [
            'id' => $this->id,
            'request_no' => $this->request_no,
            'status' => $this->status->value,
            'dc_code' => $this->dc_code,
            'charge_to_customer' => $this->charge_to_customer,
            'note_to_yard' => $this->note_to_yard,
            'date_submitted' => $this->date_submitted?->toDateString(),
            'estimated_completion_date' => $this->estimated_completion_date?->toDateString(),
            'submitted_at' => $this->submitted_at?->toISOString(),
            'reviewed_at' => $this->reviewed_at?->toISOString(),
            'completed_at' => $this->completed_at?->toISOString(),
            'location' => $this->whenLoaded('location', fn () => $this->location ? [
                'id' => $this->location->id,
                'name' => $this->location->name,
            ] : null),
            'service_type' => $this->whenLoaded('serviceType', fn () => $this->serviceType ? [
                'id' => $this->serviceType->id,
                'name' => $this->serviceType->name,
            ] : null),
            'scope_of_work' => $this->whenLoaded('scopeOfWork', fn () => $this->scopeOfWork ? [
                'id' => $this->scopeOfWork->id,
                'code' => $this->scopeOfWork->code,
                'name' => $this->scopeOfWork->name,
                'items' => $this->scopeOfWork->items->map(fn ($item) => [
                    'id' => $item->id,
                    'description' => $item->description,
                    'sort_order' => $item->sort_order,
                ]),
            ] : null),
            'customer' => $this->whenLoaded('customer', fn () => $this->customer ? [
                'id' => $this->customer->id,
                'name' => $this->customer->name,
                'code' => $this->customer->code,
            ] : null),
            'related_to' => $this->related_reference_no ? [
                'id' => $this->related_reference_id,
                'reference_no' => $this->related_reference_no,
                'type' => $this->related_reference_type,
            ] : null,
            'items' => $groupedItems,
            'charges' => $this->whenLoaded('charges', fn () => $this->charges->map(fn ($charge) => [
                'id' => $charge->id,
                'order_no' => $charge->order_no,
                'service_code' => $charge->service_code,
                'service_description' => $charge->service_description,
                'qty' => $charge->qty,
                'unit_price' => $charge->unit_price,
                'currency' => $charge->currency,
                'total_amount' => $charge->total_amount,
            ])),
            'reviews' => $this->whenLoaded('reviews', fn () => $this->reviews->map(fn ($review) => [
                'id' => $review->id,
                'action' => $review->action->value,
                'comment' => $review->comment,
                'acted_at' => $review->acted_at?->toISOString(),
            ])),
            'status_histories' => $this->whenLoaded('statusHistories', fn () => $this->statusHistories->map(fn ($h) => [
                'id' => $h->id,
                'from_status' => $h->from_status,
                'to_status' => $h->to_status,
                'reason' => $h->reason,
                'changed_at' => $h->changed_at?->toISOString(),
            ])),
        ];
    }
}
