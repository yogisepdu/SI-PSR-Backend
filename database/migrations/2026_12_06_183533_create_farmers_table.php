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
        Schema::create('farmers', function (Blueprint $table) {
            $table->id();

            $table->foreignId('farmer_group_id')
                ->constrained('farmer_groups')
                ->restrictOnDelete();

            $table->string('name', 255);
            $table->text('address');

            // Identitas disimpan sebagai string agar angka nol di depan tidak hilang.
            $table->char('nik', 16)->unique();
            $table->char('family_card_number', 16);

            $table->timestamps();
            $table->softDeletes();

            $table->index('name');
            $table->index('farmer_group_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('farmers');
    }
};
