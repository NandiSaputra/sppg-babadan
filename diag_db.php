<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

echo "--- MIGRATION STATUS ---\n";
$migrations = DB::table('migrations')->orderBy('id', 'desc')->take(10)->get();
foreach ($migrations as $m) {
    echo "Migration: {$m->migration}\n";
}

echo "\n--- COLUMN CHECK (recipient_phases) ---\n";
$columns = Schema::getColumnListing('recipient_phases');
foreach ($columns as $column) {
    echo "Column: $column\n";
}

if (Schema::hasColumn('recipient_phases', 'realisasi')) {
    echo "\nWARNING: 'realisasi' column still exists!\n";
    $outOfSync = DB::table('recipient_phases')
        ->whereRaw('realisasi != (realisasi_siswa + realisasi_guru + realisasi_tendik + realisasi_lainnya)')
        ->count();
    echo "Out of sync phases: $outOfSync\n";
} else {
    echo "\nOK: 'realisasi' column is gone.\n";
}
