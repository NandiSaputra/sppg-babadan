<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Recipient;
use App\Models\RecipientPhase;
use App\Models\RecipientCategory;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class RealDataSeeder extends Seeder
{
    public function run(): void
    {
        // Disable foreign key checks to truncate safely
        Schema::disableForeignKeyConstraints();
        RecipientPhase::truncate();
        Recipient::truncate();
        Schema::enableForeignKeyConstraints();

        $categories = [
            'tk-paud' => RecipientCategory::where('slug', 'tk-paud')->first()->id,
            'sd-mi' => RecipientCategory::where('slug', 'sd-mi')->first()->id,
            'sma-smk-ma' => RecipientCategory::where('slug', 'sma-smk-ma')->first()->id,
            'lain-lain' => RecipientCategory::where('slug', 'lain-lain')->first()->id,
        ];

        $data = [
            [
                'nama' => 'SMK Negeri 1 Gunung Jati',
                'cat' => 'sma-smk-ma',
                'target' => ['guru' => 95, 'siswa' => 1459],
                'phases' => [
                    2 => ['guru' => 95, 'siswa' => 1459]
                ]
            ],
            [
                'nama' => 'MI Al Ikhlas Babadan',
                'cat' => 'sd-mi',
                'target' => ['guru' => 13, 'siswa' => 238],
                'phases' => [
                    1 => ['guru' => 13, 'siswa' => 238],
                    2 => ['guru' => 13, 'siswa' => 238]
                ]
            ],
            [
                'nama' => 'MA H. Sadikin',
                'cat' => 'sma-smk-ma',
                'target' => ['guru' => 21, 'siswa' => 99],
                'phases' => [
                    2 => ['guru' => 21, 'siswa' => 99]
                ]
            ],
            [
                'nama' => 'KBA Al Ikhsan PAUD',
                'cat' => 'tk-paud',
                'target' => ['guru' => 6, 'siswa' => 38],
                'phases' => [
                    2 => ['guru' => 6, 'siswa' => 38]
                ]
            ],
            [
                'nama' => 'KBA Annadiyah PAUD',
                'cat' => 'tk-paud',
                'target' => ['guru' => 4, 'siswa' => 31],
                'phases' => [
                    2 => ['guru' => 4, 'siswa' => 31]
                ]
            ],
            [
                'nama' => 'PAUD / RA Al Ikhlas',
                'cat' => 'tk-paud',
                'target' => ['siswa' => 67],
                'phases' => [
                    2 => ['siswa' => 67]
                ]
            ],
            [
                'nama' => 'SDN Babadan 1',
                'cat' => 'sd-mi',
                'target' => ['guru' => 11, 'siswa' => 102],
                'phases' => [
                    1 => ['guru' => 11, 'siswa' => 102],
                    2 => ['guru' => 11, 'siswa' => 102]
                ]
            ],
            [
                'nama' => 'SDN Mayung',
                'cat' => 'sd-mi',
                'target' => ['guru' => 26, 'siswa' => 485],
                'phases' => [
                    1 => ['guru' => 26, 'siswa' => 485],
                    2 => ['guru' => 26, 'siswa' => 485]
                ]
            ],
            [
                'nama' => 'B3 Babadan',
                'cat' => 'lain-lain',
                'target' => ['siswa' => 30, 'guru' => 31, 'tendik' => 250], // Hamil, Menyusui, Balita
                'phases' => [
                    1 => ['siswa' => 30, 'guru' => 31, 'tendik' => 250],
                    2 => ['siswa' => 30, 'guru' => 31, 'tendik' => 250]
                ]
            ],
        ];

        foreach ($data as $r) {
            $totalTarget = ($r['target']['siswa'] ?? 0) + ($r['target']['guru'] ?? 0) + ($r['target']['tendik'] ?? 0) + ($r['target']['lainnya'] ?? 0);
            
            // For realization, we use the MAX phase realization or sum?
            // The spreadsheet shows what was realized in each phase.
            // Let's assume the "Jumlah Penerima Manfaat" in the sheet is the total target.
            
            $recipient = Recipient::create([
                'nama_penerima' => $r['nama'],
                'recipient_category_id' => $categories[$r['cat']],
                'jumlah_siswa' => $r['target']['siswa'] ?? 0,
                'jumlah_guru' => $r['target']['guru'] ?? 0,
                'jumlah_tendik' => $r['target']['tendik'] ?? 0,
                'jumlah_lainnya' => $r['target']['lainnya'] ?? 0,
                'jumlah_penerima' => $totalTarget, // Overall realization matches target in the sheet
            ]);

            foreach ($r['phases'] as $no => $p) {
                $pTarget = ($p['siswa'] ?? 0) + ($p['guru'] ?? 0) + ($p['tendik'] ?? 0) + ($p['lainnya'] ?? 0);
                RecipientPhase::create([
                    'recipient_id' => $recipient->id,
                    'phase_number' => $no,
                    'target' => $pTarget, // Assuming target per phase matches what was realized
                    'target_siswa' => $p['siswa'] ?? 0,
                    'target_guru' => $p['guru'] ?? 0,
                    'target_tendik' => $p['tendik'] ?? 0,
                    'target_lainnya' => $p['lainnya'] ?? 0,
                    'realisasi' => $pTarget,
                    'realisasi_siswa' => $p['siswa'] ?? 0,
                    'realisasi_guru' => $p['guru'] ?? 0,
                    'realisasi_tendik' => $p['tendik'] ?? 0,
                    'realisasi_lainnya' => $p['lainnya'] ?? 0,
                ]);
            }
        }
    }
}
