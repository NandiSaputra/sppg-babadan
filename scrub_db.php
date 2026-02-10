<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Recipient;
use App\Models\RecipientPhase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

echo "--- COMPREHENSIVE DB SCRUBBING ---\n";

// 1. Delete orphaned phases
$orphans = RecipientPhase::whereDoesntHave('recipient')->delete();
echo "Deleted orphans: $orphans\n";

// 2. Identify and merge/fix duplicates (Double checking the logic)
$recipients = Recipient::with('phases')->get();
$totalDuplicatePhasesDeleted = 0;

foreach ($recipients as $r) {
    $phasesByNumber = $r->phases->groupBy('phase_number');
    foreach ($phasesByNumber as $num => $ps) {
        if ($ps->count() > 1) {
            echo "Recipient [{$r->id}] '{$r->nama_penerima}': Found {$ps->count()} records for Phase $num.\n";
            $keep = $ps->sortByDesc('id')->first();
            $toDelete = $ps->where('id', '!=', $keep->id);
            foreach ($toDelete as $p) {
                $p->delete();
                $totalDuplicatePhasesDeleted++;
            }
            echo "  - Kept ID {$keep->id}, deleted " . $toDelete->count() . " duplicates.\n";
        }
    }
}
echo "Total duplicate phases deleted: $totalDuplicatePhasesDeleted\n";

// 3. Delete recipients with names like 'New School' or empty if they are just garbage
$garbageRecipients = Recipient::where('nama_penerima', '')
    ->orWhere('nama_penerima', 'like', 'Sekolah Baru%')
    ->orWhereNull('nama_penerima')
    ->delete();
echo "Deleted garbage recipients: $garbageRecipients\n";

// 4. Final check for any remaining physical columns that shouldn't be there
$table = 'recipient_phases';
$cols = Schema::getColumnListing($table);
$redundantCount = 0;
foreach (['target', 'realisasi'] as $c) {
    if (in_array($c, $cols)) {
        echo "ALARM: Physical column '$c' STILL EXISTS in '$table'!\n";
        $redundantCount++;
    }
}

echo "DB Scrubbing Finished.\n";
