<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Jabatan;
use App\Models\Karyawan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (session('id_user')) {
            if (session('role') === 'admin') {
                return redirect('/adminpage');
            }
            return redirect('/karyawan/' . session('id_karyawan'));
        }

        return view('loginpage');
    }

    public function processLogin(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        $user = User::where('username', $request->username)->first();

        if ($user && Hash::check($request->password, $user->password)) {
            $request->session()->regenerate();

            session([
                'id_user'     => $user->id_user,
                'id_karyawan' => $user->id_karyawan,
                'username'    => $user->username,
                'role'        => $user->role,
            ]);

            if ($user->role === 'admin') {
                return redirect('/adminpage');
            }

            return redirect("/karyawan/{$user->id_karyawan}");
        }

        return back()
            ->withErrors(['username' => 'Username atau kata sandi salah!'])
            ->onlyInput('username');
    }

    public function logout(Request $request)
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }

    public function dashboard()
    {
        if (!session('id_user') || session('role') !== 'admin') {
            return redirect('/login');
        }

        $jabatanList = Jabatan::all();
        return view('adminpage', compact('jabatanList'));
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

        return redirect('/adminpage')->with('success', 'Akun karyawan berhasil ditambahkan!');
    }
}
