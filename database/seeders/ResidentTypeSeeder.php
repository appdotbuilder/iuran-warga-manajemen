<?php

namespace Database\Seeders;

use App\Models\ResidentType;
use Illuminate\Database\Seeder;

class ResidentTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $types = [
            [
                'name' => 'Kepala Keluarga',
                'description' => 'Kepala keluarga yang bertanggung jawab atas rumah tangga',
                'is_active' => true,
            ],
            [
                'name' => 'Anggota Keluarga',
                'description' => 'Anggota keluarga dewasa',
                'is_active' => true,
            ],
            [
                'name' => 'Penyewa',
                'description' => 'Warga yang menyewa rumah di RT',
                'is_active' => true,
            ],
            [
                'name' => 'Kontrak',
                'description' => 'Warga yang tinggal dengan sistem kontrak',
                'is_active' => true,
            ],
        ];

        foreach ($types as $type) {
            ResidentType::firstOrCreate(
                ['name' => $type['name']],
                $type
            );
        }
    }
}