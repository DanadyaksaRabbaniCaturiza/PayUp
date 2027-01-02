<?php

namespace App\Http\Controllers;

use App\Models\Karyawan;
use App\Models\Penggajian;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PenggajianController extends Controller
{
    public function showPenggajian(Request $request)
    {
        if (!session('id_user') || session('role') !== 'admin') {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $cari   = $request->query('cari');
        $bulan  = $request->query('bulan');
        $tahun  = $request->query('tahun');
        $status = $request->query('status');

        $daftar_penggajian = Penggajian::leftJoin('karyawan', 'penggajian.id_karyawan', '=', 'karyawan.id_karyawan')
            ->leftJoin('jabatan', 'karyawan.id_jabatan', '=', 'jabatan.id_jabatan')
            ->select(
                'karyawan.nomor_induk',
                'karyawan.nama_karyawan',
                'jabatan.nama_jabatan',
                'penggajian.*'
            )
            ->when($cari, function ($query, $cari) {
                $query->where(function ($q) use ($cari) {
                    $q->where('karyawan.nama_karyawan', 'like', "%{$cari}%")
                        ->orWhere('karyawan.nomor_induk', 'like', "%{$cari}%");
                });
            })
            ->when($bulan, fn($q) => $q->where('penggajian.periode_bulan', $bulan))
            ->when($tahun, fn($q) => $q->where('penggajian.periode_tahun', $tahun))
            ->when($status, fn($q) => $q->where('penggajian.status', $status))
            ->orderByDesc('penggajian.periode_tahun')
            ->orderByDesc('penggajian.periode_bulan')
            ->orderBy('karyawan.nama_karyawan')
            ->get();

        $karyawanList = Karyawan::join('jabatan', 'karyawan.id_jabatan', '=', 'jabatan.id_jabatan')
            ->select(
                'karyawan.id_karyawan',
                'karyawan.nomor_induk',
                'karyawan.nama_karyawan',
                'karyawan.tanggal_masuk',
                'jabatan.nama_jabatan',
                'jabatan.gaji_pokok',
                'jabatan.tunjangan_jabatan'
            )
            ->orderBy('karyawan.nama_karyawan')
            ->get();

        $totalKaryawan  = Karyawan::count();
        $totalPayroll   = $daftar_penggajian->sum('gaji_bersih');
        $dibayar        = $daftar_penggajian->where('status', 'dibayar');
        $pending        = $daftar_penggajian->where('status', 'pending');

        $jumlahDibayar  = $dibayar->count();
        $nominalDibayar = $dibayar->sum('gaji_bersih');
        $jumlahPending  = $pending->count();
        $nominalPending = $pending->sum('gaji_bersih');

        return view('admin', compact(
            'daftar_penggajian',
            'karyawanList',
            'cari',
            'bulan',
            'tahun',
            'status',
            'totalKaryawan',
            'totalPayroll',
            'jumlahDibayar',
            'nominalDibayar',
            'jumlahPending',
            'nominalPending'
        ));
    }

    public function makePenggajian(Request $request, $id = null)
    {
        if (!session('id_user')) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        if (session('role') !== 'admin') {
            return back()->with('error', 'Hanya admin yang boleh membuat penggajian.');
        }

        $data = $request->validate([
            'id_karyawan'   => 'required|exists:karyawan,id_karyawan',
            'periode_bulan' => 'required|integer|between:1,12',
            'periode_tahun' => 'required|integer|min:2020|max:2100',
            'jam_lembur'    => 'required|integer|min:0',
            'hari_absen'    => 'required|integer|min:0|max:26',
            'status'        => 'required|in:pending,dibayar',
        ]);

        // 1. Cek duplikat karyawan + periode
        $sudahAda = Penggajian::where('id_karyawan', $id == null ? $data['id_karyawan'] : $id)
            ->where('periode_bulan', $data['periode_bulan'])
            ->where('periode_tahun', $data['periode_tahun'])
            ->exists();

        if ($sudahAda) {
            return back()
                ->withInput()
                ->with('error', 'Karyawan tersebut sudah memiliki data penggajian pada periode ini.');
        }

        // 2. Ambil gaji pokok & tunjangan langsung dari jabatan karyawan
        $karyawan = Karyawan::join('jabatan', 'karyawan.id_jabatan', '=', 'jabatan.id_jabatan')
            ->select('karyawan.tanggal_masuk', 'jabatan.gaji_pokok', 'jabatan.tunjangan_jabatan')
            ->where('karyawan.id_karyawan', $id == null ? $data['id_karyawan'] : $id)
            ->firstOrFail();

        $gajiPokok        = (float) $karyawan->gaji_pokok;
        $tunjanganJabatan = (float) $karyawan->tunjangan_jabatan;

        // 3. Hitung masa kerja (tahun penuh antara tanggal masuk dan periode gaji)
        $tanggalMasuk = Carbon::parse($karyawan->tanggal_masuk);
        $akhirPeriode = Carbon::create((int) $data['periode_tahun'], (int) $data['periode_bulan'], 1)->endOfMonth();
        $masaKerja    = $tanggalMasuk->gt($akhirPeriode) ? 0 : (int) $tanggalMasuk->diffInYears($akhirPeriode);

        $tunjanganMasaKerja = match (true) {
            $masaKerja < 1 => 0,
            $masaKerja < 3 => 150000,
            $masaKerja < 5 => 300000,
            default        => 500000,
        };

        // 4. Batas maksimal jam lembur = 40 jam
        $jamLemburDihitung = min((int) $data['jam_lembur'], 40);
        $upahLembur        = (int) round($jamLemburDihitung * ($gajiPokok / 173) * 1.5);

        // 5. Potongan absen & gaji bersih
        $potonganAbsen = (int) $data['hari_absen'] * 150000;
        $gajiBersih    = $gajiPokok + $tunjanganJabatan + $tunjanganMasaKerja + $upahLembur - $potonganAbsen;

        Penggajian::create([
            'id_karyawan'          => $data['id_karyawan'],
            'periode_bulan'        => $data['periode_bulan'],
            'periode_tahun'        => $data['periode_tahun'],
            'jam_lembur'           => $jamLemburDihitung,
            'hari_absen'           => $data['hari_absen'],
            'gaji_pokok'           => $gajiPokok,
            'tunjangan_jabatan'    => $tunjanganJabatan,
            'tunjangan_masa_kerja' => $tunjanganMasaKerja,
            'upah_lembur'          => $upahLembur,
            'potongan_absen'       => $potonganAbsen,
            'gaji_bersih'          => $gajiBersih,
            'tanggal_proses'       => now()->toDateString(),
            'status'               => $data['status'],
        ]);

        if ($request -> routeIs('penggajianPribadi.create')) {
            return back()->with('success', 'Data penggajian berhasil disimpan.');
        }

        return redirect('/admin')->with('success', 'Data penggajian berhasil disimpan.');
    }

    public function changeStatus($id)
    {
        if (!session('id_user')) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        if (session('role') !== 'admin') {
            return back()->with('error', 'Hanya admin yang boleh mengubah status.');
        }

        $penggajian = Penggajian::where('id_penggajian', $id)->firstOrFail();

        if ($penggajian->status === 'dibayar') {
            $penggajian->status = 'pending';
        } else {
            $penggajian->status = 'dibayar';
            $penggajian->tanggal_proses = now()->toDateString();
        }

        $penggajian->save();

        return back()->with('success', 'Status penggajian berhasil diubah.');
    }

    public function deletePenggajian($id)
    {
        if (!session('id_user')) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        if (session('role') !== 'admin') {
            return back()->with('error', 'Hanya admin yang boleh menghapus penggajian.');
        }

        Penggajian::where('id_penggajian', $id)->firstOrFail()->delete();

        return back()->with('success', 'Data penggajian berhasil dihapus.');
    }
}
