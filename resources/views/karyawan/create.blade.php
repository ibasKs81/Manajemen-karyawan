@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white fw-bold">Tambah Data Karyawan</div>
            <div class="card-body">
                <form action="{{ route('karyawan.store') }}" method="POST">
                    @csrf
                    
                    <div class="mb-3">
                        <label class="form-label">Nama Karyawan</label>
                        <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror" value="{{ old('nama') }}" placeholder="Masukkan nama lengkap">
                        @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Jabatan</label>
                        <select name="jabatan_id" id="jabatan_id" class="form-select @error('jabatan_id') is-invalid @enderror" onchange="autoFillGajiDefault()">
                            <option value="" data-gaji="0">-- Pilih Jabatan --</option>
                            @foreach($jabatans as $j)
                                <option value="{{ $j->id }}" data-gaji="{{ $j->gaji_pokok_default }}" {{ old('jabatan_id') == $j->id ? 'selected' : '' }}>
                                    {{ $j->nama_jabatan }} (Min Default: Rp {{ number_format($j->gaji_pokok_default, 0, ',', '.') }})
                                </option>
                            @endforeach
                        </select>
                        @error('jabatan_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Gaji Pokok (Rp)</label>
                        <input type="number" name="gaji_pokok" id="gaji_pokok" class="form-control @error('gaji_pokok') is-invalid @enderror" value="{{ old('gaji_pokok') }}" placeholder="Otomatis terisi default jabatan, dapat dinaikkan">
                        <div class="form-text text-muted"><small>*Nominal otomatis menyesuaikan default jabatan, namun dapat diedit/ditambah jika performa bagus.</small></div>
                        @error('gaji_pokok') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Tanggal Masuk Karyawan</label>
                        <input type="date" name="tanggal_masuk" class="form-control" value="{{ old('tanggal_masuk', date('Y-m-d')) }}">
                    </div>

                    <button type="submit" class="btn btn-success">Simpan Data</button>
                    <a href="{{ route('karyawan.index') }}" class="btn btn-secondary">Batal</a>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function autoFillGajiDefault() {
    const selectJabatan = document.getElementById('jabatan_id');
    const selectedOption = selectJabatan.options[selectJabatan.selectedIndex];
    const gajiDefault = selectedOption.getAttribute('data-gaji') || 0;
    const gajiInput = document.getElementById('gaji_pokok');

    if (gajiDefault > 0) {
        // Otomatis isi nilai input dengan gaji default jabatan
        gajiInput.value = gajiDefault;
        // Kunci batas minimum input HTML
        gajiInput.min = gajiDefault;
    }
}
</script>
@endsection