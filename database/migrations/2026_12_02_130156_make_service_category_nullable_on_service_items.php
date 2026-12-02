<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('service_items', function (Blueprint $table) {
            $table->dropForeign(['service_category_id']);
            $table->unsignedBigInteger('service_category_id')->nullable()->change();
            $table->foreign('service_category_id')->references('id')->on('service_categories')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('service_items', function (Blueprint $table) {
            $table->dropForeign(['service_category_id']);
            $table->unsignedBigInteger('service_category_id')->nullable(false)->change();
            $table->foreign('service_category_id')->references('id')->on('service_categories')->cascadeOnDelete();
        });
    }
};
