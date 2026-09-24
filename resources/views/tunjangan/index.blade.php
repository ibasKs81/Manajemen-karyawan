@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Data Tunjangan</h2>
    <a href="{{ route('tunjangan.create') }}" class="btn btn-primary">+ Setting Tunjangan</a>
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
                    <th>Jenis Tunjangan</th>
                    <th>Nominal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($tunjangans as $index => $t)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td><strong>{{ $t->karyawan->nama ?? '-' }}</strong></td>
                    <td>{{ $t->karyawan->jabatan->nama_jabatan ?? '-' }}</td>
                    <td><span class="badge bg-info text-dark">{{ $t->jenis_tunjangan }}</span></td>
                    <td class="text-success fw-bold">Rp {{ number_format($t->nominal, 0, ',', '.') }}</td>
                    <td>
                        <form action="{{ route('tunjangan.destroy', $t->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus tunjangan ini?');">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-3">Belum ada data tunjangan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection