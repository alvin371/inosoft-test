<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class InspectionItem extends Model
{
    use HasUuids, SoftDeletes;

    protected $fillable = [
        'inspection_id',
        'inventory_item_id',
        'lot_id',
        'item_description_snapshot',
        'owner_id',
        'allocation_id',
        'condition_id',
        'available_qty',
        'qty_required',
        'qty_inspected',
        'qty_passed',
        'qty_failed',
        'inspection_required',
        'progress_percentage',
        'remarks',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'available_qty' => 'decimal:4',
            'qty_required' => 'decimal:4',
            'qty_inspected' => 'decimal:4',
            'qty_passed' => 'decimal:4',
            'qty_failed' => 'decimal:4',
            'inspection_required' => 'boolean',
            'progress_percentage' => 'decimal:2',
            'sort_order' => 'integer',
        ];
    }

    public function inspection(): BelongsTo
    {
        return $this->belongsTo(Inspection::class);
    }

    public function inventoryItem(): BelongsTo
    {
        return $this->belongsTo(InventoryItem::class);
    }

    public function lot(): BelongsTo
    {
        return $this->belongsTo(Lot::class);
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(Owner::class);
    }

    public function allocation(): BelongsTo
    {
        return $this->belongsTo(Allocation::class);
    }

    public function condition(): BelongsTo
    {
        return $this->belongsTo(Condition::class);
    }

    public function results(): HasMany
    {
        return $this->hasMany(InspectionItemResult::class);
    }
}
