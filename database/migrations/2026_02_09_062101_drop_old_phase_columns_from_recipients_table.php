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
            $table->dropColumn(['tahap_1', 'tahap_2', 'target_tahap_1', 'target_tahap_2']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('recipients', function (Blueprint $table) {
            $table->integer('target_tahap_1')->default(0)->after('jumlah_siswa');
            $table->integer('target_tahap_2')->default(0)->after('target_tahap_1');
            $table->integer('tahap_1')->default(0)->after('jumlah_penerima');
            $table->integer('tahap_2')->default(0)->after('tahap_1');
        });
    }
};
