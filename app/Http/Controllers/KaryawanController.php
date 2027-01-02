<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Karyawan;
use App\Models\Jabatan;
use App\Models\Penggajian;
use Illuminate\Validation\Rule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class KaryawanController extends Controller
{
    public function showKaryawan(Request $request)
    {
        if (!session('id_user') || session('role') !== 'admin') {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $cari = $request->query('cari');

        $daftar_karyawan = Karyawan::join('jabatan', 'karyawan.id_jabatan', '=', 'jabatan.id_jabatan')
            ->leftjoin('users', 'karyawan.id_karyawan', '=', 'users.id_karyawan')
            ->select(
                'karyawan.id_karyawan',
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

    public function showProfile($id)
    {
        if (!session('id_user')) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        if (session('role') !== 'admin' && (int) session('id_karyawan') !== (int) $id) {
            abort(403, 'Tidak boleh melihat akun orang lain.');
        }

        $karyawan = Karyawan::join('jabatan', 'karyawan.id_jabatan', '=', 'jabatan.id_jabatan')
            ->leftjoin('users', 'karyawan.id_karyawan', '=', 'users.id_karyawan')
            ->select(
                'karyawan.*',
                'jabatan.*',
                'users.username'
            )
            ->where('karyawan.id_karyawan', $id)->first();

        abort_if(!$karyawan, 404);

        $riwayatPenggajian = Penggajian::where('id_karyawan', $id)->get();

        return view('profile', compact('karyawan', 'riwayatPenggajian'));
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
            $karyawan->save();

            $user = new User();
            $user->id_karyawan = $karyawan->id_karyawan;
            $user->username    = $request->username;
            $user->password    = Hash::make($request->password);
            $user->role        = 'karyawan';
            $user->save();
        });

        return redirect('/karyawan')->with('success', 'Akun karyawan berhasil ditambahkan!');
    }

    public function deleteKaryawan($id)
    {
        if (!session('id_user') || session('role') !== 'admin') {
            return back()->with('error', 'Hanya admin yang boleh menghapus karyawan.');
        }

        DB::transaction(function () use ($id) {
            Penggajian::where('id_karyawan', $id)->delete();
            Karyawan::where('id_karyawan', $id)->firstOrFail()->delete();
        });

        return redirect('/karyawan')->with('success', 'Karyawan berhasil dihapus');
    }

    public function updateKaryawan(Request $request, $id)
    {
        if (!session('id_user')) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        if (session('role') !== 'admin' && (int) session('id_karyawan') !== (int) $id) {
            return redirect('/profile/' . session('id_karyawan'))->with('error', 'Tidak boleh mengedit akun orang lain.');
        }

        $data = $request->validate([
            'nama_karyawan' => 'required|string|max:100',
            'no_telepon'    => 'nullable|string|max:15',
            'alamat'        => 'nullable|string|max:255',
            'username'      => ['required', 'string', 'max:50', Rule::unique('users', 'username')->ignore($id, 'id_karyawan')],
            'password'      => 'nullable|string|min:6',
        ]);

        //Update tabel karyawan
        Karyawan::where('id_karyawan', $id)->update([
            'nama_karyawan' => $data['nama_karyawan'],
            'no_telepon'    => $data['no_telepon'],
            'alamat'        => $data['alamat'],
        ]);

        //Update tabel users
        $userData = ['username' => $data['username']];

        if ($request->filled('password')) {
            $userData['password'] = Hash::make($data['password']);
        }

        User::where('id_karyawan', $id)->update($userData);

        //Sinkronkan session jika mengedit akun sendiri
        if ((int) session('id_karyawan') === (int) $id) {
            session(['username' => $data['username']]);
        }

        return redirect('/profile/' . $id)->with('success', 'Update berhasil');
    }
}
