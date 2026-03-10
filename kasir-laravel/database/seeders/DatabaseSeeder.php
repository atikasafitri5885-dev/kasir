<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // PANGGIL AdminSeeder!
        $this->call([
            AdminSeeder::class, // pastikan file AdminSeeder sudah ada dan benar
        ]);
    }
}
