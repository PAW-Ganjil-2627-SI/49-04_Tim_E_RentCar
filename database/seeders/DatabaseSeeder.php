<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Database\Seeders\ProfilDriverSeeder;
use Database\Seeders\ArmadaSeeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            ProfilDriverSeeder::class,
            ArmadaSeeder::class,
            PaketRentalSeeder::class,
        ]);
    }
}

