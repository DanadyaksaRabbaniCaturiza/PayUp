<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Penggajian extends Model
{
    protected $table = 'penggajian';
    protected $primaryKey = 'id_penggajian';

    protected $fillable = [
        'id_karyawan',
        'periode_bulan',
        'periode_tahun',
        'status',
        'jam_lembur',
        'hari_absen',
        'gaji_pokok',
        'tunjangan_jabatan',
        'tunjangan_masa_kerja',
        'upah_lembur',
        'potongan_absen',
        'gaji_bersih',
        'tanggal_proses',
    ];
    protected $casts = [
        'tanggal_proses' => 'date',
    ];

    // Setiap transaksi penggajian milik satu karyawan
    public function karyawan(): BelongsTo
    {
        return $this->belongsTo(Karyawan::class, 'id_karyawan', 'id_karyawan');
    }
}
