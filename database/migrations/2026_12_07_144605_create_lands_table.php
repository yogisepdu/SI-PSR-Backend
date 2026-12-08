<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lands', function (Blueprint $table) {
            $table->id();

            $table->foreignId('farmer_id')
                ->constrained('farmers')
                ->restrictOnDelete();

            $table->string('field_number', 100);
            $table->decimal('area', 12, 2);

            $table->string('document_number', 100)->nullable();
            $table->string('shm_number', 100)->nullable();
            $table->text('description')->nullable();

            // WGS84 GPS coordinates
            // X  = Longitude titik pertama
            // Y  = Latitude titik pertama
            // X_1 = Longitude titik kedua
            // Y_1 = Latitude titik kedua
            $table->decimal('x', 15, 8)->nullable();
            $table->decimal('y', 15, 8)->nullable();
            $table->decimal('x_1', 15, 8)->nullable();
            $table->decimal('y_1', 15, 8)->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index('field_number');
            $table->index('farmer_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lands');
    }
};
