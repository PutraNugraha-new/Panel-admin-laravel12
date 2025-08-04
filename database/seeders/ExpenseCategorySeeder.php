<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Expanse_Category;

class ExpenseCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Transportasi Darat',
                'code' => 'TRANS_DARAT',
                'max_amount' => null, // Tidak dibatasi, tergantung jarak
                'daily_rate' => null,
                'description' => 'Biaya transportasi darat (bus, kereta, dll)',
                'requires_receipt' => true,
                'is_active' => true,
            ],
            [
                'name' => 'Transportasi Udara',
                'code' => 'TRANS_UDARA',
                'max_amount' => null,
                'daily_rate' => null,
                'description' => 'Biaya transportasi udara (pesawat)',
                'requires_receipt' => true,
                'is_active' => true,
            ],
            [
                'name' => 'Transportasi Laut',
                'code' => 'TRANS_LAUT',
                'max_amount' => null,
                'daily_rate' => null,
                'description' => 'Biaya transportasi laut (kapal)',
                'requires_receipt' => true,
                'is_active' => true,
            ],
            [
                'name' => 'Akomodasi/Penginapan',
                'code' => 'AKOMODASI',
                'max_amount' => 1500000.00, // 1.5 juta per malam
                'daily_rate' => 750000.00, // 750 ribu standar
                'description' => 'Biaya penginapan/hotel',
                'requires_receipt' => true,
                'is_active' => true,
            ],
            [
                'name' => 'Uang Harian',
                'code' => 'UANG_HARIAN',
                'max_amount' => 500000.00, // 500 ribu per hari
                'daily_rate' => 300000.00, // 300 ribu standar
                'description' => 'Uang harian untuk makan dan kebutuhan sehari-hari',
                'requires_receipt' => false,
                'is_active' => true,
            ],
            [
                'name' => 'Transportasi Lokal',
                'code' => 'TRANS_LOKAL',
                'max_amount' => 200000.00, // 200 ribu per hari
                'daily_rate' => 100000.00, // 100 ribu standar
                'description' => 'Biaya transportasi lokal di tempat tujuan (taksi, ojek, dll)',
                'requires_receipt' => false,
                'is_active' => true,
            ],
            [
                'name' => 'Konsumsi/Makan',
                'code' => 'KONSUMSI',
                'max_amount' => 300000.00, // 300 ribu per hari
                'daily_rate' => 150000.00, // 150 ribu standar
                'description' => 'Biaya makan diluar uang harian (untuk acara khusus)',
                'requires_receipt' => true,
                'is_active' => true,
            ],
            [
                'name' => 'Biaya Administrasi',
                'code' => 'ADMIN',
                'max_amount' => 100000.00,
                'daily_rate' => null,
                'description' => 'Biaya administrasi (fotokopi, materai, dll)',
                'requires_receipt' => true,
                'is_active' => true,
            ],
            [
                'name' => 'Biaya Komunikasi',
                'code' => 'KOMUNIKASI',
                'max_amount' => 150000.00,
                'daily_rate' => 50000.00,
                'description' => 'Biaya telepon, internet selama perjalanan dinas',
                'requires_receipt' => false,
                'is_active' => true,
            ],
            [
                'name' => 'Lain-lain',
                'code' => 'LAINNYA',
                'max_amount' => 500000.00,
                'daily_rate' => null,
                'description' => 'Biaya lain-lain yang tidak masuk kategori diatas',
                'requires_receipt' => true,
                'is_active' => true,
            ],
        ];

        foreach ($categories as $category) {
            Expanse_Category::create($category);
        }

        $this->command->info('ExpenseCategory seeder completed successfully!');
    }
}
