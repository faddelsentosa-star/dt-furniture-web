<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            AdminSeeder::class,
            ProfilPerusahaanSeeder::class,
            ProdukSeeder::class,
            ArtikelSeeder::class,
            GaleriSeeder::class,
        ]);
    }
}
