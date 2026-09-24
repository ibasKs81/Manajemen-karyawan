<?php

namespace App\Http\Controllers;

use App\Models\Karyawan;
use App\Models\Jabatan;
use App\Http\Requests\StoreKaryawanRequest;
use Illuminate\Http\Request;

class KaryawanController extends Controller
{
    // Display data karyawan beserta perhitungan gaji bersih
    public function index()
    {
        $karyawans = Karyawan::with(['jabatan', 'tunjangans', 'potongans'])->get();
        return view('karyawan.index', compact('karyawans'));
    }

    // Form Tambah Karyawan
    public function create()
    {
        $jabatans = Jabatan::all();
        return view('karyawan.create', compact('jabatans'));
    }

    // Simpan Data
    public function store(StoreKaryawanRequest $request)
    {
        Karyawan::create($request->validated());
        return redirect()->route('karyawan.index')->with('success', 'Data karyawan berhasil ditambahkan.');
    }

    // Form Edit Data Karyawan
    public function edit(Karyawan $karyawan)
    {
        $jabatans = Jabatan::all();
        return view('karyawan.edit', compact('karyawan', 'jabatans'));
    }

    // Update Data
    public function update(StoreKaryawanRequest $request, Karyawan $karyawan)
    {
        $karyawan->update($request->validated());
        return redirect()->route('karyawan.index')->with('success', 'Data karyawan berhasil diperbarui.');
    }

    // Hapus Data
    public function destroy(Karyawan $karyawan)
    {
        $karyawan->delete();
        return redirect()->route('karyawan.index')->with('success', 'Data karyawan berhasil dihapus.');
    }

    // Fitur Tantangan Khusus: Cetak Slip Gaji Per Karyawan
    public function cetakSlip($id)
    {
        $karyawan = Karyawan::with(['jabatan', 'tunjangans', 'potongans'])->findOrFail($id);
        return view('karyawan.cetak-slip', compact('karyawan'));
    }
}