<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Recipient;
use App\Models\RecipientPhase;
use App\Models\RecipientCategory;
use Illuminate\Support\Facades\DB;

echo "--- FINAL DB CLEANUP (UNUSED DATA) ---\n";

// 1. Delete categories with 0 recipients
$unusedCategories = RecipientCategory::doesntHave('recipients')->get();
echo "Found " . $unusedCategories->count() . " unused categories.\n";
foreach ($unusedCategories as $cat) {
    echo "  - Deleting unused category: {$cat->name}\n";
    $cat->delete();
}

// 2. Delete recipients with 0 phases (might be incomplete)
$incompleteRecipients = Recipient::doesntHave('phases')->get();
echo "Found " . $incompleteRecipients->count() . " recipients with no phases.\n";
foreach ($incompleteRecipients as $r) {
    echo "  - Deleting incomplete recipient: [{$r->id}] {$r->nama_penerima}\n";
    $r->delete();
}

// 3. Search for duplicate Recipients (same name AND same category)
$duplicates = Recipient::select('nama_penerima', 'recipient_category_id', DB::raw('COUNT(*) as count'))
    ->groupBy('nama_penerima', 'recipient_category_id')
    ->havingRaw('COUNT(*) > 1')
    ->get();

echo "Found " . $duplicates->count() . " groups of duplicate recipients.\n";
foreach ($duplicates as $dup) {
    $ids = Recipient::where('nama_penerima', $dup->nama_penerima)
        ->where('recipient_category_id', $dup->recipient_category_id)
        ->orderBy('updated_at', 'desc')
        ->pluck('id');
    
    $keepId = $ids->shift();
    echo "  - Recipient '{$dup->nama_penerima}': Keeping ID $keepId, deleting clones (IDs: " . $ids->implode(',') . ")\n";
    Recipient::whereIn('id', $ids)->delete();
}

// 4. Any phase with realisasi_total = 0 and target_total = 0 (completely empty phases)?
// Maybe these are "unused" templates.
$emptyPhases = RecipientPhase::where('target_siswa', 0)
    ->where('target_guru', 0)
    ->where('target_tendik', 0)
    ->where('target_lainnya', 0)
    ->where('realisasi_siswa', 0)
    ->where('realisasi_guru', 0)
    ->where('realisasi_tendik', 0)
    ->where('realisasi_lainnya', 0)
    ->count();
echo "Found $emptyPhases completely empty phases. (Not deleting automatically, but noteworthy)\n";

echo "DB Cleanup Finished.\n";
