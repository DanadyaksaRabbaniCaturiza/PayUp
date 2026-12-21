<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabel master: karyawan
     * Relasi: jabatan 1 : N karyawan
     */
    public function up(): void
    {
        Schema::create('karyawan', function (Blueprint $table) {
            $table->increments('id_karyawan');                // PK
            $table->unsignedInteger('id_jabatan');            // FK -> jabatan
            $table->string('nomor_induk', 20)->unique();
            $table->string('nama_karyawan', 100);
            $table->string('alamat', 255)->nullable();
            $table->string('no_telepon', 15)->nullable();
            $table->date('tanggal_masuk');
            $table->enum('status', ['aktif', 'nonaktif'])->default('aktif');
            $table->timestamps();

            $table->foreign('id_jabatan')
                  ->references('id_jabatan')->on('jabatan')
                  ->onDelete('restrict')   // jabatan yang masih dipakai tidak bisa dihapus
                  ->onUpdate('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('karyawan');
    }
};
