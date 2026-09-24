<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Potongan extends Model
{
    protected $fillable = ['karyawan_id', 'jenis_potongan', 'nominal'];

    public function karyawan()
    {
        return $this->belongsTo(Karyawan::class);
    }
}