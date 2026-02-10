<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RecipientSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tkCat = \App\Models\RecipientCategory::where('slug', 'tk-paud')->first();
        $sdCat = \App\Models\RecipientCategory::where('slug', 'sd-mi')->first();
        $smpCat = \App\Models\RecipientCategory::where('slug', 'smp-mts')->first();
        $smaCat = \App\Models\RecipientCategory::where('slug', 'sma-smk-ma')->first();
        $bumilCat = \App\Models\RecipientCategory::where('slug', 'ibu-hamil')->first();
        $balitaCat = \App\Models\RecipientCategory::where('slug', 'balita')->first();

        $recipients = [
            ['nama_penerima' => 'TK Dharma Wanita Babadan', 'recipient_category_id' => $tkCat->id, 'jumlah_siswa' => 45, 'jumlah_penerima' => 45],
            ['nama_penerima' => 'SD Negeri 1 Babadan', 'recipient_category_id' => $sdCat->id, 'jumlah_siswa' => 120, 'jumlah_penerima' => 120],
            ['nama_penerima' => 'SMP Negeri 1 Babadan', 'recipient_category_id' => $smpCat->id, 'jumlah_siswa' => 350, 'jumlah_penerima' => 350],
            ['nama_penerima' => 'SMA Negeri 1 Babadan', 'recipient_category_id' => $smaCat->id, 'jumlah_siswa' => 420, 'jumlah_penerima' => 420],
            ['nama_penerima' => 'Posyandu Mawar (Bumil)', 'recipient_category_id' => $bumilCat->id, 'jumlah_siswa' => 15, 'jumlah_penerima' => 10],
            ['nama_penerima' => 'Posyandu Melati (Balita)', 'recipient_category_id' => $balitaCat->id, 'jumlah_siswa' => 45, 'jumlah_penerima' => 40],
        ];

        foreach ($recipients as $recipient) {
            \App\Models\Recipient::create($recipient);
        }
    }
}
