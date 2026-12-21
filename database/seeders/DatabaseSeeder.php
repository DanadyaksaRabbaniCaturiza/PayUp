<?php

namespace Database\Seeders;

use App\Models\Jabatan;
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

        foreach ($jabatan as $row) {
            Jabatan::updateOrCreate(['nama_jabatan' => $row['nama_jabatan']], $row);
        }

        User::updateOrCreate(
            ['username' => 'admin'],
            ['id_karyawan' => null, 'password' => Hash::make('admin123'), 'role' => 'admin']
        );
    }
}
