<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PaketRental;

class PaketRentalSeeder extends Seeder
{
    public function run(): void
    {
        $dataPaket = [
            ['nama_paket' => 'Harian', 'durasi_sewa' => '1 Hari', 'ketentuan' => 'BBM ditanggung penyewa'],
            ['nama_paket' => 'Mingguan', 'durasi_sewa' => '7 Hari', 'ketentuan' => 'Wajib menyerahkan KTP dan SIM A'],
            ['nama_paket' => 'Bulanan', 'durasi_sewa' => '30 Hari', 'ketentuan' => 'Servis rutin ditanggung rental'],
        ];

        foreach ($dataPaket as $data) {
            PaketRental::firstOrCreate(
                ['nama_paket' => $data['nama_paket']],
                $data
            );
        }
    }
}