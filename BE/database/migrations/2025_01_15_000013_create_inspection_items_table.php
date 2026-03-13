<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inspection_items', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('inspection_id')->constrained('inspections')->cascadeOnDelete();
            $table->foreignUuid('inventory_item_id')->nullable()->constrained('inventory_items')->nullOnDelete();
            $table->foreignUuid('lot_id')->nullable()->constrained('lots')->nullOnDelete();
            $table->string('item_description_snapshot');
            $table->foreignUuid('owner_id')->nullable()->constrained('owners')->nullOnDelete();
            $table->foreignUuid('allocation_id')->nullable()->constrained('allocations')->nullOnDelete();
            $table->foreignUuid('condition_id')->nullable()->constrained('conditions')->nullOnDelete();
            $table->decimal('available_qty', 12, 4)->default(0);
            $table->decimal('qty_required', 12, 4)->default(0);
            $table->decimal('qty_inspected', 12, 4)->default(0);
            $table->decimal('qty_passed', 12, 4)->default(0);
            $table->decimal('qty_failed', 12, 4)->default(0);
            $table->boolean('inspection_required')->default(true);
            $table->decimal('progress_percentage', 5, 2)->default(0);
            $table->text('remarks')->nullable();
            $table->integer('sort_order')->default(0);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inspection_items');
    }
};
