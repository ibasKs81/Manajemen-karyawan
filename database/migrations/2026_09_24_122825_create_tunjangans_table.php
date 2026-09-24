<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up(): void
    {
        Schema::create('tunjangans', function (Blueprint $table) {
            $table->id(); // id
            $table->foreignId('karyawan_id')->constrained('karyawans')->onDelete('cascade'); // karyawan_id
            $table->string('jenis_tunjangan'); // jenis_tunjangan
            $table->decimal('nominal', 12, 2); // nominal
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tunjangans');
    }
};
