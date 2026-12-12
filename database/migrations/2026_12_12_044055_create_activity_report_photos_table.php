<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('activity_report_photos', function (Blueprint $table) {
            $table->id();

            $table->foreignId('activity_report_item_id')
                ->constrained('activity_report_items')
                ->cascadeOnDelete();

            $table->string('file_path');

            $table->string('original_name')->nullable();

            $table->string('mime_type', 100)->nullable();

            $table->unsignedBigInteger('file_size')->nullable();

            $table->text('caption')->nullable();

            $table->timestamp('taken_at')->nullable();

            // Koordinat pengambilan foto jika tersedia.
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();

            $table->unsignedInteger('sort_order')->default(0);

            $table->timestamps();

            $table->index([
                'activity_report_item_id',
                'sort_order',
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_report_photos');
    }
};
