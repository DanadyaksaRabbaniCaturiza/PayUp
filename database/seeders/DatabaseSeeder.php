<?php

namespace Database\Seeders;

use App\Models\Jabatan;
use App\Models\Karyawan;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Data Jabatan
        $jabatanData = [
            ['nama_jabatan' => 'IT Support',      'gaji_pokok' => 4500000, 'tunjangan_jabatan' => 300000],
            ['nama_jabatan' => 'UI/UX Designer',  'gaji_pokok' => 5500000, 'tunjangan_jabatan' => 400000],
            ['nama_jabatan' => 'Web Developer',   'gaji_pokok' => 6000000, 'tunjangan_jabatan' => 500000],
            ['nama_jabatan' => 'Project Manager', 'gaji_pokok' => 9000000, 'tunjangan_jabatan' => 1000000],
        ];

        $jabatanMap = [];
        foreach ($jabatanData as $row) {
            $jabatanMap[$row['nama_jabatan']] = Jabatan::updateOrCreate(
                ['nama_jabatan' => $row['nama_jabatan']],
                [
                    'gaji_pokok'        => $row['gaji_pokok'],
                    'tunjangan_jabatan' => $row['tunjangan_jabatan'],
                ]
            );
        }

        // 2. Data Karyawan (id_jabatan diambil dinamis dari $jabatanMap)
        $karyawanData = [
            [
                'jabatan'       => 'Project Manager',
                'nomor_induk'   => 'TMP-001',
                'nama_karyawan' => 'Tony Stark',
                'alamat'        => 'Stark Tower',
                'no_telepon'    => '081234567890',
                'tanggal_masuk' => '2020-05-10', // Masa kerja >= 5 tahun (tunjangan 500.000)
            ],
            [
                'jabatan'       => 'Web Developer',
                'nomor_induk'   => 'TMP-002',
                'nama_karyawan' => 'Thor',
                'alamat'        => 'Asgard',
                'no_telepon'    => '081212121212',
                'tanggal_masuk' => '2024-03-15', // Masa kerja 1-<3 tahun (tunjangan 150.000)
            ],
            [
                'jabatan'       => 'UI/UX Designer',
                'nomor_induk'   => 'TMP-003',
                'nama_karyawan' => 'Steve',
                'alamat'        => null,
                'no_telepon'    => null,
                'tanggal_masuk' => '2026-08-01', // Masa kerja < 1 tahun (tunjangan 0)
            ],
        ];

        $karyawanMap = [];
        foreach ($karyawanData as $row) {
            $karyawanMap[$row['nomor_induk']] = Karyawan::updateOrCreate(
                ['nomor_induk' => $row['nomor_induk']],
                [
                    'id_jabatan'    => $jabatanMap[$row['jabatan']]->id_jabatan,
                    'nama_karyawan' => $row['nama_karyawan'],
                    'alamat'        => $row['alamat'],
                    'no_telepon'    => $row['no_telepon'],
                    'tanggal_masuk' => $row['tanggal_masuk'],
                ]
            );
        }

        // 3. Akun Login
        User::updateOrCreate(
            ['username' => 'admin'],
            [
                'id_karyawan' => null,
                'password'    => Hash::make('admin123'),
                'role'        => 'admin',
            ]
        );

        $usersData = [
            ['nomor_induk' => 'TMP-001', 'username' => 'tony',      'password' => 'password123'],
            ['nomor_induk' => 'TMP-002', 'username' => 'karyawan2', 'password' => 'password123'],
            ['nomor_induk' => 'TMP-003', 'username' => 'karyawan3', 'password' => 'password123'],
        ];

        foreach ($usersData as $row) {
            User::updateOrCreate(
                ['username' => $row['username']],
                [
                    'id_karyawan' => $karyawanMap[$row['nomor_induk']]->id_karyawan,
                    'password'    => Hash::make($row['password']),
                    'role'        => 'karyawan',
                ]
            );
        }
    }
}
