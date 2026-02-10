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
        Schema::table('recipients', function (Blueprint $table) {
            $table->dropColumn('jumlah_penerima');
        });

        Schema::table('recipient_phases', function (Blueprint $table) {
            $table->dropColumn(['target', 'realisasi']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('recipients', function (Blueprint $table) {
            $table->integer('jumlah_penerima')->default(0);
        });

        Schema::table('recipient_phases', function (Blueprint $table) {
            $table->integer('target')->default(0);
            $table->integer('realisasi')->default(0);
        });
    }
};
