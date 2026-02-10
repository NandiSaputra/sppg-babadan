<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RecipientCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'TK / PAUD', 'slug' => 'tk-paud'],
            ['name' => 'SD / MI', 'slug' => 'sd-mi'],
            ['name' => 'SMP / MTs', 'slug' => 'smp-mts'],
            ['name' => 'SMA / SMK / MA', 'slug' => 'sma-smk-ma'],
            ['name' => 'Ibu Hamil', 'slug' => 'ibu-hamil'],
            ['name' => 'Balita', 'slug' => 'balita'],
            ['name' => 'Lansia', 'slug' => 'lansia'],
            ['name' => 'Lain-lain', 'slug' => 'lain-lain'],
        ];

        foreach ($categories as $category) {
            \App\Models\RecipientCategory::updateOrCreate(['slug' => $category['slug']], $category);
        }
    }
}
