<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Karyawan extends Model
{
    protected $fillable = ['nama', 'jabatan_id', 'gaji_pokok', 'tanggal_masuk'];

    public function jabatan()
    {
        return $this->belongsTo(Jabatan::class);
    }

    public function tunjangans()
    {
        return $this->hasMany(Tunjangan::class);
    }

    public function potongans()
    {
        return $this->hasMany(Potongan::class);
    }

    // Accessor Masa Kerja dalam Bulan
    public function getMasaKerjaBulanAttribute()
    {
        $tglMasuk = $this->tanggal_masuk ? Carbon::parse($this->tanggal_masuk) : $this->created_at;
        return (int) $tglMasuk->diffInMonths(now());
    }

    // Logika Otomatis Perhitungan THR Sesuai UU
    public function hitungNominalThr()
    {
        $bulanKerja = $this->masa_kerja_bulan;
        $gajiPokok = $this->gaji_pokok;

        if ($bulanKerja >= 12) {
            // Masa kerja >= 12 bulan -> 1 Bulan Gaji Pokok
            return $gajiPokok;
        } elseif ($bulanKerja >= 1) {
            // Masa kerja 1 - 11 bulan -> Proporsional (Bulan / 12 * Gaji Pokok)
            return round(($bulanKerja / 12) * $gajiPokok);
        }

        // Masa kerja < 1 bulan -> Tidak mendapat THR
        return 0;
    }

    public function getTotalTunjanganAttribute()
    {
        return $this->tunjangans->sum('nominal');
    }

    public function getTotalPotonganAttribute()
    {
        return $this->potongans->sum('nominal');
    }

    public function getGajiBersihAttribute()
    {
        return $this->gaji_pokok + $this->total_tunjangan - $this->total_potongan;
    }
}