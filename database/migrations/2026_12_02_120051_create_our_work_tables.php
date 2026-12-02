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
        Schema::create('work_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->integer('order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('work_subcategories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('work_category_id')->constrained('work_categories')->cascadeOnDelete();
            $table->string('name');
            $table->string('slug');
            $table->text('description')->nullable();
            $table->integer('order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('work_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('work_category_id')->constrained('work_categories')->cascadeOnDelete();
            $table->foreignId('work_subcategory_id')->nullable()->constrained('work_subcategories')->nullOnDelete();
            $table->string('heading');
            $table->text('description')->nullable();
            $table->json('images')->nullable();
            $table->integer('order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('work_items');
        Schema::dropIfExists('work_subcategories');
        Schema::dropIfExists('work_categories');
    }
};
