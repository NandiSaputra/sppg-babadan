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
        Schema::create('recipient_phases', function (Blueprint $table) {
            $table->id();
            $table->foreignId('recipient_id')->constrained('recipients')->onDelete('cascade');
            $table->integer('phase_number'); // 1, 2, 3, 4, dst
            $table->integer('target')->default(0); // Target/patokan untuk fase ini
            $table->integer('realisasi')->default(0); // Realisasi aktual
            $table->timestamps();

            // Prevent duplicate phase numbers for same recipient
            $table->unique(['recipient_id', 'phase_number']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('recipient_phases');
    }
};
