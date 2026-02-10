<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

$table = 'recipient_phases';
echo "Columns for $table:\n";
$columns = Schema::getColumnListing($table);
foreach ($columns as $column) {
    echo "- $column\n";
}

echo "\nChecking for out-of-sync data...\n";
$outOfSync = DB::table($table)
    ->whereRaw('realisasi != (realisasi_siswa + realisasi_guru + realisasi_tendik + realisasi_lainnya)')
    ->orWhereRaw('target != (target_siswa + target_guru + target_tendik + target_lainnya)')
    ->get();

echo "Records out of sync: " . $outOfSync->count() . "\n";
foreach ($outOfSync as $row) {
    echo "ID: {$row->id}, DB Realisasi: {$row->realisasi}, Calculated: " . ($row->realisasi_siswa + $row->realisasi_guru + $row->realisasi_tendik + $row->realisasi_lainnya) . "\n";
}
