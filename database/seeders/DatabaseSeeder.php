<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Default Admin
        \App\Models\User::updateOrCreate(
            ['email' => 'admin@babadan.desa.id'],
            [
                'name' => 'Admin SPPG',
                'password' => \Illuminate\Support\Facades\Hash::make('password'),
                'role' => 'admin',
            ]
        );

        $this->call([
            RecipientCategorySeeder::class,
            // RecipientSeeder::class,
            // MenuSeeder::class,
            // GallerySeeder::class,
            // TestimonialSeeder::class,
            // PostSeeder::class,
            SettingSeeder::class,
        ]);
    }
}
