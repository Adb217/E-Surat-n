<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            AdminSeeder::class,
            KlasifikasiSuratSeeder::class,
            JenisSuratSeeder::class,
            PenandatanganSekolahSeeder::class,
            PengaturanSekolahSeeder::class,
        ]);
    }
}
