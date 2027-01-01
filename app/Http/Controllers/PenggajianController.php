<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Karyawan;
use App\Models\Jabatan;
use App\Models\Penggajian;
use Illuminate\Validation\Rule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PenggajianController extends Controller
{
    public function showPenggajian(Request $request)
    {
        if (!session('id_user') || session('role') !== 'admin') {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $cari = $request->query('cari');

        $daftar_penggajian  = Penggajian::leftJoin('karyawan', 'penggajian.id_karyawan', '=', 'karyawan.id_karyawan')
            ->leftjoin('jabatan', 'karyawan.id_jabatan', '=', 'jabatan.id_jabatan')
            ->select(
                'karyawan.nama_karyawan',
                'jabatan.nama_jabatan',
                'penggajian.*'
            )->when($cari, function ($query, $cari) {
                $query->where(function ($q) use ($cari) {
                    $q->where('karyawan.nama_karyawan', 'like', "%{$cari}%");
                });
            })
            ->orderBy('karyawan.nama_karyawan')
            ->get();

        $karyawanList = Karyawan::leftjoin('jabatan', 'karyawan.id_jabatan', '=', 'jabatan.id_jabatan')->get();

        return view('penggajian', compact('daftar_penggajian', 'karyawanList', 'cari'));
    }

    public function makePenggajian(Request $request)
    {
        if (!session('id_user') || session('role') !== 'admin') {
            abort(403, 'Hanya admin yang boleh membuat penggajian.');
        }

        $request->validate([]);
    }

    public function changeStatus($id)
    {
        if (session('role') !== 'admin') {
            return back()->with('error', 'Hanya admin yang boleh mengubah status.');
        }

        $penggajian = Penggajian::where('id_penggajian', $id)->firstOrFail();

        if ($penggajian->status === 'dibayar') {
            $penggajian->status = 'pending';
        } else {
            $penggajian->status = 'dibayar';
            $penggajian->tanggal_proses = now()->toDateString(); // opsional: perbarui tgl bayar
        }

        $penggajian->save();

        return back()->with('success', 'Status penggajian berhasil diubah.');
    }
}
