<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tunjangan extends Model
{
    protected $fillable = ['karyawan_id', 'jenis_tunjangan', 'nominal'];

    public function karyawan()
    {
        return $this->belongsTo(Karyawan::class);
    }
}