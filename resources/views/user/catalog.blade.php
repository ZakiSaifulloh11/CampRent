@extends('layouts.user.app')

@section('content')
<div class="block-header">
    <h2>KATALOG ALAT CAMPING</h2>
</div>

<div class="row clearfix">
    @forelse($items as $item)
    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
        <div class="card">
            <div class="header">
                <h2>{{ $item->nama }}</h2>
                <ul class="header-dropdown m-r--5">
                    <li class="dropdown">
                        <a href="javascript:void(0);" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">
                            <i class="material-icons">more_vert</i>
                        </a>
                    </li>
                </ul>
            </div>
            <div class="body">
                <div class="img-container">
                    <img src="{{ asset('adminbsb/images/product-placeholder.jpg') }}" alt="{{ $item->nama }}" class="img-responsive" style="height: 200px; object-fit: cover; width: 100%;">
                </div>
                <div class="product-details">
                    <h4 class="product-name">{{ $item->nama }}</h4>
                    <p class="product-description">{{ $item->deskripsi ?? 'Tidak ada deskripsi' }}</p>
                    <div class="price">
                        <h3>Rp {{ number_format($item->harga, 0, ',', '.') }} <small>/ hari</small></h3>
                    </div>
                    <div class="stock">
                        <p>Stok: {{ $item->stok }} unit</p>
                    </div>
                    <form action="{{ route('cart.add', $item->id) }}" method="POST" style="margin-top: 15px;">
                        @csrf
                        <div class="input-group">
                            <span class="input-group-addon">
                                <i class="material-icons">date_range</i>
                            </span>
                            <input type="number" name="jumlah" class="form-control" value="1" min="1" max="{{ $item->stok }}" placeholder="Jumlah">
                        </div>
                        <button type="submit" class="btn btn-primary btn-lg waves-effect" style="width: 100%; margin-top: 10px;">
                            <i class="material-icons">add_shopping_cart</i> Tambah ke Keranjang
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="card">
            <div class="body">
                <div class="alert alert-info">
                    <strong>Info!</strong> Tidak ada alat camping tersedia saat ini.
                </div>
            </div>
        </div>
    </div>
    @endforelse
</div>
@endsection
