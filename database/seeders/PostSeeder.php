<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $posts = [
            [
                'judul' => 'Launching Program SPPG Babadan',
                'isi' => 'Pemerintah Desa Babadan resmi meluncurkan Program Makan Bergizi Gratis...',
                'gambar' => 'posts/launching.jpg'
            ],
            [
                'judul' => 'Update Menu Gizi Februari 2026',
                'isi' => 'Berikut adalah daftar menu gizi terbaru yang akan disajikan bulan ini...',
                'gambar' => 'posts/menu-update.jpg'
            ],
        ];

        foreach ($posts as $post) {
            \App\Models\Post::create($post);
        }
    }
}
