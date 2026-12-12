<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('activity_reports', function (Blueprint $table) {
            $table->id();

            // Identitas laporan untuk sinkronisasi aplikasi Android.
            $table->uuid('uuid')->unique();

            // Dasar penugasan Petugas.
            $table->foreignId('assignment_id')
                ->constrained('assignments')
                ->restrictOnDelete();

            // Petugas pembuat laporan.
            $table->foreignId('user_id')
                ->constrained('users')
                ->restrictOnDelete();

            // Bidang lahan yang dikerjakan.
            $table->foreignId('land_id')
                ->constrained('lands')
                ->restrictOnDelete();

            // Satu laporan hanya memiliki satu tahapan.
            $table->foreignId('activity_stage_id')
                ->constrained('activity_stages')
                ->restrictOnDelete();

            $table->date('report_date');

            $table->string('status', 20)->default('draft');

            $table->text('notes')->nullable();

            // Informasi pengajuan laporan.
            $table->timestamp('submitted_at')->nullable();

            // Informasi pemeriksaan oleh Admin.
            $table->foreignId('reviewed_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('reviewed_at')->nullable();

            $table->text('review_notes')->nullable();

            $table->timestamps();

            $table->index(
                ['assignment_id', 'land_id', 'activity_stage_id', 'report_date'],
                'ar_assignment_land_stage_date_idx'
            );

            $table->index(['user_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_reports');
    }
};
