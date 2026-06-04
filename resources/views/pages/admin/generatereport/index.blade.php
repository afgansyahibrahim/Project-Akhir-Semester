@extends('layouts.layoutadmin')
@section('content')
<section class="content">
    <div class="row">
        <div class="col-md-6 col-sm-12">
            <div class="container">
                <div class="card">
                    <div class="card-header">
                        <div class="card-title">Laporan Periode</div>
                    </div>
                    <form action="/generatereport/periode" method="GET" target="_blank">
                        <div class="card-body">
                            <div class="form form-group">
                                <label for="selectBulan">Pilih Bulan</label>
                                <select name="selectBulan" id="selectBulan" class="form form-control">
                                    <option value="">-- Pilih Bulan --</option>
                                    <option value="Januari">Januari</option>
                                    <option value="Februari">Februari</option>
                                    <option value="Maret">Maret</option>
                                    <option value="April">April</option>
                                    <option value="Mei">Mei</option>
                                    <option value="Juni">Juni</option>
                                    <option value="Juli">Juli</option>
                                    <option value="Agustus">Agustus</option>
                                    <option value="September">September</option>
                                    <option value="Oktober">Oktober</option>
                                    <option value="November">November</option>
                                    <option value="Desember">Desember</option>
                                </select>
                            </div>
                            <div class="form form-group">
                                <label for="selectTahun">Pilih Tahun</label>
                                <select name="selectTahun" id="selectTahun" class="form form-control">
                                    <option value="">-- Pilih Tahun --</option>
                                    <option value="2023">2023</option>
                                    <option value="2024">2024</option>
                                    <option value="2025">2025</option>
                                </select>
                            </div>
                            <div class="form form-group">
                                <label for="selectStatus">Pilih Status</label>
                                <select name="selectStatus" id="selectStatus" class="form form-control">
                                    <option value="ALL">ALL</option>
                                    <option value="Process">Process</option>
                                    <option value="Selesai">Selesai</option>
                                </select>
                            </div>
                            <div class="form form-group mt-4">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <li class="fa fa-print"></li> Cetak PDF
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-sm-12">
            <div class="container">
                <div class="card">
                    <div class="card-header">
                        <div class="card-title">Laporan Rekap Periode</div>
                    </div>
                    <form action="/generatereport/rekap" method="GET" target="_blank">
                        <div class="card-body">
                            <div class="form form-group">
                                <label for="selectBulan">Pilih Bulan</label>
                                <select name="selectBulan" id="selectBulan" class="form form-control">
                                    <option value="">-- Pilih Bulan --</option>
                                    <option value="Januari">Januari</option>
                                    <option value="Februari">Februari</option>
                                    <option value="Maret">Maret</option>
                                    <option value="April">April</option>
                                    <option value="Mei">Mei</option>
                                    <option value="Juni">Juni</option>
                                    <option value="Juli">Juli</option>
                                    <option value="Agustus">Agustus</option>
                                    <option value="September">September</option>
                                    <option value="Oktober">Oktober</option>
                                    <option value="November">November</option>
                                    <option value="Desember">Desember</option>
                                </select>
                            </div>
                            <div class="form form-group">
                                <label for="selectTahun">Pilih Tahun</label>
                                <select name="selectTahun" id="selectTahun" class="form form-control">
                                    <option value="">-- Pilih Tahun --</option>
                                    <option value="2023">2023</option>
                                    <option value="2024">2024</option>
                                    <option value="2025">2025</option>
                                </select>
                            </div>
                            <div class="form form-group mt-4">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <li class="fa fa-print"></li> Cetak PDF
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection