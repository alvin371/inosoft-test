<?php

namespace App\Models;

use App\Enums\ResultStatus;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InspectionItemResult extends Model
{
    use HasUuids;

    protected $fillable = [
        'inspection_item_id',
        'inspection_parameter_id',
        'result_value',
        'result_status',
        'notes',
        'inspected_by',
        'inspected_at',
    ];

    protected function casts(): array
    {
        return [
            'result_status' => ResultStatus::class,
            'inspected_at' => 'datetime',
        ];
    }

    public function inspectionItem(): BelongsTo
    {
        return $this->belongsTo(InspectionItem::class);
    }

    public function inspectionParameter(): BelongsTo
    {
        return $this->belongsTo(InspectionParameter::class);
    }
}
