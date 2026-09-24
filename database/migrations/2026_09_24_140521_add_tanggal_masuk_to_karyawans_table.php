<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('karyawans', function (Blueprint $table) {
            // Menambahkan tanggal masuk karyawan (default hari ini jika tidak diisi)
            $table->date('tanggal_masuk')->nullable()->after('gaji_pokok');
        });
    }

    public function down(): void
    {
        Schema::table('karyawans', function (Blueprint $table) {
            $table->dropColumn('tanggal_masuk');
        });
    }
};