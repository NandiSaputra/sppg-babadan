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
        Schema::table('schools', function (Blueprint $table) {
            $table->foreignId('school_category_id')->nullable()->after('id')->constrained()->nullOnDelete();
            $table->integer('jumlah_penerima')->default(0)->after('jumlah_siswa');
            $table->dropColumn('jenjang');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('schools', function (Blueprint $table) {
            $table->enum('jenjang', ['TK', 'SD', 'SMP', 'SMA'])->after('nama_sekolah');
            $table->dropForeign(['school_category_id']);
            $table->dropColumn(['school_category_id', 'jumlah_penerima']);
        });
    }
};
