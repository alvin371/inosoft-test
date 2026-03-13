<?php

namespace App\Models;

use App\Enums\ReviewAction;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InspectionReview extends Model
{
    use HasUuids;

    protected $fillable = [
        'inspection_id',
        'action',
        'comment',
        'acted_by',
        'acted_at',
    ];

    protected function casts(): array
    {
        return [
            'action' => ReviewAction::class,
            'acted_at' => 'datetime',
        ];
    }

    public function inspection(): BelongsTo
    {
        return $this->belongsTo(Inspection::class);
    }
}
