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
        Schema::rename('school_categories', 'recipient_categories');
        
        Schema::rename('schools', 'recipients');

        Schema::table('recipients', function (Blueprint $table) {
            $table->renameColumn('nama_sekolah', 'nama_penerima');
            $table->renameColumn('school_category_id', 'recipient_category_id');
        });
    }

    public function down(): void
    {
        Schema::table('recipients', function (Blueprint $table) {
            $table->renameColumn('nama_penerima', 'nama_sekolah');
            $table->renameColumn('recipient_category_id', 'school_category_id');
        });

        Schema::rename('recipients', 'schools');

        Schema::rename('recipient_categories', 'school_categories');
    }
};
