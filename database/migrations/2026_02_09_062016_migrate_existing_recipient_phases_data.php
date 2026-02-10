<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Migrate existing data from old columns to new recipient_phases table
        $recipients = DB::table('recipients')->get();

        foreach ($recipients as $recipient) {
            // Migrate Tahap 1 if exists
            if ($recipient->target_tahap_1 !== null || $recipient->tahap_1 !== null) {
                DB::table('recipient_phases')->insert([
                    'recipient_id' => $recipient->id,
                    'phase_number' => 1,
                    'target' => $recipient->target_tahap_1 ?? 0,
                    'realisasi' => $recipient->tahap_1 ?? 0,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            // Migrate Tahap 2 if exists
            if ($recipient->target_tahap_2 !== null || $recipient->tahap_2 !== null) {
                DB::table('recipient_phases')->insert([
                    'recipient_id' => $recipient->id,
                    'phase_number' => 2,
                    'target' => $recipient->target_tahap_2 ?? 0,
                    'realisasi' => $recipient->tahap_2 ?? 0,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Delete all migrated data
        DB::table('recipient_phases')->truncate();
    }
};
