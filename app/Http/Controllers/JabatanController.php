<?php

namespace App\Http\Controllers;

use App\Models\Jabatan;
use Illuminate\Http\Request;

class JabatanController extends Controller
{
    public function index(Request $request)
    {
        if (!session('id_user') || session('role') !== 'admin') {
            return redirect('/login');
        }

        $cari = $request->query('cari');

        $daftarJabatan = Jabatan::when($cari, fn($q) => $q->where('nama_jabatan', 'like', "%{$cari}%"))
            ->orderBy('gaji_pokok')
            ->get();

        // dipakai dropdown di modal Tambah Akun
        $jabatanList = Jabatan::all();

        return view('jabatan', compact('daftarJabatan', 'jabatanList', 'cari'));
    }

    public function create()
    {
        if (!session('id_user') || session('role') !== 'admin') {
            return redirect('/login');
        }

        $jabatanList = Jabatan::all();

        return view('jabatan.create', compact('jabatanList'));
    }

    public function store(Request $request)
    {
        if (!session('id_user') || session('role') !== 'admin') {
            return redirect('/login');
        }

        $data = $request->validate([
            'nama_jabatan'      => 'required|string|max:50|unique:jabatan,nama_jabatan',
            'gaji_pokok'        => 'required|numeric|min:0|max:9999999999',
            'tunjangan_jabatan' => 'required|numeric|min:0|max:9999999999',
        ]);

        Jabatan::create($data);

        return redirect('/jabatan')->with('success', 'Jabatan berhasil ditambahkan!');
    }
}
