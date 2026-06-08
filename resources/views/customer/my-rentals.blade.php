@extends('layouts.user.app')

@section('content')
<div class="block-header">
    <h2>BARANG YANG SEDANG DISEWA</h2>
</div>

<div class="row clearfix">
    @forelse($rentals as $rental)
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="card">
            <div class="header">
                <h2>Booking #{{ $rental->id }}</h2>
                <ul class="header-dropdown m-r--5">
                    <li>
                        @if($rental->status == 'pending')
                            <span class="label label-warning">Pending</span>
                        @elseif($rental->status == 'disewa')
                            <span class="label label-info">Sedang Disewa</span>
                        @endif
                    </li>
                </ul>
            </div>
            <div class="body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Tanggal Mulai Sewa</label>
                            <div class="input-group">
                                <span class="input-group-addon">
                                    <i class="material-icons">event</i>
                                </span>
                                <input type="text" class="form-control" value="{{ $rental->tgl_mulai }}" readonly>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Tanggal Selesai Sewa</label>
                            <div class="input-group">
                                <span class="input-group-addon">
                                    <i class="material-icons">event</i>
                                </span>
                                <input type="text" class="form-control" value="{{ $rental->tgl_selesai }}" readonly>
                            </div>
                        </div>
                    </div>
                </div>
                
                @if($rental->status == 'disewa')
                <div class="alert alert-info">
                    <strong>Info:</strong> Barang harus dikembalikan sebelum tanggal <strong>{{ $rental->tgl_selesai }}</strong>
                </div>
                @endif
                
                <h4>Item yang Disewa:</h4>
                <table class="table table-bordered table-striped table-hover">
                    <thead>
                        <tr>
                            <th>Nama Alat</th>
                            <th>Jumlah</th>
                            <th>Harga per Hari</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($rental->details as $detail)
                        <tr>
                            <td>{{ $detail->camping->nama_alat }}</td>
                            <td>{{ $detail->jumlah_sewa }}</td>
                            <td>Rp {{ number_format($detail->camping->harga_per_hari, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                        </tr>
                        @endforeach
                        <tr>
                            <td colspan="3" class="text-right"><strong>Total Harga:</strong></td>
                            <td><strong>Rp {{ number_format($rental->total_harga, 0, ',', '.') }}</strong></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @empty
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="card">
            <div class="body">
                <div class="alert alert-info">
                    <strong>Info!</strong> Anda tidak memiliki barang yang sedang disewa.
                </div>
                <a href="{{ route('catalog') }}" class="btn btn-primary btn-lg waves-effect">
                    <i class="material-icons">shopping_cart</i> Lihat Katalog
                </a>
            </div>
        </div>
    </div>
    @endforelse
</div>
@endsection
