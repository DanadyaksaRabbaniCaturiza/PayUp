<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Karyawan;
use App\Models\Jabatan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class KaryawanController extends Controller
{
    public function showKaryawan(Request $request)
    {
        if (!session('id_user') || session('role') !== 'admin') {
            return redirect('/login');
        }

        $cari = $request->query('cari');

        $daftar_karyawan = Karyawan::join('jabatan', 'karyawan.id_jabatan', '=', 'jabatan.id_jabatan')
            ->leftjoin('users', 'karyawan.id_karyawan', '=', 'users.id_karyawan')
            ->select(
                'karyawan.nomor_induk',
                'karyawan.nama_karyawan',
                'jabatan.nama_jabatan',
                'users.username',
                'karyawan.alamat',
                'karyawan.no_telepon',
                'karyawan.tanggal_masuk',
            )
            ->when($cari, function ($query, $cari) {
                $query->where(function ($q) use ($cari) {
                    $q->where('karyawan.nama_karyawan', 'like', "%{$cari}%")
                        ->orWhere('karyawan.nomor_induk', 'like', "%{$cari}%");
                });
            })
            ->orderBy('karyawan.nama_karyawan')
            ->get();

        $jabatanList = Jabatan::orderBy('nama_jabatan')->get();

        return view('karyawan', compact('daftar_karyawan', 'jabatanList', 'cari'));
    }

    public function makeAccount(Request $request)
    {
        $request->validate([
            'nomor_induk'   => 'required|string|max:20|unique:karyawan,nomor_induk',
            'nama_karyawan' => 'required|string|max:100',
            'id_jabatan'    => 'required|exists:jabatan,id_jabatan',
            'alamat'        => 'nullable|string|max:255',
            'no_telepon'    => 'nullable|string|max:15',
            'tanggal_masuk' => 'required|date',
            'username'      => 'required|string|max:50|unique:users,username',
            'password'      => 'required|string|min:6',
        ]);

        DB::transaction(function () use ($request) {
            $karyawan = new Karyawan();
            $karyawan->nomor_induk   = $request->nomor_induk;
            $karyawan->nama_karyawan = $request->nama_karyawan;
            $karyawan->id_jabatan    = $request->id_jabatan;
            $karyawan->alamat        = $request->alamat;
            $karyawan->no_telepon    = $request->no_telepon;
            $karyawan->tanggal_masuk = $request->tanggal_masuk;
            $karyawan->status        = 'aktif';
            $karyawan->save();

            $user = new User();
            $user->id_karyawan = $karyawan->id_karyawan;
            $user->username    = $request->username;
            $user->password    = Hash::make($request->password);
            $user->role        = 'karyawan';
            $user->save();
        });

        return redirect('/admin')->with('success', 'Akun karyawan berhasil ditambahkan!');
    }
}
