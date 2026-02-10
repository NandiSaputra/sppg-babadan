<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            // Navbar & General
            [
                'key' => 'site_name',
                'value' => 'SPPG Babadan',
                'display_name' => 'Nama Situs',
                'type' => 'text'
            ],
            [
                'key' => 'site_logo',
                'value' => null, // Placeholder or existing logo path if any
                'display_name' => 'Logo Situs',
                'type' => 'image'
            ],

            // Hero Section
            [
                'key' => 'hero_title',
                'value' => 'Nutrisi Tepat untuk Generasi Hebat',
                'display_name' => 'Judul Hero',
                'type' => 'text'
            ],
            [
                'key' => 'hero_subtitle',
                'value' => 'Program Satuan Pelayanan Pangan Bergizi (SPPG) mendukung tumbuh kembang anak dengan menu gizi seimbang dan higienis.',
                'display_name' => 'Subjudul Hero',
                'type' => 'textarea'
            ],
            [
                'key' => 'hero_image',
                'value' => 'https://images.unsplash.com/photo-1596461404969-9ae70bd2970a?q=80&w=1200',
                'display_name' => 'Gambar Hero',
                'type' => 'image'
            ],

            // About Section
            [
                'key' => 'about_title',
                'value' => 'Mewujudkan Generasi Bebas Stunting Melalui Gizi Berimbang',
                'display_name' => 'Judul Tentang Kami',
                'type' => 'text'
            ],
            [
                'key' => 'about_description',
                'value' => 'SPPG Babadan berkomitmen penuh dalam menyediakan solusi nutrisi menyeluruh bagi masyarakat. Mengedepankan standar higiene tinggi dan bahan pangan lokal berkualitas, kami hadir untuk memastikan setiap anak mendapatkan asupan gizi yang optimal demi masa depan bangsa yang lebih cerah.',
                'display_name' => 'Deskripsi Tentang Kami',
                'type' => 'textarea'
            ],
            [
                'key' => 'about_image_1',
                'value' => 'https://images.unsplash.com/photo-1556910103-1c02745aae4d?q=80&w=800',
                'display_name' => 'Gambar Tentang Kami 1 (Dapur/Higiene)',
                'type' => 'image'
            ],
            [
                'key' => 'about_image_2',
                'value' => 'https://images.unsplash.com/photo-1531206715517-5c0ba140b2b8?q=80&w=800',
                'display_name' => 'Gambar Tentang Kami 2 (Masyarakat/Komunitas)',
                'type' => 'image'
            ],
            [
                'key' => 'about_image_3',
                'value' => 'https://images.unsplash.com/photo-1481349510350-aa3da1757820?auto=format&fit=crop&q=80&w=400',
                'display_name' => 'Gambar Tentang Kami 3 (Visi/Misi)',
                'type' => 'image'
            ],
            // Footer & Contact
            [
                'key' => 'site_footer_description',
                'value' => 'Membangun masa depan desa melalui asupan nutrisi berkualitas untuk anak sekolah. Kami percaya setiap anak berhak mendapatkan makanan bergizi untuk pertumbuhan maksimal.',
                'display_name' => 'Deskripsi Footer',
                'type' => 'textarea'
            ],
            [
                'key' => 'site_address',
                'value' => 'Kantor Pemerintah Desa Babadan, Kec. Babadan, Kab. Ponorogo',
                'display_name' => 'Alamat Situs',
                'type' => 'textarea'
            ],
            [
                'key' => 'site_email1',
                'value' => 'info@babadan.desa.id',
                'display_name' => 'Email Situs 1',
                'type' => 'text'
            ],
            [
                'key' => 'site_email2',
                'value' => 'admin@babadan.desa.id',
                'display_name' => 'Email Situs 2',
                'type' => 'text'
            ],
            [
                'key' => 'site_facebook',
                'value' => '#',
                'display_name' => 'Link Facebook',
                'type' => 'text'
            ],
            [
                'key' => 'site_instagram',
                'value' => '#',
                'display_name' => 'Link Instagram',
                'type' => 'text'
            ],
        ];

        foreach ($settings as $setting) {
            Setting::updateOrCreate(['key' => $setting['key']], $setting);
        }
    }
}
