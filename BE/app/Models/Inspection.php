<?php

namespace App\Models;

use App\Enums\InspectionStatus;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Inspection extends Model
{
    use HasUuids, SoftDeletes;

    protected $fillable = [
        'request_no',
        'service_type_id',
        'scope_of_work_id',
        'location_id',
        'related_reference_type',
        'related_reference_id',
        'related_reference_no',
        'customer_id',
        'charge_to_customer',
        'custom_field_header',
        'dc_code',
        'date_submitted',
        'estimated_completion_date',
        'status',
        'note_to_yard',
        'submitted_at',
        'reviewed_at',
        'completed_at',
        'created_by',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'status' => InspectionStatus::class,
            'charge_to_customer' => 'boolean',
            'date_submitted' => 'datetime',
            'estimated_completion_date' => 'date',
            'submitted_at' => 'datetime',
            'reviewed_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    public function serviceType(): BelongsTo
    {
        return $this->belongsTo(ServiceType::class);
    }

    public function scopeOfWork(): BelongsTo
    {
        return $this->belongsTo(ScopeOfWork::class);
    }

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(InspectionItem::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(InspectionReview::class);
    }

    public function statusHistories(): HasMany
    {
        return $this->hasMany(InspectionStatusHistory::class);
    }

    public function charges(): HasMany
    {
        return $this->hasMany(InspectionCharge::class);
    }
}
