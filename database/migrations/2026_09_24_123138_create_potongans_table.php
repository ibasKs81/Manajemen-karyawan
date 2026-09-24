<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('potongans', function (Blueprint $table) {
            $table->id(); // id
            $table->foreignId('karyawan_id')->constrained('karyawans')->onDelete('cascade'); // karyawan_id
            $table->string('jenis_potongan'); // jenis_potongan
            $table->decimal('nominal', 12, 2); // nominal
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('potongans');
    }
};