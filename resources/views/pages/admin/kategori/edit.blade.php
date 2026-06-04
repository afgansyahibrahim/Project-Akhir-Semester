@extends('layouts.layoutadmin')

@section('content')
<section class="content">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Edit Data Kategori</h3>
                    <a href="/kategori" class="btn float-right btn-warning btn-md">
                        <li class="fa fa-undo"></li> Kembali
                    </a>
                </div>
                
                <form action="/kategori/{{ $dataKategori->id }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="card-body">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="textNamaKategori">Nama Kategori</label>
                                <input type="text" name="textNamaKategori" id="textNamaKategori" class="form-control" value="{{ old('textNamaKategori', $dataKategori->nama_kategori) }}">
                                @error('textNamaKategori') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                            <div class="form-group">
                                <label for="textDeskripsi">Deskripsi</label>
                                <textarea name="textDeskripsi" id="textDeskripsi" class="form-control" rows="3">{{ old('textDeskripsi', $dataKategori->deskripsi) }}</textarea>
                                @error('textDeskripsi') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                            <div class="form-group mt-3">
                                <button type="submit" class="btn btn-success btn-md"><li class="fa fa-save"></li> Simpan Perubahan</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div> </div> </div> </section>
@endsection