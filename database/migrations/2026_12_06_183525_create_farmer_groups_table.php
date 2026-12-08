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
        Schema::create('farmer_groups', function (Blueprint $table) {
            $table->id();

            $table->string('name', 255);
            $table->text('address');
            $table->string('leader_name', 255);
            $table->string('leader_phone', 20)->nullable();
            $table->text('notes')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index('name');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('farmer_groups');
    }
};
