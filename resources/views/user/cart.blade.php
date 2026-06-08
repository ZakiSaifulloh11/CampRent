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
                @if(session('cart') && count(session('cart')) > 0)
                <table class="table table-bordered table-striped table-hover">
                    <thead>
                        <tr>
                            <th>Nama Alat</th>
                            <th>Harga</th>
                            <th>Jumlah</th>
                            <th>Subtotal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach(session('cart') as $id => $item)
                        <tr>
                            <td>{{ $item['nama'] }}</td>
                            <td>Rp {{ number_format($item['harga'], 0, ',', '.') }}</td>
                            <td>{{ $item['jumlah'] }}</td>
                            <td>Rp {{ number_format($item['harga'] * $item['jumlah'], 0, ',', '.') }}</td>
                            <td>
                                <form action="{{ route('cart.remove', $id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    <button type="submit" class="btn btn-xs btn-danger waves-effect">
                                        <i class="material-icons">delete</i> Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                        <tr>
                            <td colspan="3" class="text-right"><strong>Total:</strong></td>
                            <td colspan="2"><strong>Rp {{ number_format(collect(session('cart'))->sum(function($item) { return $item['harga'] * $item['jumlah']; }), 0, ',', '.') }}</strong></td>
                        </tr>
                    </tbody>
                </table>
                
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
