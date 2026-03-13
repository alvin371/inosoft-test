<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inventory_stocks', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('location_id')->constrained('locations')->cascadeOnDelete();
            $table->foreignUuid('inventory_item_id')->constrained('inventory_items')->cascadeOnDelete();
            $table->foreignUuid('lot_id')->constrained('lots')->cascadeOnDelete();
            $table->foreignUuid('allocation_id')->nullable()->constrained('allocations')->nullOnDelete();
            $table->foreignUuid('owner_id')->nullable()->constrained('owners')->nullOnDelete();
            $table->foreignUuid('condition_id')->nullable()->constrained('conditions')->nullOnDelete();
            $table->decimal('available_qty', 12, 4)->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();

            $table->unique([
                'location_id',
                'inventory_item_id',
                'lot_id',
                'allocation_id',
                'owner_id',
                'condition_id',
            ], 'inventory_stocks_combo_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inventory_stocks');
    }
};
