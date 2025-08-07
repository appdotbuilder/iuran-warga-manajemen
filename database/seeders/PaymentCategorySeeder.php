<?php

namespace Database\Seeders;

use App\Models\PaymentCategory;
use Illuminate\Database\Seeder;

class PaymentCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Iuran Kebersihan',
                'description' => 'Iuran bulanan untuk kebersihan lingkungan RT',
                'amount' => 25000,
                'is_active' => true,
            ],
            [
                'name' => 'Iuran Keamanan',
                'description' => 'Iuran bulanan untuk keamanan RT',
                'amount' => 50000,
                'is_active' => true,
            ],
            [
                'name' => 'Iuran Sosial',
                'description' => 'Iuran untuk kegiatan sosial RT',
                'amount' => 15000,
                'is_active' => true,
            ],
            [
                'name' => 'Iuran Pemeliharaan',
                'description' => 'Iuran untuk pemeliharaan fasilitas RT',
                'amount' => 30000,
                'is_active' => true,
            ],
        ];

        foreach ($categories as $category) {
            PaymentCategory::firstOrCreate(
                ['name' => $category['name']],
                $category
            );
        }
    }
}