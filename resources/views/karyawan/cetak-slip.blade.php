<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Slip Gaji - {{ $karyawan->nama }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @media print {
            .no-print { display: none; }
        }
    </style>
</head>
<body onload="window.print()" class="p-5">
    <div class="container border p-4" style="max-width: 600px;">
        <h3 class="text-center fw-bold">SLIP GAJI KARYAWAN</h3>
        <hr>
        <p><strong>Nama:</strong> {{ $karyawan->nama }}</p>
        <p><strong>Jabatan:</strong> {{ $karyawan->jabatan->nama_jabatan ?? '-' }}</p>
        
        <table class="table table-bordered mt-3">
            <tr>
                <th>Gaji Pokok</th>
                <td class="text-end">Rp {{ number_format($karyawan->gaji_pokok, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <th>Total Tunjangan</th>
                <td class="text-end text-success">+ Rp {{ number_format($karyawan->total_tunjangan, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <th>Total Potongan</th>
                <td class="text-end text-danger">- Rp {{ number_format($karyawan->total_potongan, 0, ',', '.') }}</td>
            </tr>
            <tr class="table-secondary">
                <th>GAJI BERSIH (TAKE HOME PAY)</th>
                <th class="text-end text-primary">Rp {{ number_format($karyawan->gaji_bersih, 0, ',', '.') }}</th>
            </tr>
        </table>
        
        <div class="text-end mt-5">
            <p>Tanggal Cetak: {{ date('d-m-Y') }}</p>
            <br><br>
            <p>( Bagian Keuangan )</p>
        </div>

        <button onclick="window.print()" class="btn btn-primary no-print w-100 mt-3">Cetak Dokumen</button>
    </div>
</body>
</html>