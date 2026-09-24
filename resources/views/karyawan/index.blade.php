@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Data Karyawan & Penggajian</h2>
    <a href="{{ route('karyawan.create') }}" class="btn btn-primary">+ Tambah Karyawan</a>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card shadow-sm">
    <div class="card-body">
        <table class="table table-striped table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Nama Karyawan</th>
                    <th>Jabatan</th>
                    <th>Gaji Pokok</th>
                    <th>Tunjangan</th>
                    <th>Potongan</th>
                    <th>Gaji Bersih</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($karyawans as $index => $k)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td><strong>{{ $k->nama }}</strong></td>
                    <td>{{ $k->jabatan->nama_jabatan ?? '-' }}</td>
                    <td>Rp {{ number_format($k->gaji_pokok, 0, ',', '.') }}</td>
                    <td class="text-success">+ Rp {{ number_format($k->total_tunjangan, 0, ',', '.') }}</td>
                    <td class="text-danger">- Rp {{ number_format($k->total_potongan, 0, ',', '.') }}</td>
                    <td><strong class="text-primary">Rp {{ number_format($k->gaji_bersih, 0, ',', '.') }}</strong></td>
                    <td>
                        <a href="{{ route('karyawan.cetak-slip', $k->id) }}" class="btn btn-sm btn-info text-white" target="_blank">Cetak Slip</a>
                        <a href="{{ route('karyawan.edit', $k->id) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('karyawan.destroy', $k->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data karyawan ini?');">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center py-3">Belum ada data karyawan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection