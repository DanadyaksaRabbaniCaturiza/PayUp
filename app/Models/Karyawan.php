<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Karyawan extends Model
{
    protected $table = 'karyawan';
    protected $primaryKey = 'id_karyawan';

    protected $fillable = [
        'id_jabatan', 'nomor_induk', 'nama_karyawan',
        'alamat', 'no_telepon', 'tanggal_masuk', 'status',
    ];

    protected $casts = [
        'tanggal_masuk' => 'date',
    ];

    // Setiap karyawan memiliki satu jabatan
    public function jabatan(): BelongsTo
    {
        return $this->belongsTo(Jabatan::class, 'id_jabatan', 'id_jabatan');
    }

    // 1 karyawan memiliki banyak data penggajian
    public function penggajian(): HasMany
    {
        return $this->hasMany(Penggajian::class, 'id_karyawan', 'id_karyawan');
    }

    // 1 karyawan memiliki paling banyak satu akun login
    public function user(): HasOne
    {
        return $this->hasOne(User::class, 'id_karyawan', 'id_karyawan');
    }
}
