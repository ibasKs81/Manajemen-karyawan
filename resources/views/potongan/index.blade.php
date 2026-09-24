@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Data Potongan</h2>
    <a href="{{ route('potongan.create') }}" class="btn btn-danger">+ Setting Potongan</a>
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
                    <th>Jenis Potongan</th>
                    <th>Nominal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($potongans as $index => $p)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td><strong>{{ $p->karyawan->nama ?? '-' }}</strong></td>
                    <td>{{ $p->karyawan->jabatan->nama_jabatan ?? '-' }}</td>
                    <td><span class="badge bg-warning text-dark">{{ $p->jenis_potongan }}</span></td>
                    <td class="text-danger fw-bold">- Rp {{ number_format($p->nominal, 0, ',', '.') }}</td>
                    <td>
                        <form action="{{ route('potongan.destroy', $p->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus potongan ini?');">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-3">Belum ada data potongan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection