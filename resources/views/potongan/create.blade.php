@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card shadow-sm">
            <div class="card-header bg-danger text-white">Tambah / Setting Potongan</div>
            <div class="card-body">
                <form action="{{ route('potongan.store') }}" method="POST">
                    @csrf
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Target Penerima Potongan</label>
                        <select name="alokasi" id="alokasi" class="form-select" onchange="toggleTargetFields()">
                            <option value="karyawan">Per Karyawan Spesifik</option>
                            <option value="semua">Semua Karyawan (BPJS / Asuransi Massal)</option>
                        </select>
                    </div>

                    <div class="mb-3" id="field_karyawan">
                        <label class="form-label">Pilih Karyawan</label>
                        <select name="karyawan_id" class="form-select">
                            <option value="">-- Pilih Karyawan --</option>
                            @foreach($karyawans as $k)
                                <option value="{{ $k->id }}">{{ $k->nama }} ({{ $k->jabatan->nama_jabatan ?? '-' }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Jenis Potongan</label>
                        <select name="jenis_potongan" class="form-select">
                            <option value="BPJS Kesehatan">BPJS Kesehatan</option>
                            <option value="Asuransi Jiwa & Kecelakaan Kerja">Asuransi Jiwa & Kecelakaan Kerja</option>
                            <option value="Denda Keterlambatan">Denda Keterlambatan</option>
                            <option value="Kasbon / Pinjaman">Kasbon / Pinjaman</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nominal Potongan (Rp)</label>
                        <input type="number" name="nominal" class="form-control" placeholder="Contoh: 150000">
                    </div>

                    <button type="submit" class="btn btn-danger">Simpan Potongan</button>
                    <a href="{{ route('potongan.index') }}" class="btn btn-secondary">Batal</a>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function toggleTargetFields() {
    const alokasi = document.getElementById('alokasi').value;
    document.getElementById('field_karyawan').classList.toggle('d-none', alokasi !== 'karyawan');
}
</script>
@endsection