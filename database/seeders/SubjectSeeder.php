<?php

namespace Database\Seeders;

use App\Models\Subject;
use Illuminate\Database\Seeder;

class SubjectSeeder extends Seeder
{
    /**
     * Seed default elementary school subjects for SDN 2 Kadipiro.
     */
    public function run(): void
    {
        $subjects = [
            ['kode_mapel' => 'MTK', 'nama_mapel' => 'Matematika', 'kkm' => 75],
            ['kode_mapel' => 'BIN', 'nama_mapel' => 'Bahasa Indonesia', 'kkm' => 75],
            ['kode_mapel' => 'IPAS', 'nama_mapel' => 'IPAS', 'kkm' => 75],
            ['kode_mapel' => 'PPKN', 'nama_mapel' => 'PPKn', 'kkm' => 75],
            ['kode_mapel' => 'PAI', 'nama_mapel' => 'Pendidikan Agama', 'kkm' => 75],
            ['kode_mapel' => 'PJOK', 'nama_mapel' => 'PJOK', 'kkm' => 75],
            ['kode_mapel' => 'SBDP', 'nama_mapel' => 'Seni Budaya', 'kkm' => 75],
            ['kode_mapel' => 'BJW', 'nama_mapel' => 'Bahasa Jawa', 'kkm' => 75],
        ];

        foreach ($subjects as $subject) {
            Subject::updateOrCreate(
                ['nama_mapel' => $subject['nama_mapel']],
                [
                    'kode_mapel' => $subject['kode_mapel'],
                    'kkm' => $subject['kkm'],
                ]
            );
        }
    }
}
