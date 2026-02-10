<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Gallery;

class GallerySeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'judul' => 'Distribusi Makan Siang SDN 1 Babadan',
                'foto' => 'https://images.unsplash.com/photo-1544333346-64e4fe1fdeb5?q=80&w=1200'
            ],
            [
                'judul' => 'Proses Pengolahan Dapur Higienis',
                'foto' => 'https://images.unsplash.com/photo-1556910103-1c02745aae4d?q=80&w=1200'
            ],
            [
                'judul' => 'Pemeriksaan Bahan Baku Segar',
                'foto' => 'https://images.unsplash.com/photo-1490818387583-1baba5e638af?q=80&w=1200'
            ],
            [
                'judul' => 'Sosialisasi Gizi Bersama Orang Tua',
                'foto' => 'https://images.unsplash.com/photo-1531206715517-5c0ba140b2b8?q=80&w=1200'
            ],
            [
                'judul' => 'Monitoring Pertumbuhan Anak TK',
                'foto' => 'https://images.unsplash.com/photo-1502444330042-d1a190038870?q=80&w=1200'
            ],
            [
                'judul' => 'Kunjungan Tim Kesehatan Puskesmas',
                'foto' => 'https://images.unsplash.com/photo-1505751172107-1bc23f990924?q=80&w=1200'
            ],
            [
                'judul' => 'Pelatihan Juru Masak SPPG',
                'foto' => 'https://images.unsplash.com/photo-1559925393-8be0ec41b52e?q=80&w=1200'
            ],
            [
                'judul' => 'Penyajian Menu 4 Sehat 5 Sempurna',
                'foto' => 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?q=80&w=1200'
            ],
            [
                'judul' => 'Kebersihan Lingkungan SPPG Babadan',
                'foto' => 'https://images.unsplash.com/photo-1581578731548-c64695cc6958?q=80&w=1200'
            ],
        ];

        foreach ($items as $item) {
            Gallery::create($item);
        }
    }
}
