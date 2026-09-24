@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">Tambah / Setting Tunjangan</div>
            <div class="card-body">
                <form action="{{ route('tunjangan.store') }}" method="POST">
                    @csrf
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Target Penerima Tunjangan</label>
                        <select name="alokasi" id="alokasi" class="form-select" onchange="toggleTargetFields()">
                            <option value="karyawan">Per Karyawan Spesifik</option>
                            <option value="jabatan">Per Jabatan (Misal: Tunjangan Jabatan)</option>
                            <option value="semua" selected>Semua Karyawan (Misal: THR / Periode Khusus)</option>
                        </select>
                    </div>

                    <div class="mb-3 d-none" id="field_karyawan">
                        <label class="form-label">Pilih Karyawan</label>
                        <select name="karyawan_id" class="form-select">
                            <option value="">-- Pilih Karyawan --</option>
                            @foreach($karyawans as $k)
                                <option value="{{ $k->id }}">{{ $k->nama }} (Masa Kerja: {{ $k->masa_kerja_bulan }} bln)</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3 d-none" id="field_jabatan">
                        <label class="form-label">Pilih Jabatan</label>
                        <select name="jabatan_id" class="form-select">
                            <option value="">-- Pilih Jabatan --</option>
                            @foreach($jabatans as $j)
                                <option value="{{ $j->id }}">{{ $j->nama_jabatan }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Jenis Tunjangan</label>
                        <select name="jenis_tunjangan" id="jenis_tunjangan" class="form-select" onchange="checkJenisTunjangan()">
                            <option value="Tunjangan Hari Raya (THR)">Tunjangan Hari Raya (THR)</option>
                            <option value="Tunjangan Jabatan">Tunjangan Jabatan</option>
                            <option value="Tunjangan Transportasi">Tunjangan Transportasi</option>
                            <option value="Tunjangan Makan">Tunjangan Makan</option>
                        </select>
                    </div>

                    <!-- Keterangan Otomatis THR (Muncul saat THR dipilih) -->
                    <div id="info_thr" class="alert alert-info border-info mb-3">
                        <div class="d-flex align-items-center">
                            <strong class="me-2">ℹ️ Perhitungan Otomatis:</strong>
                            <span>Nominal THR dihitung otomatis berdasarkan masa kerja karyawan sesuai Peraturan Pemerintah.</span>
                        </div>
                        <ul class="mb-0 mt-2 small">
                            <li>Masa kerja ≥ 12 bulan = 1x Gaji Pokok</li>
                            <li>Masa kerja 1–11 bulan = Proporsional ((Bulan Kerja ÷ 12) × Gaji Pokok)</li>
                        </ul>
                    </div>

                    <!-- Input Nominal (Sembunyi saat THR dipilih) -->
                    <div class="mb-3 d-none" id="field_nominal">
                        <label class="form-label fw-bold">Nominal Tunjangan (Rp)</label>
                        <input type="number" name="nominal" id="nominal_input" class="form-control" placeholder="Contoh: 1500000">
                    </div>

                    <button type="submit" class="btn btn-success">Simpan Tunjangan</button>
                    <a href="{{ route('tunjangan.index') }}" class="btn btn-secondary">Batal</a>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function toggleTargetFields() {
    const alokasi = document.getElementById('alokasi').value;
    document.getElementById('field_karyawan').classList.toggle('d-none', alokasi !== 'karyawan');
    document.getElementById('field_jabatan').classList.toggle('d-none', alokasi !== 'jabatan');
}

function checkJenisTunjangan() {
    const jenis = document.getElementById('jenis_tunjangan').value;
    const isThr = (jenis === 'Tunjangan Hari Raya (THR)');

    document.getElementById('info_thr').classList.toggle('d-none', !isThr);
    document.getElementById('field_nominal').classList.toggle('d-none', isThr);
    
    if (isThr) {
        document.getElementById('nominal_input').value = '';
    }
}

// Jalankan pemeriksaan saat halaman selesai dimuat
document.addEventListener('DOMContentLoaded', function() {
    toggleTargetFields();
    checkJenisTunjangan();
});
</script>
@endsection