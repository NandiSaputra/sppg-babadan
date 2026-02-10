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
        Schema::dropIfExists('recipient_phases');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::create('recipient_phases', function (Blueprint $table) {
            $table->id();
            $table->foreignId('recipient_id')->constrained('recipients')->onDelete('cascade');
            $table->integer('phase_number');
            $table->timestamps();
            $table->unique(['recipient_id', 'phase_number']);
        });
    }
};
