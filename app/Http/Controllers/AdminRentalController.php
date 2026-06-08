<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;

class AdminRentalController extends Controller
{
    // 1. Senarai Semua Transaksi/Booking Masuk
    public function index()
    {
        // Ambil semua selain yang masih berstatus 'keranjang'
        $bookings = Booking::with('user')->where('status', '!=', 'keranjang')->latest()->get();
        return view('admin.dashboard', compact('bookings'));
    }

    // 2. Tukar Status Transaksi (Pending -> Disewa -> Selesai)
    public function updateStatus($id, $status)
    {
        $booking = Booking::findOrFail($id);

        // Pastikan status yang dihantar adalah sah mengikut enum database
        if (in_array($status, ['pending', 'disewa', 'selesai'])) {
            $oldStatus = $booking->status;
            
            // Handle stock management
            if ($oldStatus == 'pending' && $status == 'disewa') {
                // Kurangi stok saat barang disewa
                foreach ($booking->details as $detail) {
                    $camping = $detail->camping;
                    $camping->decrement('stok', $detail->jumlah_sewa);
                }
            } elseif ($oldStatus == 'disewa' && $status == 'selesai') {
                // Tambah stok saat barang dikembalikan
                foreach ($booking->details as $detail) {
                    $camping = $detail->camping;
                    $camping->increment('stok', $detail->jumlah_sewa);
                }
            } elseif ($oldStatus == 'disewa' && $status == 'pending') {
                // Kembalikan stok jika status dibatalkan dari disewa ke pending
                foreach ($booking->details as $detail) {
                    $camping = $detail->camping;
                    $camping->increment('stok', $detail->jumlah_sewa);
                }
            }
            
            $booking->update(['status' => $status]);
            return redirect()->back()->with('success', 'Status berjaya dikemaskini ke ' . $status);
        }

        return redirect()->back()->with('error', 'Status tidak sah!');
    }

    // 3. Fitur Laporan Pendapatan Ringkas (Trik window.print)
    public function report(Request $request)
    {
        $request->validate([
            'tgl_awal' => 'nullable|date',
            'tgl_akhir' => 'nullable|date|after_or_equal:tgl_awal',
        ]);

        // Query asas: Hanya transaksi yang sudah 'selesai' dihitung sebagai pendapatan nyata
        $query = Booking::with('user', 'details.camping')->where('status', 'selesai');

        // Jika admin tapis mengikut tarikh mula sewa
        if ($request->filled('tgl_awal') && $request->filled('tgl_akhir')) {
            $query->whereBetween('tgl_mulai', [$request->tgl_awal, $request->tgl_akhir]);
        }

        $laporan = $query->get();
        $totalPendapatan = $laporan->sum('total_harga');

        return view('admin.report', compact('laporan', 'totalPendapatan'));
    }
}
