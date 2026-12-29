<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProfilDriverSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('profil_driver')->insert([
            [
                'nama' => 'Budi Santoso',
                'nomor_sim' => '3201012345670001',
                'status' => 'Aktif',
                'kontak' => '081234567801',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Andi Pratama',
                'nomor_sim' => '3201012345670002',
                'status' => 'Aktif',
                'kontak' => '081234567802',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Rizky Hidayat',
                'nomor_sim' => '3201012345670003',
                'status' => 'Nonaktif',
                'kontak' => '081234567803',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Dedi Kurniawan',
                'nomor_sim' => '3201012345670004',
                'status' => 'Aktif',
                'kontak' => '081234567804',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Eko Saputra',
                'nomor_sim' => '3201012345670005',
                'status' => 'Aktif',
                'kontak' => '081234567805',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
