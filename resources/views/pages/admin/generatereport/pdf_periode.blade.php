<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Periode</title>
    <style>
        body { font-family: sans-serif; font-size: 12pt; }
        .h-report { text-align: center; font-size: 18pt; font-weight: bold; margin-bottom: 5px; }
        .h-report-detail { text-align: center; font-size: 10pt; color: #555; }
        hr { border: 1px solid black; margin-top: 15px; margin-bottom: 15px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid black; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .signature { text-align: right; margin-top: 40px; margin-right: 20px; }
    </style>
</head>
<body>
    <div class="h-report">APM Masyarakat Seluruh Indonesia</div>
    <div class="h-report-detail">
        Jl. Banyu Mengalir No. 123 Jawa Barat KP. 12345 | Telp: +1 1233456788
    </div>
    <hr>
    
    <p><b>Laporan Pengaduan Bulan :</b> {{ $bulan ?? 'Semua' }} {{ $tahun ?? '' }}</p>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Tanggal Pengaduan</th>
                <th>Kategori Pengaduan</th>
                <th>Nama Masyarakat</th>
                <th>Status</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>1</td>
                <td>12 Januari 2024</td>
                <td>Pelecehan</td>
                <td>Teguh</td>
                <td>Process</td>
                <td></td>
            </tr>
        </tbody>
    </table>

    <div class="signature">
        <p>Ciamis, {{ \Carbon\Carbon::now()->format('d F Y') }} <br> Petugas</p>
        <br><br><br>
        <p><b>Nama Petugas</b></p>
    </div>
</body>
</html>