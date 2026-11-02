<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $this->call([
            EstablecimientoSeeder::class,
            CatalogoActividadesSeeder::class,
            AdministradorSeeder::class,
        ]);
    }
}
