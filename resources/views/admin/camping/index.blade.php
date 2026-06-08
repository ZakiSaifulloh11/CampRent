@extends('layouts.admin.app')

@section('content')
<div class="block-header">
    <h2>MANAJEMEN ALAT CAMPING</h2>
</div>

<div class="row clearfix">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="card">
            <div class="header">
                <h2>DAFTAR ALAT CAMPING</h2>
                <ul class="header-dropdown m-r--5">
                    <li>
                        <a href="{{ route('admin.camping.create') }}" class="btn btn-primary btn-xs waves-effect">
                            <i class="material-icons">add</i> Tambah Alat
                        </a>
                    </li>
                </ul>
            </div>
            <div class="body table-responsive">
                <table class="table table-bordered table-striped table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nama Alat</th>
                            <th>Harga per Hari</th>
                            <th>Stok</th>
                            <th>Deskripsi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($campings as $camping)
                        <tr>
                            <td>{{ $camping->id }}</td>
                            <td>{{ $camping->nama_alat }}</td>
                            <td>Rp {{ number_format($camping->harga_per_hari, 0, ',', '.') }}</td>
                            <td>{{ $camping->stok }} unit</td>
                            <td>{{ $camping->deskripsi ?? '-' }}</td>
                            <td>
                                <a href="{{ route('admin.camping.edit', $camping->id) }}" class="btn btn-xs btn-info waves-effect">
                                    <i class="material-icons">edit</i> Edit
                                </a>
                                <form action="{{ route('admin.camping.delete', $camping->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-xs btn-danger waves-effect" onclick="return confirm('Apakah Anda yakin ingin menghapus alat camping ini?')">
                                        <i class="material-icons">delete</i> Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center">Tidak ada data alat camping.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
