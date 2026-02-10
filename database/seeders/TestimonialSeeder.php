<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TestimonialSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $testimonials = [
            [
                'nama' => 'Budi Santoso',
                'jabatan' => 'Kepala Sekolah',
                'instansi' => 'SD Negeri 1 Babadan',
                'foto' => 'testimonials/user1.jpg',
                'isi' => 'Program ini sangat membantu meningkatkan konsentrasi belajar siswa kami.',
                'status' => 'approved'
            ],
            [
                'nama' => 'Siti Aminah',
                'jabatan' => 'Orang Tua Murid',
                'instansi' => 'TK Dharma Wanita',
                'foto' => 'testimonials/user2.jpg',
                'isi' => 'Anak saya sekarang lebih lahap makan dan badannya jadi lebih sehat.',
                'status' => 'approved'
            ],
        ];

        foreach ($testimonials as $testimonial) {
            \App\Models\Testimonial::create($testimonial);
        }
    }
}
