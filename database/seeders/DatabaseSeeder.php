<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Menjalankan seluruh seeder aplikasi secara berurutan.
     */
    public function run(): void
    {
        $this->call([
            AdminSeeder::class,
            CompanyProfileSeeder::class,
            ProductSeeder::class,
            ArticleSeeder::class,
            GallerySeeder::class,
        ]);
    }
}
