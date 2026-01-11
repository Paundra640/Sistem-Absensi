<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class StudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $students = [
            [
                'username' => 'siswa001',
                'nis' => '2024001',
                'nama_siswa' => 'Ahmad Rizki Pratama',
                'nama_lengkap' => 'Ahmad Rizki Pratama',
                'kelas' => 'XII IPA 1',
                'jenis_kelamin' => 'L',
                'tahun_ajaran' => '2024/2025',
                'role' => 'siswa',
                'password' => Hash::make('password123'),
                'email' => 'ahmad.rizki@student.sch.id'
            ],
            [
                'username' => 'siswa002',
                'nis' => '2024002',
                'nama_siswa' => 'Siti Nurhaliza',
                'nama_lengkap' => 'Siti Nurhaliza',
                'kelas' => 'XII IPA 1',
                'jenis_kelamin' => 'P',
                'tahun_ajaran' => '2024/2025',
                'role' => 'siswa',
                'password' => Hash::make('password123'),
                'email' => 'siti.nurhaliza@student.sch.id'
            ],
            [
                'username' => 'siswa003',
                'nis' => '2024003',
                'nama_siswa' => 'Budi Santoso',
                'nama_lengkap' => 'Budi Santoso',
                'kelas' => 'XII IPS 1',
                'jenis_kelamin' => 'L',
                'tahun_ajaran' => '2024/2025',
                'role' => 'siswa',
                'password' => Hash::make('password123'),
                'email' => 'budi.santoso@student.sch.id'
            ],
            [
                'username' => 'siswa004',
                'nis' => '2024004',
                'nama_siswa' => 'Dewi Sartika',
                'nama_lengkap' => 'Dewi Sartika',
                'kelas' => 'XII IPS 1',
                'jenis_kelamin' => 'P',
                'tahun_ajaran' => '2024/2025',
                'role' => 'siswa',
                'password' => Hash::make('password123'),
                'email' => 'dewi.sartika@student.sch.id'
            ],
            [
                'username' => 'siswa005',
                'nis' => '2024005',
                'nama_siswa' => 'Andi Wijaya',
                'nama_lengkap' => 'Andi Wijaya',
                'kelas' => 'XI IPA 2',
                'jenis_kelamin' => 'L',
                'tahun_ajaran' => '2024/2025',
                'role' => 'siswa',
                'password' => Hash::make('password123'),
                'email' => 'andi.wijaya@student.sch.id'
            ],
            [
                'username' => 'siswa006',
                'nis' => '2024006',
                'nama_siswa' => 'Maya Sari',
                'nama_lengkap' => 'Maya Sari',
                'kelas' => 'XI IPA 2',
                'jenis_kelamin' => 'P',
                'tahun_ajaran' => '2024/2025',
                'role' => 'siswa',
                'password' => Hash::make('password123'),
                'email' => 'maya.sari@student.sch.id'
            ],
            [
                'username' => 'siswa007',
                'nis' => '2024007',
                'nama_siswa' => 'Rudi Hermawan',
                'nama_lengkap' => 'Rudi Hermawan',
                'kelas' => 'X IPA 1',
                'jenis_kelamin' => 'L',
                'tahun_ajaran' => '2024/2025',
                'role' => 'siswa',
                'password' => Hash::make('password123'),
                'email' => 'rudi.hermawan@student.sch.id'
            ],
            [
                'username' => 'siswa008',
                'nis' => '2024008',
                'nama_siswa' => 'Lina Marlina',
                'nama_lengkap' => 'Lina Marlina',
                'kelas' => 'X IPA 1',
                'jenis_kelamin' => 'P',
                'tahun_ajaran' => '2024/2025',
                'role' => 'siswa',
                'password' => Hash::make('password123'),
                'email' => 'lina.marlina@student.sch.id'
            ]
        ];

        foreach ($students as $student) {
            User::updateOrCreate(
                ['username' => $student['username']],
                $student
            );
        }

        $this->command->info('Sample students created successfully!');
    }
}