<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('land_coordinates', function (Blueprint $table) {
            $table->id();

            $table->foreignId('land_id')
                ->constrained('lands')
                ->cascadeOnDelete();

            $table->unsignedInteger('sort_order')->default(1);

            $table->decimal('x', 18, 9)->nullable();
            $table->decimal('y', 18, 9)->nullable();
            $table->decimal('x_1', 18, 9)->nullable();
            $table->decimal('y_1', 18, 9)->nullable();

            $table->timestamps();

            $table->unique(['land_id', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('land_coordinates');
    }
};
