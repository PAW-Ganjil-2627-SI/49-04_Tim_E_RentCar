<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Armada;

class ArmadaSeeder extends Seeder
{
    public function run(): void
    {
        $dataArmada = [
            [
                'nomor_plat' => 'D 1001 ABC',
                'merk' => 'Toyota Avanza',
                'tahun_pembuatan' => 2022,
                'transmisi' => 'Manual',
                'status' => 'Tersedia',
            ],
            [
                'nomor_plat' => 'D 1002 ABC',
                'merk' => 'Honda Brio',
                'tahun_pembuatan' => 2023,
                'transmisi' => 'Automatic',
                'status' => 'Disewa',
            ],
            [
                'nomor_plat' => 'D 1003 ABC',
                'merk' => 'Mitsubishi Xpander',
                'tahun_pembuatan' => 2021,
                'transmisi' => 'Automatic',
                'status' => 'Perawatan',
            ],
            [
                'nomor_plat' => 'D 1004 ABC',
                'merk' => 'Toyota Innova',
                'tahun_pembuatan' => 2024,
                'transmisi' => 'Automatic',
                'status' => 'Tersedia',
            ],
            [
                'nomor_plat' => 'D 1005 ABC',
                'merk' => 'Daihatsu Terios',
                'tahun_pembuatan' => 2022,
                'transmisi' => 'Manual',
                'status' => 'Tersedia',
            ],
        ];

        foreach ($dataArmada as $data) {
            Armada::firstOrCreate(
                ['nomor_plat' => $data['nomor_plat']],
                $data
            );
        }
    }
}