<?php

namespace App\Http\Controllers;

use App\Models\Tunjangan;
use App\Models\Karyawan;
use App\Models\Jabatan;
use Illuminate\Http\Request;

class TunjanganController extends Controller
{
    public function index()
    {
        $tunjangans = Tunjangan::with('karyawan.jabatan')->latest()->get();
        return view('tunjangan.index', compact('tunjangans'));
    }

    public function create()
    {
        $karyawans = Karyawan::all();
        $jabatans = Jabatan::all();
        return view('tunjangan.create', compact('karyawans', 'jabatans'));
    }

    public function store(Request $request)
    {
        // Cek apakah jenis tunjangan adalah THR
        $isThr = $request->jenis_tunjangan === 'Tunjangan Hari Raya (THR)';

        $request->validate([
            'alokasi' => 'required|in:karyawan,jabatan,semua',
            'jenis_tunjangan' => 'required|string|max:255',
            'nominal' => $isThr ? 'nullable' : 'required|numeric|min:0',
            'karyawan_id' => 'required_if:alokasi,karyawan',
            'jabatan_id' => 'required_if:alokasi,jabatan',
        ]);

        // Tentukan daftar karyawan penerima
        $karyawans = collect();
        if ($request->alokasi === 'karyawan') {
            $karyawans = Karyawan::where('id', $request->karyawan_id)->get();
        } elseif ($request->alokasi === 'jabatan') {
            $karyawans = Karyawan::where('jabatan_id', $request->jabatan_id)->get();
        } elseif ($request->alokasi === 'semua') {
            $karyawans = Karyawan::all();
        }

        // Simpan data tunjangan
        foreach ($karyawans as $karyawan) {
            // Jika THR, nilai nominal langsung dihitung dari masa kerja karyawan
            $nominal = $isThr ? $karyawan->hitungNominalThr() : $request->nominal;

            if ($nominal > 0) {
                Tunjangan::create([
                    'karyawan_id' => $karyawan->id,
                    'jenis_tunjangan' => $request->jenis_tunjangan,
                    'nominal' => $nominal,
                ]);
            }
        }

        return redirect()->route('tunjangan.index')->with('success', 'Data tunjangan berhasil disimpan.');
    }

    public function destroy(Tunjangan $tunjangan)
    {
        $tunjangan->delete();
        return redirect()->route('tunjangan.index')->with('success', 'Tunjangan berhasil dihapus.');
    }
}