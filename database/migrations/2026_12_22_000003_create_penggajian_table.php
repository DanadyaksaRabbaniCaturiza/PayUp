<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabel transaksi: penggajian
     * Relasi: karyawan 1 : N penggajian
     */
    public function up(): void
    {
        Schema::create('penggajian', function (Blueprint $table) {
            $table->increments('id_penggajian');              // PK
            $table->unsignedInteger('id_karyawan');           // FK -> karyawan
            $table->unsignedTinyInteger('periode_bulan');     // 1 - 12
            $table->unsignedSmallInteger('periode_tahun');    // contoh: 2026

            // Input admin
            $table->unsignedInteger('jam_lembur')->default(0);
            $table->unsignedInteger('hari_absen')->default(0);

            // Hasil hitung (salinan nilai saat transaksi, agar slip lama tidak berubah)
            $table->decimal('gaji_pokok', 12, 2);
            $table->decimal('tunjangan_jabatan', 12, 2);
            $table->decimal('tunjangan_masa_kerja', 12, 2);
            $table->decimal('upah_lembur', 12, 2);
            $table->decimal('potongan_absen', 12, 2);
            $table->decimal('gaji_bersih', 12, 2);
            $table->date('tanggal_proses');
            $table->enum('status', ['pending', 'dibayar'])->default('pending');
            $table->timestamps();

            // Satu karyawan hanya boleh digaji satu kali per periode
            $table->unique(
                ['id_karyawan', 'periode_bulan', 'periode_tahun'],
                'uq_penggajian_karyawan_periode'
            );

            $table->foreign('id_karyawan')
                ->references('id_karyawan')->on('karyawan')
                ->onDelete('restrict')   // riwayat gaji tetap terjaga
                ->onUpdate('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penggajian');
    }
};
