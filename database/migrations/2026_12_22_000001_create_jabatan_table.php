<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabel master: jabatan
     */
    public function up(): void
    {
        Schema::create('jabatan', function (Blueprint $table) {
            $table->increments('id_jabatan');                 // PK, INT auto increment
            $table->string('nama_jabatan', 50)->unique();
            $table->decimal('gaji_pokok', 12, 2);
            $table->decimal('tunjangan_jabatan', 12, 2);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jabatan');
    }
};
