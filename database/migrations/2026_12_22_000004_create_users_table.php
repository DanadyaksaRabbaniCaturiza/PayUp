<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabel akun login (admin dan karyawan)
     * Relasi: karyawan 1 : 0..1 users
     * Harus dijalankan SETELAH tabel karyawan.
     */
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->increments('id_user');                    // PK
            $table->unsignedInteger('id_karyawan')->nullable()->unique(); // FK, kosong untuk admin
            $table->string('username', 50)->unique();
            $table->string('password', 255);                  // simpan hasil Hash::make()
            $table->enum('role', ['admin', 'karyawan']);
            $table->timestamps();

            $table->foreign('id_karyawan')
                  ->references('id_karyawan')->on('karyawan')
                  ->onDelete('cascade')    // karyawan dihapus -> akunnya ikut terhapus
                  ->onUpdate('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
