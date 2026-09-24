@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Data Jabatan</h2>
    <a href="{{ route('jabatan.create') }}" class="btn btn-primary">+ Tambah Jabatan</a>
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
                    <th>Nama Jabatan</th>
                    <th>Gaji Pokok Default</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($jabatans as $index => $j)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td><strong>{{ $j->nama_jabatan }}</strong></td>
                    <td>Rp {{ number_format($j->gaji_pokok_default, 0, ',', '.') }}</td>
                    <td>
                        <a href="{{ route('jabatan.edit', $j->id) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('jabatan.destroy', $j->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data jabatan ini?');">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center py-3">Belum ada data jabatan. Silakan tambah data terlebih dahulu.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection