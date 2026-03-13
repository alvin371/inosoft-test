<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inspection_item_results', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('inspection_item_id')->constrained('inspection_items')->cascadeOnDelete();
            $table->foreignUuid('inspection_parameter_id')->constrained('inspection_parameters');
            $table->string('result_value')->nullable();
            $table->string('result_status')->default('pending');
            $table->text('notes')->nullable();
            $table->uuid('inspected_by')->nullable();
            $table->timestamp('inspected_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inspection_item_results');
    }
};
