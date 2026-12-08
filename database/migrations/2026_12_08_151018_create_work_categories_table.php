<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('work_categories', function (Blueprint $table) {
            $table->id();

            $table->foreignId('activity_stage_id')
                ->constrained('activity_stages')
                ->restrictOnDelete();

            $table->string('code', 20);
            $table->string('name', 255);
            $table->text('description')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);

            $table->timestamps();

            $table->unique(
                ['activity_stage_id', 'code'],
                'work_categories_stage_code_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('work_categories');
    }
};
