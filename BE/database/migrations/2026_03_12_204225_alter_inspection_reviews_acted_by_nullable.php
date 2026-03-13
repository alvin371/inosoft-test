<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('inspection_reviews', function (Blueprint $table) {
            $table->uuid('acted_by')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('inspection_reviews', function (Blueprint $table) {
            $table->uuid('acted_by')->nullable(false)->change();
        });
    }
};
