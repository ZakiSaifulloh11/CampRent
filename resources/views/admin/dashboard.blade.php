@extends('layouts.admin.app')

@section('content')
<div class="block-header">
    <h2>DASHBOARD MANAJEMEN BOOKING</h2>
</div>

<div class="row clearfix">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="card">
            <div class="header">
                <h2>DAFTAR PESANAN MASUK</h2>
            </div>
            <div class="body table-responsive">
                <table class="table table-bordered table-striped table-hover">
                    <thead>
                        <tr>
                            <th>Nama Customer</th>
                            <th>Tgl Mulai</th>
                            <th>Tgl Selesai</th>
                            <th>Total Harga</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($bookings as $booking)
                        <tr>
                            <td>{{ $booking->user->name }}</td>
                            <td>{{ $booking->tgl_mulai }}</td>
                            <td>{{ $booking->tgl_selesai }}</td>
                            <td>Rp {{ number_format($booking->total_harga, 0, ',', '.') }}</td>
                            <td>
                                @if($booking->status == 'pending')
                                    <span class="label label-warning">Pending</span>
                                @elseif($booking->status == 'disewa')
                                    <span class="label label-info">Disewa</span>
                                @else
                                    <span class="label label-success">Selesai</span>
                                @endif
                            </td>
                            <td>
                                {{-- Tombol muncul JIKA statusnya masih PENDING --}}
                                @if($booking->status == 'pending')
                                <form action="{{ route('admin.status.update', [$booking->id, 'disewa']) }}" method="POST" style="display:inline;">
                                    @csrf
                                    <button class="btn btn-xs btn-primary waves-effect">Setujui & Sewakan</button>
                                </form>
                                @endif

                                {{-- Tombol muncul JIKA statusnya sedang DISEWA --}}
                                @if($booking->status == 'disewa')
                                <form action="{{ route('admin.status.update', [$booking->id, 'selesai']) }}" method="POST" style="display:inline;">
                                    @csrf
                                    <button class="btn btn-xs btn-success waves-effect">Selesai/Kembali</button>
                                </form>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center">Tidak ada pesanan masuk.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection