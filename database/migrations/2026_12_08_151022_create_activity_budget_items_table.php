<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('activity_budget_items', function (Blueprint $table) {
            $table->id();

            $table->foreignId('activity_budget_id')
                ->constrained('activity_budgets')
                ->restrictOnDelete();

            $table->foreignId('activity_id')
                ->constrained('activities')
                ->restrictOnDelete();

            // Contoh: 4 Btg/Per Ha
            $table->string('norm', 100)->nullable();

            // Volume pekerjaan
            $table->decimal('volume', 15, 4)->default(0);

            // Contoh: Btg, Ha, Kg, Meter
            $table->string('unit', 50)->nullable();

            // Harga satuan
            $table->decimal('unit_price', 18, 2)->default(0);

            // Volume x Harga Satuan
            $table->decimal('amount', 20, 2)->default(0);

            $table->timestamps();

            $table->unique(
                ['activity_budget_id', 'activity_id'],
                'activity_budget_items_unique'
            );

            $table->index('activity_budget_id');
            $table->index('activity_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_budget_items');
    }
};
