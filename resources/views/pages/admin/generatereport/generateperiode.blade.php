@extends('layouts.layoutadmin')
@section('content')
<section class="content">
    <div class="container mt-3">
        <div class="card">
            <div class="card-header">
                <!-- Tombol Cetak diarahkan ke route PDF periode -->
                <a href="/generatereport/periode/cetak?bulan={{ $bulan }}&tahun={{ $tahun }}" target="_blank" class="btn btn-secondary btn-md">
                    <li class="fa fa-print"></li> Cetak Laporan PDF
                </a>
                <a href="/generatereport" class="btn btn-warning btn-md float-sm-right">
                    <li class="fa fa-undo"></li> Kembali
                </a>
            </div>
            <div class="card-body report">
                <div class="row">
                    <div class="col-md-12 col-lg-12">
                        <div class="h-report text-center" style="font-size: 18pt; font-weight: bold;"> APM Masyarakat Seluruh Indonesia </div>
                        <div class="h-report-detail text-center">
                            <li class="fa fa-bars"></li> Jl. Banyu Mengalir No. 123 Jawa Barat KP. 12345 
                            <li class="fa fa-phone"></li> +1 1233456788
                        </div>
                        <hr>
                    </div>
                    <div class="col-md-12 col-lg-12 mb-3">
                        Laporan Pengaduan Bulan : <b>{{ $bulan ?? 'Semua' }} {{ $tahun ?? '' }}</b>
                    </div>
                </div>
                
                <div class="table-responsive mt-3">
                    <table class="table table-bordered table-hover">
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
                            <tr>
                                <td>2</td>
                                <td>15 Januari 2024</td>
                                <td>Pencemaran Lingkungan</td>
                                <td>Indra</td>
                                <td>Selesai</td>
                                <td></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection