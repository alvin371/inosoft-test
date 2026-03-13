<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MasterDataResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $label = $this->name ?? $this->lot_no ?? $this->reference_no ?? $this->id;

        return [
            'id' => $this->id,
            'code' => $this->when(isset($this->code), $this->code),
            'label' => $label,
            'value' => $this->id,
        ];
    }
}
