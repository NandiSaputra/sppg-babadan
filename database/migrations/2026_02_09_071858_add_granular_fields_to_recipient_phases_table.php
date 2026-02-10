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
        Schema::table('recipient_phases', function (Blueprint $table) {
            $table->integer('target_siswa')->default(0)->after('target');
            $table->integer('target_guru')->default(0)->after('target_siswa');
            $table->integer('target_tendik')->default(0)->after('target_guru');
            $table->integer('target_lainnya')->default(0)->after('target_tendik');
            
            $table->integer('realisasi_siswa')->default(0)->after('realisasi');
            $table->integer('realisasi_guru')->default(0)->after('realisasi_siswa');
            $table->integer('realisasi_tendik')->default(0)->after('realisasi_guru');
            $table->integer('realisasi_lainnya')->default(0)->after('realisasi_tendik');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('recipient_phases', function (Blueprint $table) {
            $table->dropColumn([
                'target_siswa', 'target_guru', 'target_tendik', 'target_lainnya',
                'realisasi_siswa', 'realisasi_guru', 'realisasi_tendik', 'realisasi_lainnya'
            ]);
        });
    }
};
