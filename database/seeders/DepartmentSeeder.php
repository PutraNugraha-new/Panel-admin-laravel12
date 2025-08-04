<?php

namespace Database\Seeders;

use App\Models\Departement;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class DepartmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $departments = [
            [
                'name' => 'Sekretariat',
                'code' => 'SEKRE',
                'description' => 'Sekretariat Dinas Lingkungan Hidup',
                'is_active' => true,
            ],
            [
                'name' => 'Bidang Pengendalian Pencemaran dan Kerusakan Lingkungan',
                'code' => 'PPKL',
                'description' => 'Bidang yang menangani pengendalian pencemaran air, udara, tanah dan kerusakan lingkungan',
                'is_active' => true,
            ],
            [
                'name' => 'Bidang Penataan dan Penaatan Lingkungan',
                'code' => 'PPL',
                'description' => 'Bidang yang menangani AMDAL, UKL-UPL, dan penaatan lingkungan',
                'is_active' => true,
            ],
            [
                'name' => 'Bidang Pengelolaan Sampah dan Limbah B3',
                'code' => 'PSLB3',
                'description' => 'Bidang yang menangani pengelolaan sampah dan limbah bahan berbahaya dan beracun',
                'is_active' => true,
            ],
            [
                'name' => 'Bidang Konservasi dan Keanekaragaman Hayati',
                'code' => 'KKH',
                'description' => 'Bidang yang menangani konservasi sumber daya alam dan keanekaragaman hayati',
                'is_active' => true,
            ],
            [
                'name' => 'Unit Pelaksana Teknis Daerah (UPTD)',
                'code' => 'UPTD',
                'description' => 'Unit pelaksana teknis di tingkat kecamatan/wilayah',
                'is_active' => true,
            ],
        ];

        foreach ($departments as $department) {
            Departement::create($department);
        }

        $this->command->info('Department seeder completed successfully!');
    }
}
