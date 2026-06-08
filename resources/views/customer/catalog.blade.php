@extends('layouts.user.app')

@section('content')
<style>
    .catalog-title {
        font-weight: 700;
        letter-spacing: 1px;
        color: #333;
        margin-bottom: 25px;
        position: relative;
        display: inline-block;
    }
    .catalog-title::after {
        content: '';
        position: absolute;
        left: 0;
        bottom: -6px;
        width: 40px;
        height: 4px;
        background-color: #00bcd4; /* Menyesuaikan aksen AdminBSB */
        border-radius: 2px;
    }
    .modern-card {
        border: none;
        border-radius: 12px;
        overflow: hidden;
        background: #fff;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        transition: all 0.3s ease-in-out;
        margin-bottom: 30px;
        display: flex;
        flex-direction: column;
    }
    .modern-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 25px rgba(0,0,0,0.1);
    }
    .img-wrapper {
        position: relative;
        overflow: hidden;
        background: #f8f9fa;
    }
    .img-wrapper img {
        transition: transform 0.5s ease;
    }
    .modern-card:hover .img-wrapper img {
        transform: scale(1.06);
    }
    .modern-body {
        padding: 20px;
        display: flex;
        flex-direction: column;
        flex-grow: 1;
    }
    .product-title {
        font-size: 16px;
        font-weight: 600;
        color: #2c3e50;
        margin: 0 0 8px 0;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .product-desc {
        font-size: 13px;
        color: #7f8c8d;
        height: 38px;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        margin-bottom: 15px;
        line-height: 1.4;
    }
    .price-tag {
        margin-bottom: 15px;
    }
    .price-tag h3 {
        margin: 0;
        font-size: 18px;
        font-weight: 700;
        color: #e74c3c;
    }
    .price-tag small {
        font-size: 12px;
        color: #95a5a6;
        font-weight: 400;
    }
    .stock-badge {
        padding: 4px 10px;
        border-radius: 50px;
        font-size: 11px;
        font-weight: 600;
        display: inline-block;
        margin-bottom: 20px;
    }
    .badge-success-modern { background-color: #d4edda; color: #155724; }
    .badge-warning-modern { background-color: #fff3cd; color: #856404; }
    .badge-danger-modern { background-color: #f8d7da; color: #721c24; }
    
    .btn-modern {
        border-radius: 8px;
        padding: 10px 16px;
        font-weight: 600;
        font-size: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        border: none;
        box-shadow: none !important;
    }
</style>

<div class="block-header">
    <h2 class="catalog-title">KATALOG ALAT CAMPING</h2>
</div>

<div class="row clearfix">
    @forelse($items as $item)
    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
        <div class="modern-card">
            <div class="img-wrapper">
                <img src="" alt="{{ $item->nama_alat }}" class="img-responsive" style="height: 210px; object-fit: cover; width: 100%;">
            </div>
            
            <div class="modern-body">
                <h4 class="product-title" title="{{ $item->nama_alat }}">{{ $item->nama_alat }}</h4>
                <p class="product-desc">{{ $item->deskripsi ?? 'Tidak ada deskripsi untuk alat camping ini.' }}</p>
                
                <div class="price-tag">
                    <h3>Rp {{ number_format($item->harga_per_hari, 0, ',', '.') }}<small> / hari</small></h3>
                </div>
                
                <div>
                    @if($item->stok > 5)
                        <span class="stock-badge badge-success-modern">Stok: {{ $item->stok }} (Tersedia)</span>
                    @elseif($item->stok > 0)
                        <span class="stock-badge badge-warning-modern">Stok: {{ $item->stok }} (Terbatas)</span>
                    @else
                        <span class="stock-badge badge-danger-modern">Stok Habis</span>
                    @endif
                </div>

                @if($item->stok > 0)
                <form action="{{ route('cart.add', $item->id) }}" method="POST" style="margin-top: auto;">
                    @csrf
                    <button type="submit" class="btn btn-primary btn-block btn-modern waves-effect">
                        <i class="material-icons" style="font-size: 18px;">add_shopping_cart</i> Tambah ke Keranjang
                    </button>
                </form>
                @else
                <div style="margin-top: auto;">
                    <button type="button" class="btn btn-danger btn-block btn-modern" disabled>
                        <i class="material-icons" style="font-size: 18px;">block</i> Stok Habis
                    </button>
                </div>
                @endif
            </div>
        </div>
    </div>
    @empty
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="card" style="border-radius: 12px; border: none; box-shadow: 0 4px 15px rgba(0,0,0,0.05);">
            <div class="body" style="padding: 30px; text-align: center;">
                <div class="alert alert-info" style="border-radius: 8px; margin-bottom: 0;">
                    <strong>Info!</strong> Tidak ada alat camping tersedia saat ini.
                </div>
            </div>
        </div>
    </div>
    @endforelse
</div>
@endsection