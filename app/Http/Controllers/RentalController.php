<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\BookingDetail;
use App\Models\Camping;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RentalController extends Controller
{
    // 1. Papar Katalog Alat Camping
    public function index()
    {
        $items = Camping::where('stok', '>', 0)->get();
        return view('customer.catalog', compact('items'));
    }

    // 2. Tambah Barang ke Keranjang (Logika Trik Keranjang)
    public function addToCart(Request $request, $id)
    {
        $item = Camping::findOrFail($id);
        $userId = Auth::id();

        // Cari atau buat transaksi baru yang berstatus 'keranjang'
        $booking = Booking::firstOrCreate(
            ['user_id' => $userId, 'status' => 'keranjang'],
            ['total_harga' => 0]
        );

        // Semak jika barang yang sama sudah ada dalam keranjang
        $detail = BookingDetail::where('booking_id', $booking->id)
            ->where('camping_id', $item->id)
            ->first();

        if ($detail) {
            $detail->increment('jumlah_sewa');
            $detail->update(['subtotal' => $detail->jumlah_sewa * $item->harga_per_hari]);
        } else {
            BookingDetail::create([
                'booking_id' => $booking->id,
                'camping_id' => $item->id,
                'jumlah_sewa' => 1,
                'subtotal' => $item->harga_per_hari
            ]);
        }

        // Kemas kini jumlah keseluruhan harga keranjang sementara
        $booking->update(['total_harga' => $booking->details()->sum('subtotal')]);

        return redirect()->back()->with('success', 'Barang dimasukkan ke keranjang!');
    }

    // 3. Lihat Isi Keranjang
    public function cart()
    {
        $cart = Booking::with('details.camping')
            ->where('user_id', Auth::id())
            ->where('status', 'keranjang')
            ->first();
        return view('customer.cart', compact('cart'));
    }

    // 4. Proses Checkout (Hantar tempahan)
    public function checkout(Request $request)
    {
        $request->validate([
            'tgl_mulai' => 'required|date|after_or_equal:today',
            'tgl_selesai' => 'required|date|after:tgl_mulai',
        ]);

        $booking = Booking::where('user_id', Auth::id())
            ->where('status', 'keranjang')
            ->first();

        if (!$booking) {
            return redirect()->back()->with('error', 'Keranjang kosong!');
        }

        // Kira berapa hari sewa berlaku
        $dari = new \DateTime($request->tgl_mulai);
        $sampai = new \DateTime($request->tgl_selesai);
        $totalHari = $dari->diff($sampai)->days;

        // Total harga baru = (total harga barang per hari) x jumlah hari sewa
        $totalHargaBaru = $booking->details()->sum('subtotal') * $totalHari;

        // Tukar status kepada pending untuk diproses oleh Admin
        $booking->update([
            'tgl_mulai' => $request->tgl_mulai,
            'tgl_selesai' => $request->tgl_selesai,
            'total_harga' => $totalHargaBaru,
            'status' => 'pending'
        ]);

        return redirect()->route('catalog')->with('success', 'Booking berjaya! Sila buat pengesahan ke WhatsApp.');
    }

    // 5. Lihat Barang yang Sedang Disewa
    public function myRentals()
    {
        $rentals = Booking::with('details.camping')
            ->where('user_id', Auth::id())
            ->whereIn('status', ['pending', 'disewa'])
            ->latest()
            ->get();
        return view('customer.my-rentals', compact('rentals'));
    }

    // 6. Batalkan/Hapus Keranjang
    public function cancelCart()
    {
        $cart = Booking::where('user_id', Auth::id())
            ->where('status', 'keranjang')
            ->first();

        if ($cart) {
            // Hapus booking details terlebih dahulu
            $cart->details()->delete();
            // Hapus booking
            $cart->delete();
        }

        return redirect()->route('catalog')->with('success', 'Keranjang berhasil dibatalkan.');
    }
}
