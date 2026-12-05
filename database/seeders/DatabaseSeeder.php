<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Classroom;
use App\Models\Student;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Admin Sekolah
        User::updateOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'Admin Sekolah',
                'password' => Hash::make('password123'),
                'role' => 'admin',
            ]
        );

        // 2. Akun Guru
        $guru = User::updateOrCreate(
            ['email' => 'guru@gmail.com'],
            [
                'name' => 'Budi Santoso, S.Pd.',
                'password' => Hash::make('password123'),
                'role' => 'guru',
            ]
        );

        // 3. Data Master Kelas
        $kelas1 = Classroom::updateOrCreate(
            ['nama_kelas' => 'Kelas 1A'],
            ['user_id' => $guru->id]
        );
        Classroom::firstOrCreate(['nama_kelas' => 'Kelas 2A']);

        // 4. Dummy Data Siswa SDN 2 Kadipiro
        Student::updateOrCreate(
            ['nis' => '2026001'],
            [
                'classroom_id' => $kelas1->id,
                'nama_lengkap' => 'Ahmad Rizky',
                'jenis_kelamin' => 'L',
            ]
        );

        Student::updateOrCreate(
            ['nis' => '2026002'],
            [
                'classroom_id' => $kelas1->id,
                'nama_lengkap' => 'Siti Nurhaliza',
                'jenis_kelamin' => 'P',
            ]
        );

        // 5. Data Master Mata Pelajaran
        $this->call(SubjectSeeder::class);
    }
}
