<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Rekap Pengaduan</title>
    <style>
        body { font-family: sans-serif; font-size: 12pt; }
        .h-report { text-align: center; font-size: 18pt; font-weight: bold; margin-bottom: 5px; }
        .h-report-detail { text-align: center; font-size: 10pt; color: #555; }
        hr { border: 1px solid black; margin-top: 15px; margin-bottom: 15px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid black; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; text-align: center; }
        .text-center { text-align: center; }
        .signature { text-align: right; margin-top: 40px; margin-right: 20px; }
    </style>
</head>
<body>
    <div class="h-report">APM Masyarakat Seluruh Indonesia</div>
    <div class="h-report-detail">
        Jl. Banyu Mengalir No. 123 Jawa Barat KP. 12345 | Telp: +1 1233456788
    </div>
    <hr>
    
    <p><b>Laporan Rekap Pengaduan Bulan :</b> {{ $bulan ?? 'Semua' }} {{ $tahun ?? '' }}</p>

    <table>
        <thead>
            <tr>
                <th width="5%">#</th>
                <th width="45%">Jenis Pengaduan</th>
                <th width="20%">Jumlah Pengaduan</th>
                <th width="30%">Keterangan</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td class="text-center">1</td>
                <td>Pelecehan</td>
                <td class="text-center">10</td>
                <td></td>
            </tr>
            <tr>
                <td class="text-center">2</td>
                <td>Pencemaran Lingkungan</td>
                <td class="text-center">5</td>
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