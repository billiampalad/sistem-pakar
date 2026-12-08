<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Urutan penting: penyakit & gejala dulu, baru aturan (karena aturan memakai keduanya).
     */
    public function run(): void
    {
        $this->call([
            AdminSeeder::class,
            PenyakitSeeder::class,
            GejalaSeeder::class,
            AturanSeeder::class,
        ]);
    }
}
