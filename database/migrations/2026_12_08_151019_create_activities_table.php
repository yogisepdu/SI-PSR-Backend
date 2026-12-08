<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('activities', function (Blueprint $table) {
            $table->id();

            $table->foreignId('work_category_id')
                ->constrained('work_categories')
                ->restrictOnDelete();

            $table->string('code', 20);
            $table->string('name', 255);
            $table->text('description')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);

            $table->timestamps();

            $table->unique(
                ['work_category_id', 'code'],
                'activities_category_code_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activities');
    }
};
