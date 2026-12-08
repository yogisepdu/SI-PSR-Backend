<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('activity_budgets', function (Blueprint $table) {
            $table->id();

            $table->foreignId('farmer_group_id')
                ->constrained('farmer_groups')
                ->restrictOnDelete();

            $table->foreignId('activity_stage_id')
                ->constrained('activity_stages')
                ->restrictOnDelete();

            // Snapshot luas lahan ketika anggaran dibuat
            $table->decimal('area_snapshot', 15, 4)->default(0);

            $table->text('notes')->nullable();

            $table->timestamps();

            $table->unique(
                ['farmer_group_id', 'activity_stage_id'],
                'activity_budgets_group_stage_unique'
            );

            $table->index('farmer_group_id');
            $table->index('activity_stage_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_budgets');
    }
};
