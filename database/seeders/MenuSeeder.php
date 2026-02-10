<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $menus = [
            // TK
            [
                'nama_menu' => 'Bubur Ayam Wortel Ceria',
                'kategori' => 'TK / PAUD',
                'kalori' => 250,
                'protein' => 12,
                'vitamin' => 15,
                'bahan' => 'Beras Organik, Fillet Ayam Kampung, Wortel Segar, Kaldu Jamur Tanpa MSG, Daun Seledri.',
                'foto' => 'https://images.unsplash.com/photo-1626700051175-6818013e1d4f?q=80&w=800'
            ],
            // SD
            [
                'nama_menu' => 'Nasi Kuning Ikan Goreng Mentega',
                'kategori' => 'SD / MI',
                'kalori' => 450,
                'protein' => 25,
                'vitamin' => 20,
                'bahan' => 'Nasi Kuning (Kunyit, Santan), Ikan Fillet, Mentega, Tumis Buncis, Tempe Orek.',
                'foto' => 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?q=80&w=800'
            ],
            // SMP
            [
                'nama_menu' => 'Steak Ayam BBQ & Sayuran',
                'kategori' => 'SMP / MTs',
                'kalori' => 550,
                'protein' => 35,
                'vitamin' => 25,
                'bahan' => 'Dada Ayam Panggang, Saus BBQ Rumahan, Kentang Rebus, Wortel, Brokoli Steamed.',
                'foto' => 'https://images.unsplash.com/photo-1532550907401-a500c9a57435?q=80&w=800'
            ],
            // SMA
            [
                'nama_menu' => 'Salmon Panggang Lemon & Quinoa',
                'kategori' => 'SMA / SMK / MA',
                'kalori' => 600,
                'protein' => 40,
                'vitamin' => 30,
                'bahan' => 'Salmon Grill, Quinoa/Nasi Merah, Asparagus, Air Perasan Lemon, Olive Oil.',
                'foto' => 'https://images.unsplash.com/photo-1467003909585-2f8a72700288?q=80&w=800'
            ],
            // Ibu Hamil
            [
                'nama_menu' => 'Sup Iga Sapi Nutrisi Tinggi',
                'kategori' => 'Ibu Hamil',
                'kalori' => 650,
                'protein' => 45,
                'vitamin' => 40,
                'bahan' => 'Iga Sapi Pilihan, Kacang Merah, Tomat Segar, Kentang, Rempah-rempah Alami.',
                'foto' => 'https://images.unsplash.com/photo-1547592111-f712561273f9?q=80&w=800'
            ],
            // Balita
            [
                'nama_menu' => 'Puree Buah Naga & Pisang',
                'kategori' => 'Balita',
                'kalori' => 150,
                'protein' => 5,
                'vitamin' => 50,
                'bahan' => 'Buah Naga Merah, Pisang Ambon Matang, Sedikit ASI/Sufor.',
                'foto' => 'https://images.unsplash.com/photo-1555939594-58d7cb561ad1?q=80&w=800'
            ],
        ];

        foreach ($menus as $menu) {
            \App\Models\Menu::create($menu);
        }
    }
}
