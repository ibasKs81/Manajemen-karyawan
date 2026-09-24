<?php

namespace App\Http\Controllers;

use App\Models\Jabatan;
use Illuminate\Http\Request;

class JabatanController extends Controller
{
    // Menampilkan seluruh data jabatan
    public function index()
    {
        $jabatans = Jabatan::all();
        return view('jabatan.index', compact('jabatans'));
    }

    // Form Tambah Jabatan
    public function create()
    {
        return view('jabatan.create');
    }

    // Simpan Data Jabatan Baru
    public function store(Request $request)
    {
        $request->validate([
            'nama_jabatan' => 'required|string|max:255',
            'gaji_pokok_default' => 'required|numeric|min:0',
        ], [
            'nama_jabatan.required' => 'Nama jabatan wajib diisi.',
            'gaji_pokok_default.required' => 'Gaji pokok default wajib diisi.',
            'gaji_pokok_default.min' => 'Gaji pokok default tidak boleh negatif.',
        ]);

        Jabatan::create($request->all());

        return redirect()->route('jabatan.index')->with('success', 'Data jabatan berhasil ditambahkan.');
    }

    // Form Edit Jabatan
    public function edit(Jabatan $jabatan)
    {
        return view('jabatan.edit', compact('jabatan'));
    }

    // Update Data Jabatan
    public function update(Request $request, Jabatan $jabatan)
    {
        $request->validate([
            'nama_jabatan' => 'required|string|max:255',
            'gaji_pokok_default' => 'required|numeric|min:0',
        ], [
            'nama_jabatan.required' => 'Nama jabatan wajib diisi.',
            'gaji_pokok_default.required' => 'Gaji pokok default wajib diisi.',
            'gaji_pokok_default.min' => 'Gaji pokok default tidak boleh negatif.',
        ]);

        $jabatan->update($request->all());

        return redirect()->route('jabatan.index')->with('success', 'Data jabatan berhasil diperbarui.');
    }

    // Hapus Data Jabatan
    public function destroy(Jabatan $jabatan)
    {
        $jabatan->delete();
        return redirect()->route('jabatan.index')->with('success', 'Data jabatan berhasil dihapus.');
    }
}