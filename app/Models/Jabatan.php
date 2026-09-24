<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jabatan extends Model
{
    protected $fillable = ['nama_jabatan', 'gaji_pokok_default'];

    // Relasi 1 Jabatan memiliki banyak Karyawan
    public function karyawans()
    {
        return $this->hasMany(Karyawan::class);
    }
}