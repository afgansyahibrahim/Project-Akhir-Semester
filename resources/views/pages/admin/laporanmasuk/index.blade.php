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
                                <option value="Proses">Process</option>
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
    const table = $('#example5').DataTable({ 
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
                d._token = "{{ csrf_token() }}";
                // TAMBAHAN: Kirim data filter ke controller
                d.status = $('#selectFilterStatus').val();
                d.kategori = $('#selectFilterKategori').val();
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
                    return `<a href="/laporanmasuk/detail/${row.id}" class="btn btn-primary btn-xs"><li class="fa fa-list"></li></a>`;
                }
            }
        ]
    });

    // TAMBAHAN: Trigger reload tabel saat dropdown filter diubah
    $('#selectFilterStatus, #selectFilterKategori').change(function() {
        table.ajax.reload();
    });
</script>
@endsection