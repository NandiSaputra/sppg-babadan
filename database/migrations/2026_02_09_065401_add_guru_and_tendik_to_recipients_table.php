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
            $table->integer('jumlah_guru')->default(0)->after('jumlah_siswa');
            $table->integer('jumlah_tendik')->default(0)->after('jumlah_guru');
            $table->integer('jumlah_lainnya')->default(0)->after('jumlah_tendik');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('recipients', function (Blueprint $table) {
            $table->dropColumn(['jumlah_guru', 'jumlah_tendik', 'jumlah_lainnya']);
        });
    }
};
