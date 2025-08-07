<?php

namespace Database\Seeders;

use App\Models\CashFlowCategory;
use Illuminate\Database\Seeder;

class CashFlowCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            // Income categories
            [
                'name' => 'Iuran Warga',
                'description' => 'Pemasukan dari iuran bulanan warga',
                'type' => 'income',
                'is_active' => true,
            ],
            [
                'name' => 'Sumbangan',
                'description' => 'Sumbangan dari warga atau pihak luar',
                'type' => 'income',
                'is_active' => true,
            ],
            [
                'name' => 'Denda',
                'description' => 'Pemasukan dari denda pelanggaran',
                'type' => 'income',
                'is_active' => true,
            ],
            
            // Expense categories
            [
                'name' => 'Pemeliharaan Fasilitas',
                'description' => 'Pengeluaran untuk pemeliharaan fasilitas RT',
                'type' => 'expense',
                'is_active' => true,
            ],
            [
                'name' => 'Keamanan',
                'description' => 'Pengeluaran untuk biaya keamanan',
                'type' => 'expense',
                'is_active' => true,
            ],
            [
                'name' => 'Kebersihan',
                'description' => 'Pengeluaran untuk biaya kebersihan',
                'type' => 'expense',
                'is_active' => true,
            ],
            [
                'name' => 'Kegiatan Sosial',
                'description' => 'Pengeluaran untuk kegiatan sosial RT',
                'type' => 'expense',
                'is_active' => true,
            ],
            [
                'name' => 'Administrasi',
                'description' => 'Pengeluaran untuk administrasi RT',
                'type' => 'expense',
                'is_active' => true,
            ],
        ];

        foreach ($categories as $category) {
            CashFlowCategory::firstOrCreate(
                ['name' => $category['name'], 'type' => $category['type']],
                $category
            );
        }
    }
}