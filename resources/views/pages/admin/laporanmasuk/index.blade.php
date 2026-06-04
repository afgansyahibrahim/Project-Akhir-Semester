@extends('layouts.layoutadmin')
@section('content')
<section class="content">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Data Laporan Masuk</h3>
                </div>
                <!-- /.card-header -->
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3 float-right">
                            <label for="selectFilterStatus">Filter Berdasarkan status</label>
                            <select name="selectFilterStatus" id="selectFilterStatus" class="form form-control">
                                <option value="">-- Filter Status --</option>
                                <option value="New">New</option>
                                <option value="Process">Process</option>
                                <option value="Selesai">Selesai</option>
                            </select>
                        </div>
                        <div class="col-md-3 float-right">
                            <label for="selectFilterKategori">Filter Berdasarkan Kategori</label>
                            <select name="selectFilterKategori" id="selectFilterKategori" class="form form-control">
                                <option value="">-- Filter Kategori --</option>
                                <option value="Pencemaran">Pencemaran</option>
                                <option value="Kekerasan">Kekerasan</option>
                            </select>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-md-12 col-xs-12">
                            <table id="example5" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Tanggal Pengaduan</th>
                                        <th>Judul Pengaduan</th>
                                        <th>Nama Pengaduan</th>
                                        <th>Kategori</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- Data akan diisi otomatis oleh DataTables AJAX -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <!-- /.card-body -->
            </div>
            <!-- /.card -->
        </div>
        <!-- /.col -->
    </div>
    <!-- /.row -->
</section>
@endsection

@section('js')
<script type="text/javascript">
    const table = $('#example5').DataTable({ // <-- Sudah ditambahkan tanda #
        "pageLength"    : 10,
        "lengthMenu"    : [
            [10, 25, 50, 100], 
            [10, 25, 50, 100]
        ],
        "bLengthChange" : true,
        "bFilter"       : true,
        "bInfo"         : true,
        "processing"    : true,
        "bServerSide"   : true,
        ajax: {
            url: "{{ url('/dataTableLaporan') }}",
            type: "POST",
            data: function (d) {
                // <-- WAJIB: Kirim CSRF Token agar request POST tidak ditolak Laravel
                d._token = "{{ csrf_token() }}";
            }
        },
        columnDefs: [
            {
                targets: "_all",
                visible: true
            },
            {
                "targets": 0,
                "class": "text-nowrap",
                "render": function(data, type, row, meta){
                    return row.id;
                }
            },
            {
                "targets": 1,
                "class": "text-nowrap",
                "render": function(data, type, row, meta){
                    return row.tglpengaduan; 
                }
            },
            {
                "targets": 2,
                "class": "text-nowrap",
                "render": function(data, type, row, meta){
                    return row.judul; 
                }
            },
            {
                "targets": 3,
                "class": "text-nowrap",
                "render": function(data, type, row, meta){
                    return row.name; 
                }
            },
            {
                "targets": 4,
                "class": "text-nowrap",
                "render": function(data, type, row, meta){
                    return row.nama_kategori; 
                }
            },
            {
                "targets": 5,
                "class": "text-nowrap",
                "render": function(data, type, row, meta){
                    return row.status; 
                }
            },
            {
                "targets": 6,
                "class": "text-nowrap",
                "render": function(data, type, row, meta){
                    // <-- WAJIB: Menggunakan backtick (`) agar ${row.id} bisa terbaca
                    return `<a href="/laporanmasuk/detail/${row.id}" class="btn btn-primary btn-xs"><li class="fa fa-list"></li></a>`;
                }
            }
        ]
    });
</script>
@endsection