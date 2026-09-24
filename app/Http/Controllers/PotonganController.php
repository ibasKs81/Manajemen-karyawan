<?php

namespace App\Http\Controllers;

use App\Models\Potongan;
use App\Models\Karyawan;
use Illuminate\Http\Request;

class PotonganController extends Controller
{
    public function index()
    {
        $potongans = Potongan::with('karyawan.jabatan')->latest()->get();
        return view('potongan.index', compact('potongans'));
    }

    public function create()
    {
        $karyawans = Karyawan::all();
        return view('potongan.create', compact('karyawans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'alokasi' => 'required|in:karyawan,semua',
            'jenis_potongan' => 'required|string|max:255',
            'nominal' => 'required|numeric|min:0',
            'karyawan_id' => 'required_if:alokasi,karyawan',
        ], [
            'jenis_potongan.required' => 'Jenis potongan wajib diisi.',
            'nominal.required' => 'Nominal wajib diisi.',
            'nominal.min' => 'Nominal tidak boleh negatif.',
        ]);

        if ($request->alokasi === 'karyawan') {
            Potongan::create([
                'karyawan_id' => $request->karyawan_id,
                'jenis_potongan' => $request->jenis_potongan,
                'nominal' => $request->nominal,
            ]);
        } elseif ($request->alokasi === 'semua') {
            $karyawans = Karyawan::all();
            foreach ($karyawans as $karyawan) {
                Potongan::create([
                    'karyawan_id' => $karyawan->id,
                    'jenis_potongan' => $request->jenis_potongan,
                    'nominal' => $request->nominal,
                ]);
            }
        }

        return redirect()->route('potongan.index')->with('success', 'Data potongan berhasil ditambahkan.');
    }

    public function destroy(Potongan $potongan)
    {
        $potongan->delete();
        return redirect()->route('potongan.index')->with('success', 'Potongan berhasil dihapus.');
    }
}