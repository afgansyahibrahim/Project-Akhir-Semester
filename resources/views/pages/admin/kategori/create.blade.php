@extends('layouts.layoutadmin')
@section('content')
<section class="content">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Tambah Data Kategori</h3>
                    <a href="/kategori" class="btn float-right btn-warning btn-md">
                        <li class="fa fa-undo"></li> Kembali
                    </a>
                </div>
                <form action="/kategori" method="POST">
                    @csrf
                    <div class="card-body">
                        <div class="col-md-6">
                            <div class="form form-group">
                                <label for="textNamaKategori">Nama Kategori</label>
                                <input type="text" name="textNamaKategori" id="textNamaKategori" class="form form-control" value="{{ old('textNamaKategori') }}">
                                @error('textNamaKategori') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                            <div class="form form-group">
                                <label for="textDeskripsi">Deskripsi</label>
                                <textarea name="textDeskripsi" id="textDeskripsi" class="form form-control" rows="3">{{ old('textDeskripsi') }}</textarea>
                                @error('textDeskripsi') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                            <div class="form form-group mt-3">
                                <button type="submit" class="btn btn-success btn-md"><li class="fa fa-save"></li> Simpan</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection