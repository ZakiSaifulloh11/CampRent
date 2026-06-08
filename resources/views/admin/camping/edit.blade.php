@extends('layouts.admin.app')

@section('content')
<div class="block-header">
    <h2>EDIT ALAT CAMPING</h2>
</div>

<div class="row clearfix">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="card">
            <div class="header">
                <h2>FORM EDIT ALAT CAMPING</h2>
                <ul class="header-dropdown m-r--5">
                    <li>
                        <a href="{{ route('admin.camping.index') }}" class="btn btn-default btn-xs waves-effect">
                            <i class="material-icons">arrow_back</i> Kembali
                        </a>
                    </li>
                </ul>
            </div>
            <div class="body">
                <form action="{{ route('admin.camping.update', $camping->id) }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label>Nama Alat</label>
                        <div class="input-group">
                            <span class="input-group-addon">
                                <i class="material-icons">camping</i>
                            </span>
                            <input type="text" name="nama_alat" class="form-control" value="{{ old('nama_alat', $camping->nama_alat) }}" required autofocus>
                        </div>
                        @error('nama_alat')
                            <div class="alert alert-danger" style="margin-top: 10px;">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Harga per Hari</label>
                        <div class="input-group">
                            <span class="input-group-addon">
                                <i class="material-icons">attach_money</i>
                            </span>
                            <input type="number" name="harga_per_hari" class="form-control" value="{{ old('harga_per_hari', $camping->harga_per_hari) }}" required min="0">
                        </div>
                        @error('harga_per_hari')
                            <div class="alert alert-danger" style="margin-top: 10px;">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Stok</label>
                        <div class="input-group">
                            <span class="input-group-addon">
                                <i class="material-icons">inventory</i>
                            </span>
                            <input type="number" name="stok" class="form-control" value="{{ old('stok', $camping->stok) }}" required min="0">
                        </div>
                        @error('stok')
                            <div class="alert alert-danger" style="margin-top: 10px;">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Deskripsi</label>
                        <div class="input-group">
                            <span class="input-group-addon">
                                <i class="material-icons">description</i>
                            </span>
                            <textarea name="deskripsi" class="form-control" rows="4">{{ old('deskripsi', $camping->deskripsi) }}</textarea>
                        </div>
                        @error('deskripsi')
                            <div class="alert alert-danger" style="margin-top: 10px;">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg waves-effect">
                        <i class="material-icons">update</i> Update
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
