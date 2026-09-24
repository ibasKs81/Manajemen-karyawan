<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('karyawans', function (Blueprint $table) {
            $table->id(); // id
            $table->string('nama'); // nama
            $table->foreignId('jabatan_id')->constrained('jabatans')->onDelete('cascade'); // jabatan_id
            $table->decimal('gaji_pokok', 12, 2); // gaji_pokok
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('karyawans');
    }
};