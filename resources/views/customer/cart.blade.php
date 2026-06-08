@extends('layouts.user.app')

@section('content')
<div class="block-header">
    <h2>KERANJANG BELANJA</h2>
</div>

<div class="row clearfix">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="card">
            <div class="header">
                <h2>ITEM DI KERANJANG</h2>
            </div>
            <div class="body">
                @if($cart && $cart->details && count($cart->details) > 0)
                <table class="table table-bordered table-striped table-hover">
                    <thead>
                        <tr>
                            <th>Nama Alat</th>
                            <th>Harga per Hari</th>
                            <th>Jumlah Sewa</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($cart->details as $detail)
                        <tr>
                            <td>{{ $detail->camping->nama_alat }}</td>
                            <td>Rp {{ number_format($detail->camping->harga_per_hari, 0, ',', '.') }}</td>
                            <td>{{ $detail->jumlah_sewa }}</td>
                            <td>Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                        </tr>
                        @endforeach
                        <tr>
                            <td colspan="3" class="text-right"><strong>Total per Hari:</strong></td>
                            <td><strong>Rp {{ number_format($cart->total_harga, 0, ',', '.') }}</strong></td>
                        </tr>
                    </tbody>
                </table>
                
                <div class="row" style="margin-top: 20px;">
                    <div class="col-md-6">
                        <form action="{{ route('cart.cancel') }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan keranjang?');">
                            @csrf
                            <button type="submit" class="btn btn-danger btn-lg waves-effect" style="width: 100%;">
                                <i class="material-icons">cancel</i> Batalkan Keranjang
                            </button>
                        </form>
                    </div>
                    <div class="col-md-6">
                        <a href="{{ route('catalog') }}" class="btn btn-default btn-lg waves-effect" style="width: 100%;">
                            <i class="material-icons">arrow_back</i> Kembali ke Katalog
                        </a>
                    </div>
                </div>
                
                <form action="{{ route('cart.checkout') }}" method="POST" style="margin-top: 20px;">
                    @csrf
                    <div class="row">
                        <div class="col-md-6">
                                <div class="form-group">
                                    <label>Tanggal Mulai Sewa</label>
                                    <div class="input-group">
                                        <span class="input-group-addon">
                                            <i class="material-icons">event</i>
                                        </span>
                                        <input type="date" name="tgl_mulai" class="form-control" required>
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
                                    <input type="date" name="tgl_selesai" class="form-control" required>
                                </div>
                            </div>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-success btn-lg waves-effect" style="width: 100%;">
                        <i class="material-icons">check_circle</i> Checkout
                    </button>
                </form>
                @else
                <div class="alert alert-warning">
                    <strong>Peringatan!</strong> Keranjang belanja Anda kosong.
                </div>
                <a href="{{ route('catalog') }}" class="btn btn-primary btn-lg waves-effect">
                    <i class="material-icons">shopping_cart</i> Lihat Katalog
                </a>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
