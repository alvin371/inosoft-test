<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inspection_charges', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('inspection_id')->constrained('inspections')->cascadeOnDelete();
            $table->string('order_no')->nullable();
            $table->string('service_code')->nullable();
            $table->string('service_description');
            $table->decimal('qty', 12, 4);
            $table->decimal('unit_price', 15, 2);
            $table->string('currency', 3)->default('USD');
            $table->decimal('total_amount', 15, 2);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inspection_charges');
    }
};
