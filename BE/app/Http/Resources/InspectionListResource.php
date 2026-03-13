<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class InspectionListResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'request_no' => $this->request_no,
            'location' => $this->whenLoaded('location', fn () => [
                'id' => $this->location->id,
                'name' => $this->location->name,
            ]),
            'scope_of_work' => $this->whenLoaded('scopeOfWork', fn () => $this->scopeOfWork ? [
                'id' => $this->scopeOfWork->id,
                'name' => $this->scopeOfWork->name,
            ] : null),
            'service_type' => $this->whenLoaded('serviceType', fn () => $this->serviceType ? [
                'id' => $this->serviceType->id,
                'name' => $this->serviceType->name,
            ] : null),
            'date_submitted' => $this->date_submitted?->toDateString(),
            'estimated_completion_date' => $this->estimated_completion_date?->toDateString(),
            'related_to' => $this->related_reference_no ? [
                'id' => $this->related_reference_id,
                'reference_no' => $this->related_reference_no,
            ] : null,
            'status' => $this->status->value,
            'progress_percentage' => 0,
            'items_count' => $this->items_count ?? 0,
        ];
    }
}
