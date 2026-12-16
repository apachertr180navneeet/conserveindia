<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('work_category_work_item', function (Blueprint $table) {
            $table->id();
            $table->foreignId('work_category_id')->constrained('work_categories')->cascadeOnDelete();
            $table->foreignId('work_item_id')->constrained('work_items')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['work_category_id', 'work_item_id'], 'work_category_work_item_unique');
        });

        $now = now();
        $rows = DB::table('work_items')
            ->whereNotNull('work_category_id')
            ->select('work_category_id', 'id as work_item_id')
            ->get()
            ->map(fn ($row) => [
                'work_category_id' => $row->work_category_id,
                'work_item_id' => $row->work_item_id,
                'created_at' => $now,
                'updated_at' => $now,
            ])
            ->all();

        if (!empty($rows)) {
            DB::table('work_category_work_item')->insertOrIgnore($rows);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('work_category_work_item');
    }
};
