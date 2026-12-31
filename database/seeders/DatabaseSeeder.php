<?php

namespace Database\Seeders;

use App\Models\Jabatan;
use App\Models\Karyawan;
use App\Models\Penggajian;
use App\Models\Users;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {

        $jabatan = [
            ['nama_jabatan' => 'IT Support',      'gaji_pokok' => 4500000, 'tunjangan_jabatan' => 300000],
            ['nama_jabatan' => 'UI/UX Designer',  'gaji_pokok' => 5500000, 'tunjangan_jabatan' => 400000],
            ['nama_jabatan' => 'Web Developer',   'gaji_pokok' => 6000000, 'tunjangan_jabatan' => 500000],
            ['nama_jabatan' => 'Project Manager', 'gaji_pokok' => 9000000, 'tunjangan_jabatan' => 1000000],
        ];

        $karyawan = [
            [
                'id_jabatan'    => 4,
                'nomor_induk'   => 'TMP-001',
                'nama_karyawan' => 'Tony Stark',
                'alamat'        => 'Stark Tower',
                'no_telepon'    => '081234567890',
                'tanggal_masuk' => '2026-12-30',
                'created_at'    => now(),
                'updated_at'    => now(),
            ],
            [
                'id_jabatan'    => 3,
                'nomor_induk'   => 'TMP-002',
                'nama_karyawan' => 'Thor',
                'alamat'        => 'Asgard',
                'no_telepon'    => '012121212121',
                'tanggal_masuk' => '2026-12-30',
                'created_at'    => now(),
                'updated_at'    => now(),
            ],
            [
                'id_jabatan'    => 2,
                'nomor_induk'   => 'TMP-003',
                'nama_karyawan' => 'Steve',
                'alamat'        => '',
                'no_telepon'    => '',
                'tanggal_masuk' => '2026-12-30',
                'created_at'    => now(),
                'updated_at'    => now(),
            ],
        ];

        $penggajian = [
            [
                'id_karyawan'          => 1,
                'periode_bulan'        => 12,
                'periode_tahun'        => 2026,
                'jam_lembur'           => 2,
                'hari_absen'           => 0,
                'gaji_pokok'           => 9000000,
                'tunjangan_jabatan'    => 1000000,
                'tunjangan_masa_kerja' => 500000,
                'upah_lembur'          => 100000,
                'potongan_absen'       => 0,
                'gaji_bersih'          => 10600000,
                'tanggal_proses'       => '2026-12-30',
                'status'               => 'dibayar',
                'created_at'           => now(),
                'updated_at'           => now(),
            ],
            [
                'id_karyawan'          => 2,
                'periode_bulan'        => 12,
                'periode_tahun'        => 2026,
                'jam_lembur'           => 4,
                'hari_absen'           => 1,
                'gaji_pokok'           => 6000000,
                'tunjangan_jabatan'    => 500000,
                'tunjangan_masa_kerja' => 200000,
                'upah_lembur'          => 200000,
                'potongan_absen'       => 200000,
                'gaji_bersih'          => 6700000,
                'tanggal_proses'       => '2026-12-30',
                'status'               => 'pending',
                'created_at'           => now(),
                'updated_at'           => now(),
            ],
            [
                'id_karyawan'          => 3,
                'periode_bulan'        => 12,
                'periode_tahun'        => 2026,
                'jam_lembur'           => 0,
                'hari_absen'           => 0,
                'gaji_pokok'           => 5500000,
                'tunjangan_jabatan'    => 400000,
                'tunjangan_masa_kerja' => 150000,
                'upah_lembur'          => 0,
                'potongan_absen'       => 0,
                'gaji_bersih'          => 6050000,
                'tanggal_proses'       => '2026-12-30',
                'status'               => 'dibayar',
                'created_at'           => now(),
                'updated_at'           => now(),
            ],
        ];

        User::updateOrCreate(
            ['username' => 'admin'],
            ['id_karyawan' => null, 'password' => Hash::make('admin123'), 'role' => 'admin']
        );

        $users = [
            [
                'id_karyawan' => 1, // Tony Stark
                'username'    => 'tony',
                'password'    => Hash::make('password123'),
                'role'        => 'karyawan',
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'id_karyawan' => 2,
                'username'    => 'karyawan2',
                'password'    => Hash::make('password123'),
                'role'        => 'karyawan',
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'id_karyawan' => 3,
                'username'    => 'karyawan3',
                'password'    => Hash::make('password123'),
                'role'        => 'karyawan',
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
        ];

        foreach ($jabatan as $row) {
            Jabatan::updateOrCreate(['nama_jabatan' => $row['nama_jabatan']], $row);
        }

        foreach ($karyawan as $row) {
            Karyawan::updateOrCreate(['nomor_induk' => $row['nomor_induk']], $row);
        }

        foreach ($users as $row) {
            User::updateOrCreate(['username' => $row['username']], $row);
        }

        foreach ($penggajian as $row) {
            Penggajian::updateOrCreate(
                [
                    'id_karyawan'   => $row['id_karyawan'],
                    'periode_bulan' => $row['periode_bulan'],
                    'periode_tahun' => $row['periode_tahun'],
                ],
                $row
            );
        }
    }
}
