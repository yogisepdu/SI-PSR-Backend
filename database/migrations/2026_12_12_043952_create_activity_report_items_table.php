<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('activity_report_items', function (Blueprint $table) {
            $table->id();

            $table->foreignId('activity_report_id')
                ->constrained('activity_reports')
                ->cascadeOnDelete();

            $table->foreignId('activity_id')
                ->constrained('activities')
                ->restrictOnDelete();

            $table->decimal('volume', 15, 4);

            // Satuan disimpan sebagai snapshot saat laporan dibuat.
            $table->string('unit', 50)->nullable();

            $table->text('notes')->nullable();

            $table->timestamps();

            $table->index(['activity_report_id', 'activity_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_report_items');
    }
};
