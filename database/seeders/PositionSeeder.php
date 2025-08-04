<?php

namespace Database\Seeders;

use App\Models\Position;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class PositionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $positions = [
            // Level 1 - Top Management
            [
                'name' => 'Kepala Dinas',
                'code' => 'KADIS',
                'level' => 1,
                'max_trip_budget' => 50000000.00, // 50 juta
                'description' => 'Kepala Dinas Lingkungan Hidup',
                'is_active' => true,
            ],
            [
                'name' => 'Sekretaris Dinas',
                'code' => 'SEKDIS',
                'level' => 2,
                'max_trip_budget' => 35000000.00, // 35 juta
                'description' => 'Sekretaris Dinas Lingkungan Hidup',
                'is_active' => true,
            ],

            // Level 2 - Middle Management
            [
                'name' => 'Kepala Bidang',
                'code' => 'KABID',
                'level' => 3,
                'max_trip_budget' => 25000000.00, // 25 juta
                'description' => 'Kepala Bidang di lingkungan Dinas Lingkungan Hidup',
                'is_active' => true,
            ],
            [
                'name' => 'Kepala Sub Bagian',
                'code' => 'KASUBBAG',
                'level' => 4,
                'max_trip_budget' => 15000000.00, // 15 juta
                'description' => 'Kepala Sub Bagian di Sekretariat',
                'is_active' => true,
            ],
            [
                'name' => 'Kepala Seksi',
                'code' => 'KASI',
                'level' => 4,
                'max_trip_budget' => 15000000.00, // 15 juta
                'description' => 'Kepala Seksi di Bidang',
                'is_active' => true,
            ],
            [
                'name' => 'Kepala UPTD',
                'code' => 'KAUPTD',
                'level' => 4,
                'max_trip_budget' => 15000000.00, // 15 juta
                'description' => 'Kepala Unit Pelaksana Teknis Daerah',
                'is_active' => true,
            ],

            // Level 3 - Supervisor/Coordinator
            [
                'name' => 'Koordinator',
                'code' => 'KOOR',
                'level' => 5,
                'max_trip_budget' => 10000000.00, // 10 juta
                'description' => 'Koordinator kegiatan/program',
                'is_active' => true,
            ],

            // Level 4 - Staff/Functional
            [
                'name' => 'Analis Lingkungan Hidup Ahli Madya',
                'code' => 'ALHAM',
                'level' => 6,
                'max_trip_budget' => 7500000.00, // 7.5 juta
                'description' => 'Analis Lingkungan Hidup tingkat Ahli Madya',
                'is_active' => true,
            ],
            [
                'name' => 'Analis Lingkungan Hidup Ahli Muda',
                'code' => 'ALHAMU',
                'level' => 7,
                'max_trip_budget' => 5000000.00, // 5 juta
                'description' => 'Analis Lingkungan Hidup tingkat Ahli Muda',
                'is_active' => true,
            ],
            [
                'name' => 'Analis Lingkungan Hidup Ahli Pertama',
                'code' => 'ALHAP',
                'level' => 8,
                'max_trip_budget' => 3000000.00, // 3 juta
                'description' => 'Analis Lingkungan Hidup tingkat Ahli Pertama',
                'is_active' => true,
            ],
            [
                'name' => 'Pengawas Lingkungan Hidup',
                'code' => 'PLH',
                'level' => 7,
                'max_trip_budget' => 5000000.00, // 5 juta
                'description' => 'Pengawas Lingkungan Hidup',
                'is_active' => true,
            ],
            [
                'name' => 'Teknisi Lingkungan Hidup',
                'code' => 'TLH',
                'level' => 8,
                'max_trip_budget' => 3000000.00, // 3 juta
                'description' => 'Teknisi Lingkungan Hidup',
                'is_active' => true,
            ],

            // Administrative Staff
            [
                'name' => 'Analisis Kepegawaian',
                'code' => 'ANKEP',
                'level' => 7,
                'max_trip_budget' => 5000000.00, // 5 juta
                'description' => 'Analis Kepegawaian',
                'is_active' => true,
            ],
            [
                'name' => 'Analisis Keuangan',
                'code' => 'ANKEU',
                'level' => 7,
                'max_trip_budget' => 5000000.00, // 5 juta
                'description' => 'Analis Keuangan',
                'is_active' => true,
            ],
            [
                'name' => 'Pranata Komputer',
                'code' => 'PRKOM',
                'level' => 8,
                'max_trip_budget' => 3000000.00, // 3 juta
                'description' => 'Pranata Komputer/IT Support',
                'is_active' => true,
            ],
            [
                'name' => 'Staf Administrasi',
                'code' => 'STADM',
                'level' => 9,
                'max_trip_budget' => 2000000.00, // 2 juta
                'description' => 'Staf Administrasi Umum',
                'is_active' => true,
            ],

            // Support Staff
            [
                'name' => 'Sopir',
                'code' => 'SOPIR',
                'level' => 10,
                'max_trip_budget' => 1500000.00, // 1.5 juta
                'description' => 'Pengemudi kendaraan dinas',
                'is_active' => true,
            ],
            [
                'name' => 'Tenaga Kontrak',
                'code' => 'KONTRK',
                'level' => 10,
                'max_trip_budget' => 1000000.00, // 1 juta
                'description' => 'Tenaga Kontrak/Honorer',
                'is_active' => true,
            ],
        ];

        foreach ($positions as $position) {
            Position::create($position);
        }

        $this->command->info('Position seeder completed successfully!');
    }
}
