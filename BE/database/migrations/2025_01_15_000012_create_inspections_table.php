<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inspections', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('request_no')->unique();
            $table->foreignUuid('service_type_id')->nullable()->constrained('service_types')->nullOnDelete();
            $table->foreignUuid('scope_of_work_id')->nullable()->constrained('scope_of_works')->nullOnDelete();
            $table->foreignUuid('location_id')->constrained('locations');
            $table->string('related_reference_type')->nullable();
            $table->string('related_reference_id')->nullable();
            $table->string('related_reference_no')->nullable();
            $table->foreignUuid('customer_id')->nullable()->constrained('customers')->nullOnDelete();
            $table->boolean('charge_to_customer')->default(false);
            $table->string('custom_field_header')->nullable();
            $table->string('dc_code')->nullable();
            $table->timestamp('date_submitted')->nullable();
            $table->date('estimated_completion_date')->nullable();
            $table->string('status')->default('open');
            $table->text('note_to_yard')->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->uuid('created_by')->nullable();
            $table->uuid('updated_by')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inspections');
    }
};
